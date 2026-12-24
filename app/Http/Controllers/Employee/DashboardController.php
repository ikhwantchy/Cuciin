<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $employee = auth()->user()->employee;
        
        $totalOrders = Order::where('employee_id', $employee->id)->count();
        $pendingOrders = Order::where('employee_id', $employee->id)
            ->where('status', 'diterima')
            ->count();
        $processingOrders = Order::where('employee_id', $employee->id)
            ->whereIn('status', ['dalam_pengerjaan', 'siap_diambil_diantar', 'dalam_pengantaran'])
            ->count();
        $completedOrders = Order::where('employee_id', $employee->id)
            ->where('status', 'selesai')
            ->count();
        
        $recentOrders = Order::where('employee_id', $employee->id)
            ->with(['customer', 'payments'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return view('employee.dashboard', compact(
            'totalOrders',
            'pendingOrders',
            'processingOrders',
            'completedOrders',
            'recentOrders'
        ));
    }
}
