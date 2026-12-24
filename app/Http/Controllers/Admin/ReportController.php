<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Get filter parameters
        $dateRange = $request->get('date_range', 'this_month');
        $dateFrom = $request->get('from');
        $dateTo = $request->get('to');
        $status = $request->get('status');
        $paymentStatus = $request->get('payment_status');
        $serviceId = $request->get('service_id');
        $employeeId = $request->get('employee_id');
        $keyword = $request->get('keyword');

        // Calculate date range
        $dates = $this->calculateDateRange($dateRange, $dateFrom, $dateTo);
        $startDate = $dates['start'];
        $endDate = $dates['end'];

        // Build base query
        $ordersQuery = Order::with(['customer', 'employee', 'items.service', 'payments'])
            ->whereBetween('order_date', [$startDate, $endDate]);

        // Apply filters
        if ($status) {
            $ordersQuery->where('status', $status);
        }

        if ($paymentStatus) {
            $ordersQuery->where('payment_status', $paymentStatus);
        }

        if ($serviceId) {
            $ordersQuery->whereHas('items', function ($query) use ($serviceId) {
                $query->where('service_id', $serviceId);
            });
        }

        if ($employeeId) {
            $ordersQuery->where('employee_id', $employeeId);
        }

        if ($keyword) {
            $ordersQuery->where(function ($query) use ($keyword) {
                $query->where('order_number', 'like', "%{$keyword}%")
                    ->orWhereHas('customer', function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%")
                          ->orWhere('phone', 'like', "%{$keyword}%");
                    });
            });
        }

        // Calculate KPI metrics - Revenue from completed and paid orders
        $totalRevenue = (clone $ordersQuery)
            ->where('status', 'selesai')
            ->where('payment_status', 'lunas')
            ->sum('final_amount');

        $totalOrdersCount = (clone $ordersQuery)->count();
        
        $avgOrderValue = $totalOrdersCount > 0 ? $totalRevenue / $totalOrdersCount : 0;

        $completedOrders = (clone $ordersQuery)->where('status', 'selesai')->count();

        $newCustomers = Customer::whereBetween('created_at', [$startDate, $endDate])->count();

        $unpaidAmount = (clone $ordersQuery)->whereIn('payment_status', Order::UNPAID_STATUSES)->where('status', '!=', 'batal')->sum('final_amount');

        // Order status breakdown (NEW 5-status system)
        $statusBreakdown = [
            'diterima' => (clone $ordersQuery)->where('status', 'diterima')->count(),
            'dalam_pengerjaan' => (clone $ordersQuery)->whereIn('status', ['dijemput', 'dicek', 'dalam_pengerjaan'])->count(),
            'siap_diambil_diantar' => (clone $ordersQuery)->where('status', 'siap_diambil_diantar')->count(),
            'dalam_pengantaran' => (clone $ordersQuery)->where('status', 'dalam_pengantaran')->count(),
            'selesai' => (clone $ordersQuery)->where('status', 'selesai')->count(),
            'batal' => (clone $ordersQuery)->where('status', 'batal')->count(),
        ];

        // Chart data - daily breakdown
        $chartData = $this->generateChartData($startDate, $endDate, $status, $paymentStatus, $serviceId, $employeeId);

        // Paginated orders for table
        $orders = $ordersQuery->orderBy('order_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->appends($request->all());

        // Get all services and employees for filters
        $services = Service::orderBy('name')->get();
        $employees = Employee::orderBy('name')->get();

        return view('admin.reports.index', compact(
            'totalRevenue',
            'totalOrdersCount',
            'avgOrderValue',
            'completedOrders',
            'newCustomers',
            'unpaidAmount',
            'statusBreakdown',
            'chartData',
            'orders',
            'services',
            'employees',
            'dateRange',
            'dateFrom',
            'dateTo',
            'status',
            'paymentStatus',
            'serviceId',
            'employeeId',
            'keyword',
            'startDate',
            'endDate'
        ));
    }

    public function export(Request $request)
    {
        // Get filter parameters
        $dateRange = $request->get('date_range', 'this_month');
        $dateFrom = $request->get('from');
        $dateTo = $request->get('to');
        $status = $request->get('status');
        $paymentStatus = $request->get('payment_status');
        $serviceId = $request->get('service_id');
        $employeeId = $request->get('employee_id');
        $keyword = $request->get('keyword');

        // Calculate date range
        $dates = $this->calculateDateRange($dateRange, $dateFrom, $dateTo);
        $startDate = $dates['start'];
        $endDate = $dates['end'];

        // Build query
        $ordersQuery = Order::with(['customer', 'employee', 'items.service', 'payments'])
            ->whereBetween('order_date', [$startDate, $endDate]);

        // Apply filters
        if ($status) {
            $ordersQuery->where('status', $status);
        }

        if ($paymentStatus) {
            $ordersQuery->where('payment_status', $paymentStatus);
        }

        if ($serviceId) {
            $ordersQuery->whereHas('items', function ($query) use ($serviceId) {
                $query->where('service_id', $serviceId);
            });
        }

        if ($employeeId) {
            $ordersQuery->where('employee_id', $employeeId);
        }

        if ($keyword) {
            $ordersQuery->where(function ($query) use ($keyword) {
                $query->where('order_number', 'like', "%{$keyword}%")
                    ->orWhereHas('customer', function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%")
                          ->orWhere('phone', 'like', "%{$keyword}%");
                    });
            });
        }

        $orders = $ordersQuery->orderBy('order_date', 'desc')->get();

        // Generate CSV
        $filename = 'laporan-dosbros-' . now()->format('Ymd-His') . '.csv';

        $callback = function() use ($orders) {
            $file = fopen('php://output', 'w');
            
            // UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header
            fputcsv($file, [
                'Kode Order',
                'Tanggal Order',
                'Pelanggan',
                'Telepon',
                'Layanan',
                'Kasir/Karyawan',
                'Status Order',
                'Status Pembayaran',
                'Total (Rp)',
                'Tanggal Selesai',
                'Metode Pembayaran',
                'Catatan'
            ]);

            // Data rows
            foreach ($orders as $order) {
                $services = $order->items->pluck('service.name')->filter()->unique()->implode(', ');
                if (empty($services)) {
                    $services = $order->items->count() > 1 ? 'Multi Layanan' : 'N/A';
                }

                $paymentMethod = $order->payments->first()->payment_method ?? $order->payment_method ?? 'N/A';
                $completedDate = $order->delivery_date ?? ($order->pickup_date ?? '');

                fputcsv($file, [
                    $order->order_number,
                    $order->order_date ? Carbon::parse($order->order_date)->format('d/m/Y') : '',
                    $order->customer->name ?? 'N/A',
                    $order->customer->phone ?? 'N/A',
                    $services,
                    $order->employee->name ?? 'N/A',
                    ucfirst(str_replace('_', ' ', $order->status)),
                    ucfirst(str_replace('_', ' ', $order->payment_status)),
                    number_format($order->final_amount, 0, ',', '.'),
                    $completedDate ? Carbon::parse($completedDate)->format('d/m/Y') : '',
                    ucfirst($paymentMethod),
                    $order->notes ?? ''
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0'
        ]);
    }

    private function calculateDateRange($dateRange, $dateFrom, $dateTo)
    {
        $now = Carbon::now();

        switch ($dateRange) {
            case 'today':
                return [
                    'start' => $now->copy()->startOfDay(),
                    'end' => $now->copy()->endOfDay()
                ];
            
            case 'yesterday':
                return [
                    'start' => $now->copy()->subDay()->startOfDay(),
                    'end' => $now->copy()->subDay()->endOfDay()
                ];
            
            case 'this_week':
                return [
                    'start' => $now->copy()->startOfWeek(),
                    'end' => $now->copy()->endOfWeek()
                ];
            
            case 'this_month':
                return [
                    'start' => $now->copy()->startOfMonth(),
                    'end' => $now->copy()->endOfMonth()
                ];
            
            case 'custom':
                return [
                    'start' => $dateFrom ? Carbon::parse($dateFrom)->startOfDay() : $now->copy()->startOfMonth(),
                    'end' => $dateTo ? Carbon::parse($dateTo)->endOfDay() : $now->copy()->endOfDay()
                ];
            
            default:
                return [
                    'start' => $now->copy()->startOfMonth(),
                    'end' => $now->copy()->endOfMonth()
                ];
        }
    }

    private function generateChartData($startDate, $endDate, $status = null, $paymentStatus = null, $serviceId = null, $employeeId = null)
    {
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        $daysDiff = $start->diffInDays($end) + 1;

        // Limit to max 31 days for chart
        if ($daysDiff > 31) {
            $daysDiff = 31;
            $start = $end->copy()->subDays(30);
        }

        $labels = [];
        $ordersCount = [];
        $revenuePerDay = [];

        for ($i = 0; $i < $daysDiff; $i++) {
            $date = $start->copy()->addDays($i);
            $labels[] = $date->format('d M');

            // Count orders for this day
            $ordersQuery = Order::whereDate('order_date', $date->format('Y-m-d'));
            
            if ($status) {
                $ordersQuery->where('status', $status);
            }
            if ($paymentStatus) {
                $ordersQuery->where('payment_status', $paymentStatus);
            }
            if ($serviceId) {
                $ordersQuery->whereHas('items', function ($query) use ($serviceId) {
                    $query->where('service_id', $serviceId);
                });
            }
            if ($employeeId) {
                $ordersQuery->where('employee_id', $employeeId);
            }

            $ordersCount[] = $ordersQuery->count();

            // Revenue for this day - from completed and paid orders
            $dailyRevenueQuery = Order::whereDate('order_date', $date->format('Y-m-d'))
                ->where('status', 'selesai')
                ->where('payment_status', 'lunas');
            
            if ($status) {
                $dailyRevenueQuery->where('status', $status);
            }
            if ($paymentStatus) {
                $dailyRevenueQuery->where('payment_status', $paymentStatus);
            }
            if ($serviceId) {
                $dailyRevenueQuery->whereHas('items', function ($query) use ($serviceId) {
                    $query->where('service_id', $serviceId);
                });
            }
            if ($employeeId) {
                $dailyRevenueQuery->where('employee_id', $employeeId);
            }
            
            $revenuePerDay[] = $dailyRevenueQuery->sum('final_amount');
        }

        return [
            'labels' => $labels,
            'ordersCount' => $ordersCount,
            'revenuePerDay' => $revenuePerDay
        ];
    }
}
