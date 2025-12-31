<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Service;
use App\Models\OrderItem;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('q');
        $tab = $request->get('tab', 'semua');
        
        // Count orders by category (NEW 5-status system)
        $counts = [
            'semua' => Order::count(),
            'penjemputan' => Order::where('status', 'diterima')->count(),
            'diproses' => Order::whereIn('status', [
                'dalam_pengerjaan',
                'siap_diambil_diantar',
                'dalam_pengantaran'
            ])->count(),
            'selesai' => Order::where('status', 'selesai')->count(),
            'batal' => Order::where('status', 'batal')->count(),
        ];
        
        $orders = Order::with(['customer', 'employee'])
            ->when($search, function($query) use ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('order_number', 'like', "%{$search}%")
                      ->orWhereHas('customer', function($q) use ($search) {
                          $q->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('employee', function($q) use ($search) {
                          $q->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->when($tab == 'penjemputan', function($query) {
                $query->where('status', 'diterima');
            })
            ->when($tab == 'diproses', function($query) {
                $query->whereIn('status', [
                    'dalam_pengerjaan',
                    'siap_diambil_diantar',
                    'dalam_pengantaran'
                ]);
            })
            ->when($tab == 'selesai', function($query) {
                $query->where('status', 'selesai');
            })
            ->when($tab == 'batal', function($query) {
                $query->where('status', 'batal');
            })
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();
            
        return view('admin.orders.index', compact('orders', 'search', 'counts'));
    }
    
    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $employees = Employee::orderBy('name')->get();
        $services = Service::where('status', 'active')->orderBy('name')->get();
        $paymentMethods = PaymentMethod::active()->ordered()->get();
        
        return view('admin.orders.create', compact('customers', 'employees', 'services', 'paymentMethods'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required',
            'customer_name' => 'required_if:customer_id,new|string|max:255',
            'customer_phone' => 'required_if:customer_id,new|string|max:20',
            'customer_address' => 'nullable|string',
            'employee_id' => 'required|exists:employees,id',
            'items' => 'required|array|min:1',
            'items.*.service_id' => 'required|exists:services,id',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.quantity' => 'required|numeric|min:0.1',
            'pickup_date' => 'required|date',
            'estimated_completion' => 'nullable|date',
            'admin_fee' => 'nullable|numeric|min:0',
            'delivery_fee' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:500',
            'status' => 'required|string',
            'payment_status' => 'required|string',
            'payment_method' => 'nullable|string|in:qris,cash',
            'paid_amount' => 'required_if:payment_method,cash|nullable|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($request, $validated) {
                // Handle customer (new or existing)
                if ($validated['customer_id'] === 'new') {
                    // Generate customer code: CIIN1712-XXX (fixed prefix, only number increments)
                    $prefix = 'CIIN1712';
                    
                    // Get the last customer with CIIN1712 prefix only
                    $lastCustomer = \App\Models\Customer::where('customer_code', 'LIKE', $prefix . '-%')
                        ->orderBy('id', 'desc')
                        ->first();
                    
                    if ($lastCustomer && $lastCustomer->customer_code) {
                        // Extract the number part after the dash and increment
                        $parts = explode('-', $lastCustomer->customer_code);
                        $lastNumber = (int) end($parts);
                        $newNumber = $lastNumber + 1;
                    } else {
                        // Start from 185 for first customer ever
                        $newNumber = 185;
                    }
                    
                    $customerCode = $prefix . '-' . $newNumber;
                    
                    // Create a user first for walk-in customer
                    $user = \App\Models\User::create([
                        'name' => $validated['customer_name'],
                        'email' => 'walkin_' . time() . '_' . rand(1000, 9999) . '@laundry.local',
                        'password' => bcrypt('password123'), // Default password
                        'role' => 'customer',
                    ]);

                    $customer = \App\Models\Customer::create([
                        'user_id' => $user->id,
                        'customer_code' => $customerCode,
                        'name' => $validated['customer_name'],
                        'phone' => $validated['customer_phone'],
                        'address' => $validated['customer_address'] ?? 'Alamat tidak tersedia',
                        'email' => $user->email,
                    ]);
                    $customerId = $customer->id;
                } else {
                    $customerId = $validated['customer_id'];
                }

                // Calculate totals
                $itemsSubtotal = 0;
                $totalWeight = 0;
                $avgPricePerKg = 0;
                $kgItemsCount = 0;

                foreach ($validated['items'] as $itemData) {
                    $service = \App\Models\Service::find($itemData['service_id']);
                    $quantity = $itemData['quantity'];
                    $price = $itemData['price'];
                    $subtotal = $quantity * $price;
                    $itemsSubtotal += $subtotal;

                    if ($service->type == 'kg') {
                        $totalWeight += $quantity;
                        $avgPricePerKg += $price;
                        $kgItemsCount++;
                    }
                }

                if ($kgItemsCount > 0) {
                    $avgPricePerKg = $avgPricePerKg / $kgItemsCount;
                }

                $adminFee = $validated['admin_fee'] ?? 0;
                $deliveryFee = $validated['delivery_fee'] ?? 0;
                $discount = $validated['discount'] ?? 0;
                $finalAmount = $itemsSubtotal + $adminFee + $deliveryFee - $discount;

                // Calculate cash payment details
                $paidAmount = null;
                $changeAmount = null;
                if ($request->payment_method === 'cash' && $request->paid_amount) {
                    $paidAmount = $request->paid_amount;
                    $changeAmount = $paidAmount - $finalAmount;
                }

                // Create order
                $order = Order::create([
                    'order_number' => 'ORD-' . strtoupper(\Str::random(7)),
                    'customer_id' => $customerId,
                    'employee_id' => $validated['employee_id'],
                    'order_date' => now(),
                    'pickup_date' => $validated['pickup_date'],
                    'estimated_completion' => $validated['estimated_completion'],
                    'actual_weight' => $totalWeight > 0 ? $totalWeight : null,
                    'price_per_kg' => $avgPricePerKg > 0 ? $avgPricePerKg : null,
                    'subtotal' => $itemsSubtotal,
                    'admin_fee' => $adminFee,
                    'delivery_fee' => $deliveryFee,
                    'discount' => $discount,
                    'total_amount' => $itemsSubtotal,
                    'final_amount' => $finalAmount,
                    'paid_amount' => $paidAmount,
                    'change_amount' => $changeAmount,
                    'status' => $validated['status'],
                    'payment_status' => $validated['payment_status'],
                    'notes' => $validated['notes'],
                ]);

                // Create order items
                foreach ($validated['items'] as $itemData) {
                    $service = \App\Models\Service::find($itemData['service_id']);
                    $quantity = $itemData['quantity'];
                    $price = $itemData['price'];
                    $subtotal = $quantity * $price;

                    \App\Models\OrderItem::create([
                        'order_id' => $order->id,
                        'service_id' => $itemData['service_id'],
                        'item_name' => $service->name,
                        'quantity' => $service->type == 'piece' ? $quantity : 1,
                        'weight' => $service->type == 'kg' ? $quantity : 0,
                        'price_per_unit' => $price,
                        'total_price' => $subtotal,
                    ]);
                }
            });

            return redirect()->route('admin.orders.index')
                ->with('success', 'Pesanan berhasil dibuat!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal membuat pesanan: ' . $e->getMessage());
        }
    }
    
    public function show(Order $order)
    {
        $order->load(['customer', 'employee', 'items.service', 'payments']);
        
        // Logic Pencarian Harga (Fresh Price Fetching) - FIXED COLUMN NAMES
        $item = $order->items->first();
        $freshPrice = 0;
        $orderEstimated = $order->estimated_completion;
        $calculatedEstimated = null;

        if ($item) {
            // Priority 1: Check Linked Service by ID
            if ($item->service_id) {
                $service = \App\Models\Service::find($item->service_id);
                if ($service) {
                    // Get price based on service type
                    if ($service->type == 'kg' && $service->price_per_kg > 0) {
                        $freshPrice = $service->price_per_kg;
                    } elseif ($service->type == 'piece' && $service->price_per_piece > 0) {
                        $freshPrice = $service->price_per_piece;
                    } elseif ($service->type == 'both') {
                        // Prefer kg price for weighing form
                        $freshPrice = $service->price_per_kg > 0 ? $service->price_per_kg : $service->price_per_piece;
                    }
                    $duration = $service->estimated_hours ?? 24;
                }
            }

            // Priority 2: Search by Item Name (Strict & Loose)
            if ($freshPrice == 0) {
                $searchName = trim($item->item_name ?? ($item->service->name ?? ''));
                
                if ($searchName) {
                    // Coba cari persis (Exact)
                    $service = \App\Models\Service::where('name', $searchName)
                        ->where(function($q) {
                            $q->where('price_per_kg', '>', 0)
                              ->orWhere('price_per_piece', '>', 0);
                        })
                        ->latest()
                        ->first();

                    // Jika tidak ketemu, cari yang mirip (Contains)
                    if (!$service) {
                        $service = \App\Models\Service::where('name', 'LIKE', '%' . $searchName . '%')
                            ->where(function($q) {
                                $q->where('price_per_kg', '>', 0)
                                  ->orWhere('price_per_piece', '>', 0);
                            })
                            ->latest()
                            ->first();
                    }

                    // Jika masih tidak ketemu, coba cari berdasarkan kata per kata
                    if (!$service) {
                        $words = explode(' ', $searchName);
                        foreach ($words as $word) {
                            if (strlen($word) >= 3) { // Minimal 3 huruf
                                $service = \App\Models\Service::where('name', 'LIKE', '%' . $word . '%')
                                    ->where(function($q) {
                                        $q->where('price_per_kg', '>', 0)
                                          ->orWhere('price_per_piece', '>', 0);
                                    })
                                    ->latest()
                                    ->first();
                                if ($service) break;
                            }
                        }
                    }

                    if ($service) {
                        // Get price based on type
                        if ($service->type == 'kg' && $service->price_per_kg > 0) {
                            $freshPrice = $service->price_per_kg;
                        } elseif ($service->type == 'piece' && $service->price_per_piece > 0) {
                            $freshPrice = $service->price_per_piece;
                        } elseif ($service->type == 'both') {
                            $freshPrice = $service->price_per_kg > 0 ? $service->price_per_kg : $service->price_per_piece;
                        }
                        $duration = $service->estimated_hours ?? 24;
                    }
                }
            }

            // Priority 3: Last Resort (Ambil harga dari item itu sendiri jika tersimpan > 0)
            if ($freshPrice == 0 && $item->price_per_unit > 0) {
                $freshPrice = $item->price_per_unit;
            }

            // Estimation Logic
            if (!$orderEstimated && isset($duration) && $duration > 0 && $order->pickup_date) {
                $calculatedEstimated = \Carbon\Carbon::parse($order->pickup_date)->addHours($duration);
            }
        }
        
        if ($calculatedEstimated) {
            $order->setAttribute('calculated_estimation', $calculatedEstimated);
        }

        return view('admin.orders.show', compact('order', 'freshPrice'));
    }
    
    public function edit(Order $order)
    {
        // Redirect to show page - we only use one update method
        return redirect()->route('admin.orders.show', $order)
            ->with('info', 'Silakan update status di bagian "Update Status Pesanan" di bawah.');
    }
    
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'payment_method_id' => 'nullable|exists:payment_methods,id',
            'status' => 'required|in:diterima,dalam_pengerjaan,siap_diambil_diantar,dalam_pengantaran,selesai,batal',
            'payment_status' => 'required|in:belum_dihitung,belum_dibayar,menunggu_verifikasi,lunas,ditolak',
            'notes' => 'nullable|string|max:500',
            'payment_method' => 'nullable|string|in:qris,cash',
            'paid_amount' => 'required_if:payment_method,cash|nullable|numeric|min:0',
        ]);
        
        // Calculate change amount for cash payments
        if ($request->payment_method === 'cash' && $request->paid_amount) {
            $validated['paid_amount'] = $request->paid_amount;
            $validated['change_amount'] = $request->paid_amount - $order->final_amount;
        } else {
            // Clear cash payment data if not cash
            $validated['paid_amount'] = null;
            $validated['change_amount'] = null;
        }
        
        $order->update($validated);
        
        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Status pesanan berhasil diperbarui!');
    }
    
    public function updateWeight(Request $request, Order $order)
    {
        $validated = $request->validate([
            'weight' => 'required|numeric|min:0.1',
            'additional_charge' => 'nullable|numeric|min:0',
        ]);

        // Update the main item (assuming single service per order for now, or apply weight to all kg items)
        // In a more complex scenario, we might want to update specific items.
        // For this "Weigh-Later" flow, we assume the weight applies to the service requested.
        
        $totalBasePrice = 0;
        $itemsUpdated = false;

        foreach ($order->items as $item) {
            $service = $item->service;
            
            if ($service->type == 'kg' || ($service->type == 'both' && $item->weight !== null)) {
                 // Calculate price based on weight
                if ($service->type == 'kg' && $service->price_per_kg) {
                    $unitPrice = $service->price_per_kg;
                } else {
                    $unitPrice = $service->price_per_kg ?? $service->price_per_piece ?? 0;
                }

                $itemTotal = $unitPrice * $validated['weight'];
                
                $item->update([
                    'weight' => $validated['weight'],
                    'quantity' => $validated['weight'], // For KG items, quantity is usually the weight
                    'price_per_unit' => $unitPrice,
                    'total_price' => $itemTotal,
                ]);
                
                $totalBasePrice += $itemTotal;
                $itemsUpdated = true;
            } elseif ($service->type == 'piece') {
                // For piece items, we might not update weight unless specified, 
                // but if the order is mixed, we need to be careful.
                // For now, let's assume if it's a piece item, we keep the quantity but might update price if needed?
                // Or just add to total.
                $totalBasePrice += $item->total_price;
            }
        }

        // If no items were updated (e.g. only piece items), we might need to handle that.
        // But for the standard flow where customer selects a service and we weigh it:
        if (!$itemsUpdated && $order->items->count() > 0) {
             // Fallback for single item if loop didn't catch it (e.g. type mismatch or new item needed)
             // This ensures the logic from before still works for single item
             $item = $order->items->first();
             if ($item) {
                 $service = $item->service;
                 $unitPrice = $service->price_per_kg ?? $service->price_per_piece ?? 0;
                 $basePrice = $unitPrice * $validated['weight'];
                 
                 $item->update([
                    'weight' => $validated['weight'],
                    'quantity' => $validated['weight'],
                    'price_per_unit' => $unitPrice,
                    'total_price' => $basePrice,
                ]);
                $totalBasePrice = $basePrice;
             }
        }

        $additionalCharge = $validated['additional_charge'] ?? 0;
        $finalAmount = $totalBasePrice + $additionalCharge;

        // Update Order
        $order->update([
            'total_weight' => $validated['weight'],
            'total_amount' => $totalBasePrice,
            'additional_charge' => $additionalCharge,
            'final_amount' => $finalAmount,
            'status' => 'menunggu_pembayaran',
            'payment_status' => 'belum_dibayar',
        ]);

        return back()->with('success', 'Berat dan harga berhasil diupdate. Tagihan telah dibuat.');
    }

    /**
     * Generate QRIS for offline payment
     */
    public function generateQris(Order $order)
    {
        try {
            $qrisService = new \App\Services\MidtransQrisService();
            $result = $qrisService->generateQris($order);

            if ($result['success']) {
                // Update order with Midtrans transaction details
                $order->update([
                    'midtrans_order_id' => $result['data']->order_id ?? null,
                    'midtrans_transaction_id' => $result['transaction_id'],
                    'midtrans_payment_type' => 'qris',
                    'midtrans_transaction_status' => $result['transaction_status'],
                ]);

                return response()->json([
                    'success' => true,
                    'qr_string' => $result['qr_string'],
                    'transaction_id' => $result['transaction_id'],
                    'message' => 'QR Code berhasil digenerate!',
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => $result['message'] ?? 'Gagal generate QR Code',
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Check QRIS payment status
     */
    public function checkQrisStatus(Order $order)
    {
        try {
            if (!$order->midtrans_order_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada transaksi QRIS untuk order ini',
                ], 400);
            }

            $qrisService = new \App\Services\MidtransQrisService();
            $result = $qrisService->checkStatus($order->midtrans_order_id);

            if ($result['success']) {
                $status = $result['transaction_status'];

                // Update order if payment is successful
                if (in_array($status, ['capture', 'settlement'])) {
                    $order->update([
                        'payment_status' => 'lunas',
                        'midtrans_transaction_status' => $status,
                        'midtrans_settlement_time' => now(),
                        'paid_at' => now(),
                    ]);

                    return response()->json([
                        'success' => true,
                        'status' => 'paid',
                        'message' => 'Pembayaran berhasil!',
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'status' => $status,
                    'message' => 'Status: ' . $status,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => $result['message'] ?? 'Gagal cek status',
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }
}
