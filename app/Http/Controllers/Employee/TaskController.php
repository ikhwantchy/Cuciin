<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderStatusService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    protected $statusService;

    public function __construct(OrderStatusService $statusService)
    {
        $this->statusService = $statusService;
    }

    /**
     * Show employee tasks
     */
    public function index()
    {
        $employee = auth()->user()->employee;

        // Get pickup tasks
        $pickupTasks = Order::where('pickup_courier_id', $employee->id)
            ->whereIn('status', ['pending'])
            ->with(['customer', 'service'])
            ->orderBy('pickup_time')
            ->get();

        // Get delivery tasks
        $deliveryTasks = Order::where('delivery_courier_id', $employee->id)
            ->whereIn('status', ['ready', 'delivering'])
            ->with(['customer', 'service'])
            ->orderBy('delivery_time')
            ->get();

        return view('employee.tasks.index', compact('pickupTasks', 'deliveryTasks'));
    }

    /**
     * Mark pickup as complete
     */
    public function completePickup(Order $order)
    {
        $employee = auth()->user()->employee;

        // Verify this is the assigned courier
        if ($order->pickup_courier_id !== $employee->id) {
            abort(403);
        }

        $this->statusService->updateStatus(
            $order,
            OrderStatusService::STATUS_PICKED_UP,
            'Sepatu telah dijemput oleh kurir'
        );

        return redirect()
            ->route('employee.tasks.index')
            ->with('success', 'Penjemputan berhasil dikonfirmasi.');
    }

    /**
     * Mark delivery as complete
     */
    public function completeDelivery(Order $order)
    {
        $employee = auth()->user()->employee;

        // Verify this is the assigned courier
        if ($order->delivery_courier_id !== $employee->id) {
            abort(403);
        }

        $this->statusService->updateStatus(
            $order,
            OrderStatusService::STATUS_COMPLETED,
            'Sepatu telah diantar ke customer'
        );

        return redirect()
            ->route('employee.tasks.index')
            ->with('success', 'Pengiriman berhasil dikonfirmasi.');
    }
}
