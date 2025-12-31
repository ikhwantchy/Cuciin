@extends('layouts.customer')

@section('page-title', 'Detail Pesanan')

@push('styles')
<style>
    /* Match create order style */
    body {
        background: #f8f9fa;
        margin: 0;
        padding: 0;
    }

    .container-fluid {
        padding: 0 !important;
        background: #f8f9fa;
    }

    /* Order Detail Container */
    .order-detail-container {
        max-width: 600px;
        margin: 0 auto;
        padding: 0;
        min-height: 100vh;
        background: #f8f9fa;
    }

    /* Header */
    .order-header {
        background: white;
        padding: 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
    }

    .btn-back {
        background: none;
        border: none;
        font-size: 1.25rem;
        color: #1a1a1a;
        cursor: pointer;
        padding: 0;
        display: flex;
        align-items: center;
    }

    .order-header-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1a1a1a;
        margin: 0;
    }

    /* Progress Tracker - Horizontal */
    .progress-tracker {
        background: white;
        padding: 1.5rem 1rem;
        margin-bottom: 0.75rem;
        border-radius: 0;
        overflow-x: auto;
    }

    .progress-steps {
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        min-width: 500px;
    }

    .progress-line {
        position: absolute;
        top: 20px;
        left: 0;
        right: 0;
        height: 2px;
        background: #e0e0e0;
        z-index: 0;
    }

    .progress-line-fill {
        height: 100%;
        background: #005ceb;
        transition: width 0.3s;
    }

    .progress-step {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
        position: relative;
        z-index: 1;
        flex: 1;
    }

    .progress-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: white;
        border: 2px solid #e0e0e0;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }

    .progress-circle i {
        font-size: 1rem;
        color: #9ca3af;
    }

    .progress-step.active .progress-circle {
        border-color: #005ceb;
        background: #e3f2fd;
    }

    .progress-step.active .progress-circle i {
        color: #005ceb;
    }

    .progress-step.completed .progress-circle {
        border-color: #005ceb;
        background: #005ceb;
    }

    .progress-step.completed .progress-circle i {
        color: white;
    }

    .progress-label {
        font-size: 0.75rem;
        color: #757575;
        text-align: center;
        line-height: 1.2;
    }

    .progress-step.active .progress-label {
        color: #005ceb;
        font-weight: 600;
    }

    .progress-step.completed .progress-label {
        color: #005ceb;
    }

    /* Info Section - Match create order */
    .info-section {
        background: white;
        padding: 1rem;
        margin-bottom: 0.75rem;
        border-radius: 12px;
    }

    .info-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1rem;
    }

    .info-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1a1a1a;
        margin: 0;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        font-size: 0.875rem;
        color: #757575;
    }

    .info-value {
        font-size: 0.875rem;
        font-weight: 600;
        color: #1a1a1a;
        text-align: right;
    }

    /* Status Badge */
    .status-badge {
        display: inline-block;
        padding: 0.375rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8125rem;
        font-weight: 600;
    }

    .status-badge.diterima {
        background: #e3f2fd;
        color: #005ceb;
    }

    .status-badge.dalam_pengerjaan {
        background: #e3f2fd;
        color: #005ceb;
    }

    .status-badge.selesai {
        background: #d1fae5;
        color: #00aa13;
    }

    .status-badge.batal {
        background: #fee2e2;
        color: #ef4444;
    }

    .status-badge.belum_dibayar {
        background: #fef3c7;
        color: #f59e0b;
    }

    .status-badge.lunas {
        background: #d1fae5;
        color: #00aa13;
    }

    /* Payment Section */
    .payment-section {
        background: white;
        padding: 1rem;
        margin-bottom: 0.75rem;
        border-radius: 12px;
    }

    /* Order Item Card */
    .order-item-card {
        background: #f8f9fa;
        padding: 0.875rem;
        border-radius: 8px;
        margin-bottom: 0.75rem;
        border: 1px solid #e0e0e0;
    }

    .item-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 0.5rem;
    }

    .item-name {
        font-size: 0.9375rem;
        font-weight: 600;
        color: #1a1a1a;
    }

    .item-price {
        font-size: 1.125rem;
        font-weight: 700;
        color: #1a1a1a;
    }

    .item-detail {
        font-size: 0.875rem;
        color: #757575;
    }

    /* Total Card */
    .total-card {
        background: #e3f2fd;
        padding: 1rem;
        border-radius: 8px;
        border: 2px solid #005ceb;
        margin-top: 0.75rem;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .total-label {
        font-size: 0.9375rem;
        font-weight: 600;
        color: #005ceb;
    }

    .total-amount {
        font-size: 1.5rem;
        font-weight: 700;
        color: #005ceb;
    }

    /* Pay Button */
    .btn-pay {
        display: block;
        width: 100%;
        padding: 0.875rem;
        background: #005ceb;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 0.9375rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        margin-top: 1rem;
        text-align: center;
        text-decoration: none;
    }

    .btn-pay:hover {
        background: #0047b3;
        color: white;
        text-decoration: none;
    }

    /* Pending Payment Message */
    .pending-payment {
        background: #f8f9fa;
        padding: 2rem 1rem;
        border-radius: 8px;
        text-align: center;
        border: 1px dashed #cbd5e1;
    }

    .pending-icon {
        font-size: 2.5rem;
        color: #9ca3af;
        margin-bottom: 1rem;
    }

    .pending-text {
        font-size: 0.875rem;
        color: #757575;
        margin: 0;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .order-header {
            padding: 0.875rem;
        }

        .progress-tracker {
            padding: 1.25rem 0.875rem;
        }

        .progress-steps {
            min-width: 450px;
        }

        .progress-circle {
            width: 36px;
            height: 36px;
        }

        .progress-label {
            font-size: 0.6875rem;
        }

        .info-section,
        .payment-section {
            padding: 0.875rem;
        }
    }
</style>
@endpush

@section('content')
<div class="order-detail-container">
    <!-- Header -->
    <div class="order-header">
        <button class="btn-back" onclick="window.history.back()">
            <i class="fas fa-arrow-left"></i>
        </button>
        <h1 class="order-header-title">Detail Pesanan</h1>
    </div>

    <!-- Progress Tracker -->
    <div class="progress-tracker">
        <div class="progress-steps">
            <div class="progress-line">
                @php
                    $statusOrder = [
                        'diterima' => 1,
                        'dalam_pengerjaan' => 2,
                        'siap_diambil_diantar' => 3,
                        'dalam_pengantaran' => 4,
                        'selesai' => 5
                    ];
                    $currentStep = $statusOrder[$order->status] ?? 0;
                    $progressPercent = (($currentStep - 1) / 4) * 100;
                @endphp
                <div class="progress-line-fill" style="width: {{ $progressPercent }}%"></div>
            </div>

            @foreach(['diterima', 'dalam_pengerjaan', 'siap_diambil_diantar', 'dalam_pengantaran', 'selesai'] as $step)
                @php
                    $stepIndex = $statusOrder[$step] ?? 0;
                    $isActive = ($currentStep == $stepIndex);
                    $isCompleted = ($currentStep > $stepIndex);
                    
                    $icons = [
                        'diterima' => 'fa-check-circle',
                        'dalam_pengerjaan' => 'fa-cog',
                        'siap_diambil_diantar' => 'fa-box',
                        'dalam_pengantaran' => 'fa-truck',
                        'selesai' => 'fa-flag-checkered'
                    ];
                    
                    $labels = [
                        'diterima' => 'Diterima',
                        'dalam_pengerjaan' => 'Proses',
                        'siap_diambil_diantar' => 'Siap',
                        'dalam_pengantaran' => 'Diantar',
                        'selesai' => 'Selesai'
                    ];
                @endphp
                
                <div class="progress-step {{ $isActive ? 'active' : '' }} {{ $isCompleted ? 'completed' : '' }}">
                    <div class="progress-circle">
                        <i class="fas {{ $icons[$step] }}"></i>
                    </div>
                    <div class="progress-label">{{ $labels[$step] }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Informasi Pesanan -->
    <div class="info-section">
        <div class="info-header">
            <h2 class="info-title">Informasi Pesanan</h2>
        </div>

        <div class="info-row">
            <span class="info-label">Status Pesanan</span>
            <span class="info-value">
                <span class="status-badge {{ $order->status }}">
                    @php
                        $statusLabels = [
                            'diterima' => 'Diterima',
                            'dalam_pengerjaan' => 'Dalam Pengerjaan',
                            'siap_diambil_diantar' => 'Siap Diambil/Diantar',
                            'dalam_pengantaran' => 'Dalam Pengantaran',
                            'selesai' => 'Selesai',
                            'batal' => 'Dibatalkan',
                        ];
                    @endphp
                    {{ $statusLabels[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status)) }}
                </span>
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Status Pembayaran</span>
            <span class="info-value">
                <span class="status-badge {{ $order->payment_status }}">
                    @php
                        $paymentLabels = [
                            'belum_dihitung' => 'Belum Dihitung',
                            'belum_dibayar' => 'Belum Dibayar',
                            'menunggu_verifikasi' => 'Menunggu Verifikasi',
                            'lunas' => 'Lunas',
                            'ditolak' => 'Ditolak',
                        ];
                    @endphp
                    {{ $paymentLabels[$order->payment_status] ?? ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                </span>
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Metode Pembayaran</span>
            <span class="info-value">
                @if($order->midtrans_payment_type)
                    {{ strtoupper($order->midtrans_payment_type) }}
                @elseif($order->paymentMethod)
                    {{ $order->paymentMethod->name }}
                @else
                    Belum Dipilih
                @endif
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Tanggal Masuk</span>
            <span class="info-value">{{ $order->pickup_date ? \Carbon\Carbon::parse($order->pickup_date)->format('d M Y') : '-' }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Estimasi Selesai</span>
            <span class="info-value">
                @php
                    // Get max duration from order items
                    $maxDuration = 0;
                    
                    if($order->items && $order->items->count() > 0) {
                        foreach($order->items as $item) {
                            if($item->service) {
                                $duration = $item->service->duration_days ?? 0;
                                if($duration > $maxDuration) {
                                    $maxDuration = $duration;
                                }
                            }
                        }
                    }
                    
                    // Calculate estimated completion date
                    if($order->pickup_date && $maxDuration > 0) {
                        $estimatedDate = \Carbon\Carbon::parse($order->pickup_date)->addDays($maxDuration);
                        echo $estimatedDate->format('d M Y') . ' (' . $maxDuration . ' hari)';
                    } else {
                        echo '-';
                    }
                @endphp
            </span>
        </div>
    </div>

    <!-- Rincian & Pembayaran -->
    <div class="payment-section">
        <div class="info-header">
            <h2 class="info-title">Rincian & Pembayaran</h2>
        </div>

        @if($order->payment_status == 'belum_dihitung')
            <div class="pending-payment">
                <i class="fas fa-scale-balanced pending-icon"></i>
                <p class="pending-text">Total harga akan muncul setelah pakaian ditimbang di outlet.</p>
            </div>
        @else
            <!-- Order Items -->
            @foreach($order->items as $item)
            <div class="order-item-card">
                <div class="item-header">
                    <div>
                        <div class="item-name">{{ $item->item_name }}</div>
                        <div class="item-detail">
                            @if($item->service && $item->service->type == 'kg')
                                {{ $item->quantity }} Kg × Rp {{ number_format($item->price_per_unit, 0, ',', '.') }}
                            @else
                                {{ $item->quantity }} Pcs × Rp {{ number_format($item->price_per_unit, 0, ',', '.') }}
                            @endif
                        </div>
                    </div>
                    <div class="item-price">
                        Rp {{ number_format($item->total_price, 0, ',', '.') }}
                    </div>
                </div>
            </div>
            @endforeach

            <!-- Total -->
            <div class="total-card">
                <div class="total-row">
                    <span class="total-label">Total Pembayaran</span>
                    <span class="total-amount">Rp {{ number_format($order->final_amount, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Pay Button (if payment needed) -->
            @if($order->payment_status == 'belum_dibayar')
                <a href="{{ route('customer.orders.payment', $order) }}" class="btn-pay">
                    Bayar Sekarang
                </a>
            @elseif($order->payment_status == 'menunggu_verifikasi')
                <div style="background: #e3f2fd; padding: 1rem; border-radius: 8px; text-align: center; margin-top: 1rem;">
                    <i class="fas fa-clock" style="font-size: 1.5rem; color: #005ceb; margin-bottom: 0.5rem;"></i>
                    <p style="font-size: 0.875rem; color: #005ceb; margin: 0; font-weight: 600;">Pembayaran Sedang Diverifikasi</p>
                </div>
            @elseif($order->payment_status == 'lunas')
                <div style="background: #d1fae5; padding: 1rem; border-radius: 8px; text-align: center; margin-top: 1rem;">
                    <i class="fas fa-check-circle" style="font-size: 1.5rem; color: #00aa13; margin-bottom: 0.5rem;"></i>
                    <p style="font-size: 0.875rem; color: #00aa13; margin: 0; font-weight: 600;">Pembayaran Lunas</p>
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
