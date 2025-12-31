<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderStatusService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderWeighingController extends Controller
{
    protected $statusService;

    public function __construct(OrderStatusService $statusService)
    {
        $this->statusService = $statusService;
    }

    /**
     * Show weighing form
     */
    public function show(Order $order)
    {
        // Allow weighing for these statuses
        $allowedStatuses = ['diterima', 'dalam_pengerjaan'];
        
        if (!in_array($order->status, $allowedStatuses) && $order->actual_weight !== null) {
            return redirect()->back()->with('error', 'Order ini sudah ditimbang atau tidak dapat ditimbang.');
        }

        // Load order with items and service
        $order->load('items.service', 'customer');
        
        // Get first service from order items (assuming single service per order)
        $service = $order->items->first()?->service;
        
        if (!$service) {
            return redirect()->back()->with('error', 'Order tidak memiliki layanan yang valid.');
        }
        
        // Attach service to order for easy access in view
        $order->service = $service;

        return view('admin.orders.weighing', compact('order'));
    }

    /**
     * Store weighing data with multiple items support
     */
    public function store(Request $request, Order $order)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.service_id' => 'required|exists:services,id',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.quantity' => 'required|numeric|min:0.1',
            'items.*.id' => 'nullable|exists:order_items,id',
            'items.*.is_new' => 'nullable|boolean',
            'admin_fee' => 'nullable|numeric|min:0',
            'delivery_fee' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:500',
            'status' => 'nullable|string',
            'payment_status' => 'nullable|string',
        ]);

        try {
            DB::transaction(function () use ($order, $validated) {
                $itemsSubtotal = 0;
                $totalWeight = 0;
                $avgPricePerKg = 0;
                $kgItemsCount = 0;

                // Process each item
                foreach ($validated['items'] as $itemData) {
                    $service = \App\Models\Service::find($itemData['service_id']);
                    $quantity = $itemData['quantity'];
                    $price = $itemData['price'];
                    $subtotal = $quantity * $price;
                    $itemsSubtotal += $subtotal;

                    // Track weight and price for kg items
                    if ($service->type == 'kg') {
                        $totalWeight += $quantity;
                        $avgPricePerKg += $price;
                        $kgItemsCount++;
                    }

                    // Update or create order item
                    if (isset($itemData['id'])) {
                        // Update existing item
                        \App\Models\OrderItem::where('id', $itemData['id'])
                            ->update([
                                'quantity' => $service->type == 'piece' ? $quantity : 0,
                                'weight' => $service->type == 'kg' ? $quantity : 0,
                                'price_per_unit' => $price,
                                'total_price' => $subtotal,
                            ]);
                    } else {
                        // Create new item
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
                }

                // Calculate average price per kg
                if ($kgItemsCount > 0) {
                    $avgPricePerKg = $avgPricePerKg / $kgItemsCount;
                }

                // Calculate final amounts
                $adminFee = $validated['admin_fee'] ?? 0;
                $deliveryFee = $validated['delivery_fee'] ?? 0;
                $discount = $validated['discount'] ?? 0;
                $finalAmount = $itemsSubtotal + $adminFee + $deliveryFee - $discount;

                // Auto-update status logic
                // After weighing, automatically set to "dalam_pengerjaan" and "belum_dibayar"
                $newStatus = 'dalam_pengerjaan'; // Auto set after weighing
                $newPaymentStatus = 'belum_dibayar'; // Waiting for customer payment
                
                // Update order
                $order->update([
                    'actual_weight' => $totalWeight > 0 ? $totalWeight : null,
                    'price_per_kg' => $avgPricePerKg > 0 ? $avgPricePerKg : null,
                    'subtotal' => $itemsSubtotal,
                    'admin_fee' => $adminFee,
                    'delivery_fee' => $deliveryFee,
                    'discount' => $discount,
                    'total_amount' => $itemsSubtotal,
                    'final_amount' => $finalAmount,
                    'notes' => $validated['notes'] ?? $order->notes,
                    'status' => $newStatus, // Auto-updated
                    'payment_status' => $newPaymentStatus, // Auto-updated
                ]);
            });

            return redirect()
                ->route('admin.orders.show', $order)
                ->with('success', 'Data penimbangan berhasil disimpan.');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    /**
     * Edit weighing data
     */
    public function edit(Order $order)
    {
        // Only allow editing if not yet paid
        if ($order->payment_status === 'paid') {
            return redirect()->back()->with('error', 'Tidak dapat mengubah data penimbangan setelah dibayar.');
        }

        $order->load(['items.service', 'customer']);
        
        // Force fetch fresh price with Aggressive Search
        $item = $order->items->first();
        $freshPrice = 0;
        
        if ($item) {
            // 1. Try by ID Check
            if ($item->service_id) {
                $service = \App\Models\Service::find($item->service_id);
                if ($service && $service->price > 0) {
                    $freshPrice = $service->price;
                }
            }
            
            // 2. Fallback Aggressive: Find ANY service with same name that has price > 0
            if ($freshPrice == 0 && isset($item->service->name)) {
                $serviceByName = \App\Models\Service::where('name', 'LIKE', '%' . $item->service->name . '%')
                    ->where('price', '>', 0) // Must have price
                    ->latest() // Get the newest one
                    ->first();
                    
                if ($serviceByName) {
                    $freshPrice = $serviceByName->price;
                }
            }
        }

        return view('admin.orders.weighing', compact('order', 'freshPrice'));
    }

    public function update(Request $request, Order $order)
    {
        return $this->store($request, $order);
    }
}
