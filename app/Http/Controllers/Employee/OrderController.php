<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        return $this->list('Semua Order Saya');
    }

    public function today()
    {
        return $this->list('Order Hari Ini', true);
    }

    public function show(Order $order)
    {
        abort_unless($order->employee_id === auth()->user()->employee?->id, 403);
        $order->load(['customer', 'address', 'items.service', 'payments']);

        return view('employee.orders.show', compact('order'));
    }

    private function list(string $title, bool $todayOnly = false)
    {
        $orders = Order::where('employee_id', auth()->user()->employee?->id)
            ->when($todayOnly, fn ($query) => $query->whereDate('created_at', today()))
            ->with(['customer', 'payments'])
            ->latest()
            ->paginate(15);

        return view('employee.orders.index', compact('orders', 'title'));
    }
}
