<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Employee;
use App\Services\OrderStatusService;
use Illuminate\Http\Request;

class CourierAssignmentController extends Controller
{
    protected $statusService;

    public function __construct(OrderStatusService $statusService)
    {
        $this->statusService = $statusService;
    }

    /**
     * Show assign pickup courier form
     */
    public function showPickupForm(Order $order)
    {
        $couriers = Employee::where('position', 'Kurir')
            ->orWhere('position', 'Courier')
            ->get();

        return view('admin.orders.assign-pickup', compact('order', 'couriers'));
    }

    /**
     * Assign pickup courier
     */
    public function assignPickup(Request $request, Order $order)
    {
        $validated = $request->validate([
            'pickup_courier_id' => 'required|exists:employees,id',
            'pickup_time' => 'required|date',
            'pickup_notes' => 'nullable|string|max:500',
        ]);

        $order->update($validated);

        // Update status if still pending
        if ($order->status === 'pending') {
            $this->statusService->updateStatus(
                $order,
                OrderStatusService::STATUS_PENDING,
                'Kurir telah ditugaskan untuk penjemputan'
            );
        }

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Kurir berhasil ditugaskan untuk penjemputan.');
    }

    /**
     * Show assign delivery courier form
     */
    public function showDeliveryForm(Order $order)
    {
        $couriers = Employee::where('position', 'Kurir')
            ->orWhere('position', 'Courier')
            ->get();

        return view('admin.orders.assign-delivery', compact('order', 'couriers'));
    }

    /**
     * Assign delivery courier
     */
    public function assignDelivery(Request $request, Order $order)
    {
        $validated = $request->validate([
            'delivery_courier_id' => 'required|exists:employees,id',
            'delivery_time' => 'required|date',
            'delivery_notes' => 'nullable|string|max:500',
        ]);

        $order->update($validated);

        // Update status to delivering if ready
        if ($order->status === 'ready') {
            $this->statusService->updateStatus(
                $order,
                OrderStatusService::STATUS_DELIVERING,
                'Kurir telah ditugaskan untuk pengiriman'
            );
        }

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Kurir berhasil ditugaskan untuk pengiriman.');
    }
}
