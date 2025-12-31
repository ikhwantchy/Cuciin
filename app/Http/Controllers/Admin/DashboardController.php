<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->format('Y-m-d');
        
        // Stats Card: Pesanan Masuk Hari Ini, Sedang Dikerjakan, Batal, Selesai
        $todayOrders = Order::whereDate('created_at', $today)->count();
        $ordersInProgress = Order::whereIn('status', ['dalam_pengerjaan', 'siap_diambil_diantar', 'dalam_pengantaran'])->count();
        $cancelledOrders = Order::where('status', 'batal')->count();
        $completedOrders = Order::where('status', 'selesai')->count();
        
        // Overall statistics
        $totalCustomers = Customer::count();
        $totalEmployees = Employee::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', 'selesai')
            ->where('payment_status', 'lunas')
            ->sum('final_amount');
        
        // Order status breakdown for charts
        $pendingOrders = Order::where('status', 'diterima')->count();
        $processingOrders = Order::whereIn('status', ['dalam_pengerjaan', 'siap_diambil_diantar', 'dalam_pengantaran'])->count();
        
        // Top 5 services by revenue
    $topServices = \DB::table('order_items')
        ->join('services', 'order_items.service_id', '=', 'services.id')
        ->select(
            'services.name', 
            \DB::raw('SUM(order_items.total_price) as total_revenue'),
            \DB::raw('COUNT(DISTINCT order_items.order_id) as total_orders')
        )
        ->groupBy('services.id', 'services.name')
        ->orderBy('total_revenue', 'desc')
        ->limit(5)
        ->get();
    
    // Top 5 customers by spending
    $topCustomers = Customer::select('customers.*')
        ->selectRaw('(SELECT COALESCE(SUM(final_amount), 0) FROM orders WHERE orders.customer_id = customers.id AND orders.status != "batal") as total_spending')
        ->selectRaw('(SELECT COUNT(*) FROM orders WHERE orders.customer_id = customers.id AND orders.status != "batal") as total_orders')
        ->orderBy('total_spending', 'desc')
        ->limit(5)
        ->get();
        
        // Recent orders (only in progress - not completed or cancelled)
    $recentOrders = Order::with(['customer', 'employee'])
        ->whereIn('status', [
            'diterima',
            'dalam_pengerjaan',
            'siap_diambil_diantar',
            'dalam_pengantaran'
        ])
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get();
        
        // Weekly chart data (last 7 days)
        $weeklyData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $weeklyData[] = [
                'date' => $date->format('d M'),
                'revenue' => Order::whereDate('created_at', $date)
                    ->where('status', 'selesai')
                    ->where('payment_status', 'lunas')
                    ->sum('final_amount'),
                'orders' => Order::whereDate('created_at', $date)->count()
            ];
        }
        
        return view('admin.dashboard', compact(
            'todayOrders',
            'ordersInProgress',
            'cancelledOrders',
            'completedOrders',
            'totalCustomers',
            'totalEmployees',
            'totalOrders',
            'totalRevenue',
            'pendingOrders',
            'processingOrders',
            'topServices',
            'topCustomers',
            'recentOrders',
            'weeklyData'
        ));
    }
}
