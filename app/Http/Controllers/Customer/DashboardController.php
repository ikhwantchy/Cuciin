<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $customer = Auth::user()->customer;

        if (!$customer) {
            // Handle case where user is logged in but has no customer record
            // This might happen if registration didn't create a customer record
            return redirect()->route('customer.profile.edit')
                ->with('error', 'Silakan lengkapi profil Anda terlebih dahulu.');
        }

        $totalOrders = $customer->orders()->count();
        $pendingOrders = $customer->orders()->where('status', 'diterima')->count();
        $processingOrders = $customer->orders()->whereIn('status', ['dalam_pengerjaan', 'siap_diambil_diantar', 'dalam_pengantaran'])->count();
        $completedOrders = $customer->orders()->where('status', 'selesai')->count();

        $recentOrders = $customer->orders()
            ->latest()
            ->take(5)
            ->get();

        // Loyalty points (placeholder - can be implemented later)
        $loyaltyPoints = $customer->loyalty_points ?? 0;
        
        // Voucher count (placeholder - can be implemented later)
        $voucherCount = 0; // Will be from vouchers table when implemented

        return view('customer.dashboard', compact(
            'totalOrders',
            'pendingOrders',
            'processingOrders',
            'completedOrders',
            'recentOrders',
            'loyaltyPoints',
            'voucherCount'
        ));
    }
}
