<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    /**
     * Show tracking form
     */
    public function index()
    {
        return view('public.tracking.index');
    }

    /**
     * Track order by code
     */
    public function track(Request $request)
    {
        $request->validate([
            'order_code' => 'required|string'
        ]);

        $order = Order::where('order_number', $request->order_code)
            ->with(['customer', 'employee', 'paymentMethod', 'items.service'])
            ->first();

        if (!$order) {
            return back()->with('error', 'Kode pesanan tidak ditemukan. Pastikan kode pesanan Anda benar.');
        }

        return view('public.tracking.result', compact('order'));
    }
}
