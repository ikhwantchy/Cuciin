<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Service;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $customer = Auth::user()->customer;
        
        if (!$customer) {
            return redirect()->route('customer.dashboard')
                ->with('error', 'Data pelanggan tidak ditemukan. Silakan hubungi administrator.');
        }
        
        $status = $request->get('status');

        $orders = $customer->orders()
            ->when($status, function ($query) use ($status) {
                return $status === 'proses'
                    ? $query->whereIn('status', Order::ACTIVE_STATUSES)
                    : $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('customer.orders.index', compact('orders', 'status'));
    }

    public function create()
    {
        $customer = Auth::user()->customer;
        
        if (!$customer) {
            return redirect()->route('customer.dashboard')
                ->with('error', 'Data pelanggan tidak ditemukan. Silakan hubungi administrator.');
        }
        
        $services = Service::where('status', 'active')->get();
        $addresses = $customer->addresses()->get();
        
        return view('customer.orders.create', compact('services', 'addresses'));
    }

    public function createWizard()
    {
        $customer = Auth::user()->customer;
        
        if (!$customer) {
            return redirect()->route('customer.dashboard')
                ->with('error', 'Data pelanggan tidak ditemukan. Silakan hubungi administrator.');
        }
        
        $services = Service::where('status', 'active')->get();
        $addresses = $customer->addresses()->get();
        
        return view('customer.orders.create-wizard', compact('services', 'addresses'));
    }

    public function store(Request $request)
    {
        $customer = Auth::user()->customer;
        
        if (!$customer) {
            return redirect()->route('customer.dashboard')
                ->with('error', 'Data pelanggan tidak ditemukan. Silakan hubungi administrator.');
        }

        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'address_id' => 'required|exists:customer_addresses,id',
            'pickup_date' => 'required|date|after_or_equal:today',
            'pickup_time' => 'required|string',
            'notes' => 'nullable|string|max:500',
        ]);

        $service = Service::findOrFail($validated['service_id']);

        // Create Order
        $order = Order::create([
            'order_number' => 'ORD-' . strtoupper(Str::random(8)),
            'customer_id' => $customer->id,
            'address_id' => $validated['address_id'],
            'employee_id' => null,
            'payment_method_id' => null,
            'order_date' => now(),
            'pickup_date' => $validated['pickup_date'],
            'pickup_time' => $validated['pickup_time'],
            'pickup_notes' => null,
            'total_weight' => 0,
            'total_amount' => 0,
            'discount' => 0,
            'final_amount' => 0,
            'status' => 'diterima',
            'payment_status' => 'belum_dihitung',
            'notes' => $validated['notes'],
        ]);

        // Create Order Item
        OrderItem::create([
            'order_id' => $order->id,
            'service_id' => $service->id,
            'item_name' => $service->name,
            'weight' => null,
            'quantity' => 1,
            'price_per_unit' => 0,
            'total_price' => 0,
            'status' => 'pending',
            'special_instructions' => $validated['notes'],
        ]);

        return redirect()->route('customer.orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat! Tim kami akan segera menjemput pakaian Anda.');
    }

    public function show(Order $order)
    {
        $customer = Auth::user()->customer;
        
        if (!$customer) {
            return redirect()->route('customer.dashboard')
                ->with('error', 'Data pelanggan tidak ditemukan. Silakan hubungi administrator.');
        }
        
        // Ensure order belongs to customer
        if ($order->customer_id !== $customer->id) {
            abort(403);
        }

        $order->load('items.service', 'paymentMethod');
        return view('customer.orders.show', compact('order'));
    }

    public function invoice(Order $order)
    {
        $customer = Auth::user()->customer;
        
        if (!$customer) {
            return redirect()->route('customer.dashboard')
                ->with('error', 'Data pelanggan tidak ditemukan. Silakan hubungi administrator.');
        }
        
        // Ensure order belongs to customer
        if ($order->customer_id !== $customer->id) {
            abort(403);
        }

        $order->load('items.service', 'customer', 'paymentMethod');
        return view('customer.orders.invoice', compact('order'));
    }

    /**
     * Cancel order
     */
    public function cancel(Order $order)
    {
        $customer = Auth::user()->customer;
        
        if (!$customer) {
            return redirect()->route('customer.dashboard')
                ->with('error', 'Data pelanggan tidak ditemukan. Silakan hubungi administrator.');
        }
        
        // Ensure order belongs to customer
        if ($order->customer_id !== $customer->id) {
            abort(403);
        }

        // Only allow cancellation for specific statuses
        $cancellableStatuses = ['diterima', 'dalam_pengerjaan'];
        $cancellablePaymentStatuses = ['belum_dihitung', 'belum_dibayar'];
        
        if (!in_array($order->status, $cancellableStatuses) || !in_array($order->payment_status, $cancellablePaymentStatuses)) {
            return redirect()->back()
                ->with('error', 'Pesanan tidak dapat dibatalkan karena sudah diproses.');
        }

        // Update order status
        $order->update([
            'status' => 'batal',
            'payment_status' => 'dibatalkan',
        ]);
        $order->payments()->where('status', 'pending')->delete();

        return redirect()->route('customer.orders.index')
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }
}