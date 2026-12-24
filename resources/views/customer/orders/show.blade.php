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
        background: #047857;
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
        border-color: #047857;
        background: #d1fae5;
    }

    .progress-step.active .progress-circle i {
        color: #047857;
    }

    .progress-step.completed .progress-circle {
        border-color: #047857;
        background: #047857;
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
        color: #047857;
        font-weight: 600;
    }

    .progress-step.completed .progress-label {
        color: #047857;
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
        background: #d1fae5;
        color: #047857;
    }

    .status-badge.dijemput,
    .status-badge.dicek,
    .status-badge.dalam_pengerjaan {
        background: #d1fae5;
        color: #047857;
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
        background: #d1fae5;
        padding: 1rem;
        border-radius: 8px;
        border: 2px solid #047857;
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
        color: #047857;
    }

    .total-amount {
        font-size: 1.5rem;
        font-weight: 700;
        color: #047857;
    }

    /* Pay Button */
    .btn-pay {
        display: block;
        width: 100%;
        padding: 0.875rem;
        background: #047857;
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
        background: #064e3b;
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
            @php
                $steps = $order->progressSteps();
                $stepKeys = array_keys($steps);
                $currentStep = array_search($order->status, $stepKeys);
                $icons = [
                    'diterima' => 'fa-clipboard-check',
                    'dijemput' => 'fa-motorcycle',
                    'dicek' => 'fa-magnifying-glass',
                    'dalam_pengerjaan' => 'fa-soap',
                    'siap_diambil_diantar' => 'fa-box',
                    'dalam_pengantaran' => 'fa-truck',
                    'selesai' => 'fa-flag-checkered',
                ];
            @endphp
            <div class="progress-line">
                <div class="progress-line-fill" style="width: {{ $currentStep ? $currentStep / (count($steps) - 1) * 100 : 0 }}%"></div>
            </div>

            @foreach($steps as $step => $label)
                @php
                    $isActive = $currentStep !== false && $currentStep === $loop->index;
                    $isCompleted = $currentStep !== false && $currentStep > $loop->index;
                @endphp

                <div class="progress-step {{ $isActive ? 'active' : '' }} {{ $isCompleted ? 'completed' : '' }}">
                    <div class="progress-circle">
                        <i class="fas {{ $icons[$step] }}"></i>
                    </div>
                    <div class="progress-label">{{ $label }}</div>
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
                    {{ $order->status_label }}
                </span>
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Status Pembayaran</span>
            <span class="info-value">
                <span class="status-badge {{ $order->payment_status }}">
                    {{ $order->payment_status_label }}
                </span>
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Metode Pembayaran</span>
            <span class="info-value">
                {{ $order->payment_method_label }}
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Penyerahan</span>
            <span class="info-value">{{ $order->handover_label }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">{{ $order->handover === 'pickup' ? 'Jadwal Jemput' : 'Tanggal Masuk' }}</span>
            <span class="info-value">{{ $order->pickup_date ? \Carbon\Carbon::parse($order->pickup_date)->format('d M Y') : '-' }}{{ $order->pickup_time ? ', ' . $order->pickup_time : '' }}</span>
        </div>

        @if($order->address)
        <div class="info-row">
            <span class="info-label">Alamat</span>
            <span class="info-value" style="text-align: right; max-width: 60%;">{{ $order->address->full_address }}</span>
        </div>
        @endif

        <div class="info-row">
            <span class="info-label">Estimasi Selesai</span>
            <span class="info-value">
                {{ $order->estimatedCompletionDate()?->format('d M Y') ?? '-' }}
            </span>
        </div>
    </div>

    <!-- Rincian & Pembayaran -->
    <div class="payment-section">
        <div class="info-header">
            <h2 class="info-title">Rincian & Pembayaran</h2>
        </div>

            <!-- Order Items -->
            @foreach($order->items as $item)
            <div class="order-item-card">
                <div class="item-header">
                    <div>
                        <div class="item-name">{{ $item->item_name }}</div>
                        <div class="item-detail">
                            {{ $item->amount_label }} × Rp {{ number_format($item->price_per_unit, 0, ',', '.') }}
                            @if($item->material)<br>Bahan: {{ $item->material }}@endif
                        </div>
                    </div>
                    <div class="item-price">
                        Rp {{ number_format($item->total_price, 0, ',', '.') }}
                    </div>
                </div>
            </div>
            @endforeach

            @if($order->payment_status == 'belum_dihitung')
            <div class="total-card">
                <div class="total-row">
                    <span class="total-label">Perkiraan</span>
                    <span class="total-amount">Rp {{ number_format($order->estimatedTotal(), 0, ',', '.') }}</span>
                </div>
                <p class="pending-text" style="margin: 0.75rem 0 0;">Harga akhir muncul di sini setelah barang kami cek. Kamu baru bayar setelah itu.</p>
            </div>
            @else
            <!-- Total -->
            <div class="total-card">
                <div class="total-row">
                    <span class="total-label">Total Pembayaran</span>
                    <span class="total-amount">Rp {{ number_format($order->final_amount, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Pay Button (if payment needed) -->
            @if($order->canBePaidByCustomer())
                @if($order->payment_method === 'cod')
                    <p style="text-align: center; margin: 1rem 0 0.5rem; font-size: 0.875rem; color: #333;">Bayar tunai ke kurir saat pesanan diantar.</p>
                @elseif($order->payment_method === 'cash')
                    <p style="text-align: center; margin: 1rem 0 0.5rem; font-size: 0.875rem; color: #333;">Bayar tunai saat datang ke outlet.</p>
                @endif
                <a href="{{ route('customer.orders.payment', $order) }}" class="btn-pay">
                    {{ $order->payment_method ? 'Ganti Metode Pembayaran' : 'Bayar Sekarang' }}
                </a>
            @elseif($order->payment_status == 'menunggu_verifikasi')
                <div style="background: #d1fae5; padding: 1rem; border-radius: 8px; text-align: center; margin-top: 1rem;">
                    <i class="fas fa-clock" style="font-size: 1.5rem; color: #047857; margin-bottom: 0.5rem;"></i>
                    <p style="font-size: 0.875rem; color: #047857; margin: 0; font-weight: 600;">Pembayaran Sedang Diverifikasi</p>
                </div>
            @elseif($order->payment_status == 'lunas')
                <div style="background: #d1fae5; padding: 1rem; border-radius: 8px; text-align: center; margin-top: 1rem;">
                    <i class="fas fa-check-circle" style="font-size: 1.5rem; color: #00aa13; margin-bottom: 0.5rem;"></i>
                    <p style="font-size: 0.875rem; color: #00aa13; margin: 0; font-weight: 600;">Pembayaran Lunas</p>
                </div>
            @endif
            @endif
    </div>

    @if($order->canBeCancelledByCustomer())
        <form action="{{ route('customer.orders.cancel', $order) }}" method="POST" style="padding: 1rem;" onsubmit="return confirm('Batalkan pesanan {{ $order->order_number }}?')">
            @csrf
            <button type="submit" class="btn btn-outline-danger w-100">Batalkan Pesanan</button>
        </form>
    @endif
</div>
@endsection
