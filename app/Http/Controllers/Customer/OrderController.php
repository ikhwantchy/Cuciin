<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        $orders = $customer->orders()->with('items.service')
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

    /** The form moved to a public page; old links keep working. */
    public function create(Request $request)
    {
        return redirect()->route('order.form', $request->only('service'));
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

        $order->load('items.service', 'paymentMethod', 'address');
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

        if (!$order->canBeCancelledByCustomer()) {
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