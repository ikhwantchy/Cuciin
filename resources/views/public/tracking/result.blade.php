@extends('layouts.public')

@section('title', 'Track Order - ' . $order->order_number)

@push('styles')
<style>
    body {
        background: #f5f5f5;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    }
    
    .track-container {
        min-height: 100vh;
        background: #f5f5f5;
        padding-bottom: 100px;
    }
    
    .track-header {
        background: white;
        padding: 16px 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.08);
        position: sticky;
        top: 0;
        z-index: 100;
    }
    
    .track-header-content {
        max-width: 600px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        gap: 16px;
    }
    
    .back-btn {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #333;
        text-decoration: none;
    }
    
    .track-title {
        margin: 0;
        font-size: 1.125rem;
        font-weight: 600;
        color: #333;
    }
    
    .track-content {
        max-width: 600px;
        margin: 0 auto;
        padding: 20px;
    }
    
    .order-number {
        font-size: 1rem;
        font-weight: 600;
        color: #333;
        margin: 0 0 20px 0;
    }
    
    .card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    
    .timeline-container {
        position: relative;
        padding-left: 40px;
    }
    
    .timeline-line {
        position: absolute;
        left: 11px;
        top: 32px;
        bottom: 32px;
        width: 2px;
        background: #e0e0e0;
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 24px;
    }
    
    .timeline-item:last-child {
        margin-bottom: 0;
    }
    
    .timeline-dot {
        position: absolute;
        left: -40px;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .timeline-dot.active {
        background: #005ceb;
    }
    
    .timeline-dot.inactive {
        background: #e0e0e0;
    }
    
    .timeline-dot i {
        font-size: 12px;
    }
    
    .timeline-dot.active i {
        color: white;
    }
    
    .timeline-dot.inactive i {
        color: #999;
    }
    
    .timeline-label {
        font-size: 0.9375rem;
        font-weight: 600;
        margin: 0 0 4px 0;
    }
    
    .timeline-label.active {
        color: #333;
    }
    
    .timeline-label.inactive {
        color: #999;
    }
    
    .timeline-time {
        font-size: 0.8125rem;
        color: #999;
        margin: 0;
    }
    
    .section-title {
        font-size: 1rem;
        font-weight: 600;
        color: #333;
        margin: 0 0 16px 0;
    }
    
    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .detail-row:last-child {
        border-bottom: none;
    }
    
    .detail-label {
        font-size: 0.875rem;
        color: #666;
    }
    
    .detail-value {
        font-size: 0.875rem;
        color: #333;
        font-weight: 500;
        text-align: right;
    }
    
    .info-section {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 12px;
    }
    
    .info-label {
        font-size: 0.8125rem;
        color: #666;
        margin: 0 0 4px 0;
    }
    
    .info-value {
        font-size: 0.9375rem;
        color: #333;
        font-weight: 600;
        margin: 0;
    }
    
    .payment-badge {
        display: inline-block;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        text-align: center;
    }
    
    .payment-badge.pending {
        background: #FFF3CD;
        color: #856404;
    }
    
    .payment-badge.paid {
        background: #D4EDDA;
        color: #155724;
    }
    
    .track-button {
        position: fixed;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        width: calc(100% - 40px);
        max-width: 560px;
        background: #005ceb;
        color: white;
        border: none;
        border-radius: 12px;
        padding: 16px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(0, 92, 235, 0.3);
        text-decoration: none;
        display: block;
        text-align: center;
    }
    
    .track-button:hover {
        background: #0047b3;
    }
    
    .icon-section {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
    }
    
    .icon-section i {
        color: #005ceb;
        font-size: 1.125rem;
    }
</style>
@endpush

@section('content')
<div class="track-container">
    {{-- Header --}}
    <div class="track-header">
        <div class="track-header-content">
            <a href="{{ route('track-order') }}" class="back-btn">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <h1 class="track-title">Track Order</h1>
        </div>
    </div>

    <div class="track-content">
        {{-- Order Number --}}
        <p class="order-number">Order #{{ $order->order_number }}</p>

        {{-- Timeline Status --}}
        <div class="card">
            @php
                $statuses = [
                    'diterima' => ['label' => 'Diterima', 'time' => $order->created_at],
                    'dalam_pengerjaan' => ['label' => 'Proses', 'time' => null],
                    'siap_diambil_diantar' => ['label' => 'Siap', 'time' => null],
                    'dalam_pengantaran' => ['label' => 'Diantar', 'time' => null],
                    'selesai' => ['label' => 'Selesai', 'time' => null],
                ];
                
                $currentStatusIndex = array_search($order->status, array_keys($statuses));
            @endphp

            <div class="timeline-container">
                <div class="timeline-line"></div>
                
                @foreach($statuses as $statusKey => $statusInfo)
                    @php
                        $statusIndex = array_search($statusKey, array_keys($statuses));
                        $isActive = $statusIndex <= $currentStatusIndex;
                    @endphp
                    
                    <div class="timeline-item">
                        <div class="timeline-dot {{ $isActive ? 'active' : 'inactive' }}">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <h4 class="timeline-label {{ $isActive ? 'active' : 'inactive' }}">
                            {{ $statusInfo['label'] }}
                        </h4>
                        @if($isActive && $statusInfo['time'])
                            <p class="timeline-time">{{ $statusInfo['time']->format('d M Y, H:i') }} WIB</p>
                        @elseif(!$isActive && $statusKey === 'selesai' && $order->status !== 'selesai')
                            <p class="timeline-time">Expected {{ now()->addDays(3)->format('d M Y, H:i') }} WIB</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Order Details --}}
        <div class="card">
            <h3 class="section-title">Order Details</h3>
            
            @if($order->items && $order->items->count() > 0)
                @foreach($order->items as $item)
                    <div class="detail-row">
                        <span class="detail-label">{{ $item->service->name ?? $item->item_name ?? 'Layanan' }}</span>
                        <span class="detail-value">
                            @if($item->total_price)
                                Rp {{ number_format($item->total_price, 0, ',', '.') }}
                            @elseif($item->price_per_unit && $item->quantity)
                                Rp {{ number_format($item->price_per_unit * $item->quantity, 0, ',', '.') }}
                            @else
                                Belum dihitung
                            @endif
                        </span>
                    </div>
                @endforeach
            @else
                <p class="text-muted" style="margin: 0; font-size: 0.875rem; color: #999;">Tidak ada item</p>
            @endif
        </div>

        {{-- Customer Info --}}
        <div class="card">
            <div class="icon-section">
                <i class="fa-solid fa-user"></i>
                <h3 class="section-title" style="margin: 0;">Informasi Pelanggan</h3>
            </div>
            
            <div class="info-section">
                <p class="info-label">Nama</p>
                <p class="info-value">{{ $order->customer->name }}</p>
            </div>
            
            <div class="info-section">
                <p class="info-label">Telepon</p>
                <p class="info-value">{{ $order->customer->phone }}</p>
            </div>
        </div>

        {{-- Service Details --}}
        <div class="card">
            <div class="icon-section">
                <i class="fa-solid fa-shirt"></i>
                <h3 class="section-title" style="margin: 0;">Detail Layanan</h3>
            </div>
            
            @if($order->items && $order->items->count() > 0)
                @foreach($order->items as $item)
                    <div class="info-section">
                        <p class="info-value">{{ $item->service->name ?? $item->item_name ?? 'Layanan' }}</p>
                        <p class="info-label">
                            @if($item->quantity)
                                {{ $item->quantity }} item
                            @else
                                Belum ditentukan
                            @endif
                            @if($item->weight)
                                • {{ $item->weight }} kg
                            @endif
                        </p>
                    </div>
                @endforeach
            @else
                <p class="text-muted" style="margin: 0; font-size: 0.875rem; color: #999;">Tidak ada layanan</p>
            @endif
            
            @if($order->total_weight)
                <div class="detail-row" style="margin-top: 12px; padding-top: 12px; border-top: 1px solid #e0e0e0;">
                    <span class="detail-label">Total Berat</span>
                    <span class="detail-value">{{ $order->total_weight }} kg</span>
                </div>
            @endif
            
            @if($order->final_amount)
                <div class="detail-row" style="background: #f0f0ff; margin: 12px -20px -20px -20px; padding: 16px 20px; border-radius: 0 0 16px 16px;">
                    <span class="detail-label" style="font-weight: 600; color: #333;">Total Pembayaran</span>
                    <span class="detail-value" style="font-size: 1.125rem; font-weight: 700; color: #005ceb;">Rp {{ number_format($order->final_amount, 0, ',', '.') }}</span>
                </div>
            @endif
        </div>

        {{-- Payment Status --}}
        <div class="card">
            <div class="icon-section">
                <i class="fa-solid fa-credit-card"></i>
                <h3 class="section-title" style="margin: 0;">Status Pembayaran</h3>
            </div>
            
            <div class="payment-badge {{ $order->payment_status === 'lunas' ? 'paid' : 'pending' }}" style="width: 100%; display: block;">
                @if($order->payment_status === 'lunas')
                    <i class="fa-solid fa-check-circle"></i> Lunas
                @else
                    <i class="fa-solid fa-hourglass-half"></i> Belum Lunas
                @endif
            </div>
        </div>
    </div>

    {{-- Track Live Location Button --}}
    <a href="#" class="track-button">
        Track Live Location
    </a>
</div>
@endsection
