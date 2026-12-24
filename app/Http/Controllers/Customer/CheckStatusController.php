<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class CheckStatusController extends Controller
{
    public function showForm()
    {
        return view('customer.check-status');
    }

    public function index()
    {
        return view('customer.check-status');
    }

    public function checkStatus(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $order = Order::with(['customer', 'orderItems.service', 'payments'])
            ->where('order_number', trim($request->code))
            ->first();

        if (!$order) {
            return redirect()->route('customer.check-status')->with('error', 'Pesanan tidak ditemukan. Cek kembali kode pesanan kamu.');
        }

        return view('customer.order-status', compact('order'));
    }
}