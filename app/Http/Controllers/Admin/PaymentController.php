<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        // Get filter parameters
        $dateRange = $request->get('date_range', 'all');
        $dateFrom = $request->get('from');
        $dateTo = $request->get('to');
        $paymentStatus = $request->get('payment_status');
        $paymentMethod = $request->get('payment_method');
        $search = $request->get('search');

        // Calculate date range
        $dates = $this->calculateDateRange($dateRange, $dateFrom, $dateTo);
        $startDate = $dates['start'];
        $endDate = $dates['end'];

        // Build base query
        $paymentsQuery = Payment::with(['order.customer']);

        // Apply date filter
        if ($startDate && $endDate) {
            $paymentsQuery->whereBetween('payment_date', [$startDate, $endDate]);
        }

        // Apply payment method filter
        if ($paymentMethod) {
            $paymentsQuery->where('payment_method', $paymentMethod);
        }

        // Apply search filter
        if ($search) {
            $paymentsQuery->where(function ($query) use ($search) {
                $query->whereHas('order', function ($q) use ($search) {
                    $q->where('order_number', 'like', "%{$search}%")
                      ->orWhereHas('customer', function ($cq) use ($search) {
                          $cq->where('name', 'like', "%{$search}%");
                      });
                });
            });
        }

        // Get payments
        $payments = $paymentsQuery->orderBy('payment_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->appends($request->all());

        // Calculate KPI metrics
        $totalPayments = (clone $paymentsQuery)->sum('amount');
        $totalTransactions = (clone $paymentsQuery)->count();

        // Get unpaid orders total
        $unpaidOrdersQuery = Order::where('payment_status', 'unpaid');
        if ($startDate && $endDate) {
            $unpaidOrdersQuery->whereBetween('order_date', [$startDate, $endDate]);
        }
        $totalUnpaid = $unpaidOrdersQuery->sum('final_amount');

        // Get fully paid orders count
        $paidOrdersQuery = Order::where('payment_status', 'paid');
        if ($startDate && $endDate) {
            $paidOrdersQuery->whereBetween('order_date', [$startDate, $endDate]);
        }
        $paidOrdersCount = $paidOrdersQuery->count();

        // Get distinct payment methods for filter
        $paymentMethods = Payment::select('payment_method')
            ->distinct()
            ->whereNotNull('payment_method')
            ->pluck('payment_method');

        // Apply payment status filter (based on order payment_status)
        if ($paymentStatus) {
            $payments->getCollection()->transform(function ($payment) use ($paymentStatus) {
                if ($payment->order && $payment->order->payment_status == $paymentStatus) {
                    return $payment;
                }
                return null;
            })->filter();
        }

        return view('admin.payments.index', compact(
            'payments',
            'totalPayments',
            'totalTransactions',
            'totalUnpaid',
            'paidOrdersCount',
            'paymentMethods',
            'dateRange',
            'dateFrom',
            'dateTo',
            'paymentStatus',
            'paymentMethod',
            'search'
        ));
    }

    public function create()
    {
        // Get orders that are not fully paid
        $orders = Order::with('customer')
            ->whereIn('payment_status', ['unpaid', 'partial'])
            ->orderBy('order_date', 'desc')
            ->get();

        return view('admin.payments.create', compact('orders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:cash,transfer,ewallet',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string|max:500'
        ], [
            'order_id.required' => 'Order wajib dipilih.',
            'order_id.exists' => 'Order tidak ditemukan.',
            'amount.required' => 'Jumlah pembayaran wajib diisi.',
            'amount.numeric' => 'Jumlah pembayaran harus berupa angka.',
            'amount.min' => 'Jumlah pembayaran harus lebih dari 0.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
            'payment_date.required' => 'Tanggal pembayaran wajib diisi.',
            'payment_date.date' => 'Format tanggal tidak valid.',
        ]);

        DB::beginTransaction();
        try {
            $order = Order::findOrFail($request->order_id);

            // Create payment
            $payment = Payment::create([
                'order_id' => $request->order_id,
                'amount' => $request->amount,
                'paid_amount' => $request->amount,
                'remaining_amount' => max(0, $order->final_amount - $request->amount),
                'payment_method' => $request->payment_method,
                'status' => 'paid',
                'payment_date' => $request->payment_date,
                'notes' => $request->notes,
            ]);

            // Update order payment status
            $this->updateOrderPaymentStatus($order);

            DB::commit();

            return redirect()->route('admin.payments.index')
                ->with('success', 'Pembayaran berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan pembayaran: ' . $e->getMessage());
        }
    }

    public function edit(Payment $payment)
    {
        $payment->load('order.customer');
        
        // Get orders that are not fully paid (including current order)
        $orders = Order::with('customer')
            ->where(function ($query) use ($payment) {
                $query->whereIn('payment_status', ['unpaid', 'partial'])
                      ->orWhere('id', $payment->order_id);
            })
            ->orderBy('order_date', 'desc')
            ->get();

        return view('admin.payments.edit', compact('payment', 'orders'));
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:cash,transfer,ewallet',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string|max:500'
        ], [
            'order_id.required' => 'Order wajib dipilih.',
            'order_id.exists' => 'Order tidak ditemukan.',
            'amount.required' => 'Jumlah pembayaran wajib diisi.',
            'amount.numeric' => 'Jumlah pembayaran harus berupa angka.',
            'amount.min' => 'Jumlah pembayaran harus lebih dari 0.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
            'payment_date.required' => 'Tanggal pembayaran wajib diisi.',
            'payment_date.date' => 'Format tanggal tidak valid.',
        ]);

        DB::beginTransaction();
        try {
            $oldOrderId = $payment->order_id;
            $order = Order::findOrFail($request->order_id);

            // Update payment
            $payment->update([
                'order_id' => $request->order_id,
                'amount' => $request->amount,
                'paid_amount' => $request->amount,
                'remaining_amount' => max(0, $order->final_amount - $request->amount),
                'payment_method' => $request->payment_method,
                'payment_date' => $request->payment_date,
                'notes' => $request->notes,
            ]);

            // Update both old and new order payment status if order changed
            if ($oldOrderId != $request->order_id) {
                $oldOrder = Order::find($oldOrderId);
                if ($oldOrder) {
                    $this->updateOrderPaymentStatus($oldOrder);
                }
            }
            
            $this->updateOrderPaymentStatus($order);

            DB::commit();

            return redirect()->route('admin.payments.index')
                ->with('success', 'Data pembayaran berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui pembayaran: ' . $e->getMessage());
        }
    }

    public function destroy(Payment $payment)
    {
        DB::beginTransaction();
        try {
            $order = $payment->order;
            $payment->delete();

            // Update order payment status after deletion
            if ($order) {
                $this->updateOrderPaymentStatus($order);
            }

            DB::commit();

            return redirect()->route('admin.payments.index')
                ->with('success', 'Pembayaran berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat menghapus pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Update order payment status based on total payments
     */
    private function updateOrderPaymentStatus(Order $order)
    {
        $totalPaid = $order->payments()->sum('amount');
        $finalAmount = $order->final_amount;

        if ($totalPaid >= $finalAmount) {
            $order->payment_status = 'paid';
        } elseif ($totalPaid > 0) {
            $order->payment_status = 'partial';
        } else {
            $order->payment_status = 'unpaid';
        }

        $order->save();
    }

    /**
     * Calculate date range based on preset or custom dates
     */
    private function calculateDateRange($dateRange, $dateFrom, $dateTo)
    {
        $now = Carbon::now();

        switch ($dateRange) {
            case 'today':
                return [
                    'start' => $now->copy()->startOfDay(),
                    'end' => $now->copy()->endOfDay()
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
                    'start' => $dateFrom ? Carbon::parse($dateFrom)->startOfDay() : null,
                    'end' => $dateTo ? Carbon::parse($dateTo)->endOfDay() : null
                ];
            
            default: // 'all'
                return [
                    'start' => null,
                    'end' => null
                ];
        }
    }
}
