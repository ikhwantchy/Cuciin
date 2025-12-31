@extends('layouts.customer')

@section('page-title', 'Riwayat Pesanan')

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

    /* Order History Container */
    .order-history-container {
        max-width: 600px;
        margin: 0 auto;
        padding: 0;
        min-height: 100vh;
        background: #f8f9fa;
    }

    /* Header */
    .order-history-header {
        background: white;
        padding: 1rem;
        margin-bottom: 0.75rem;
    }

    .order-history-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1a1a1a;
        margin: 0 0 0.25rem 0;
    }

    .order-history-subtitle {
        font-size: 0.875rem;
        color: #757575;
        margin: 0;
    }

    /* Filter Tabs - Match create order style */
    .order-filter-tabs {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        padding: 0 1rem;
        background: white;
        padding-top: 0.75rem;
        padding-bottom: 0.75rem;
    }
    
    .order-filter-tabs::-webkit-scrollbar {
        display: none;
    }
    
    .filter-tab {
        flex-shrink: 0;
        padding: 0.5rem 1rem;
        background: #f0f0f0;
        border-radius: 20px;
        text-decoration: none;
        color: #757575;
        font-size: 0.875rem;
        font-weight: 600;
        transition: all 0.2s ease;
        border: none;
    }
    
    .filter-tab.active {
        background: #005ceb;
        color: white;
    }
    
    /* Orders Container */
    .orders-container {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        padding: 0 1rem 1rem 1rem;
    }
    
    /* Order Card - Match create order style */
    .order-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        transition: all 0.2s ease;
    }
    
    .order-card:active {
        transform: scale(0.98);
    }
    
    .order-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 1rem;
        background: #f8f9fa;
        border-bottom: 1px solid #e0e0e0;
    }
    
    .order-date {
        font-size: 0.8125rem;
        color: #757575;
        font-weight: 500;
    }
    
    .order-number {
        font-size: 0.75rem;
        color: #9ca3af;
    }
    
    .order-card-body {
        display: flex;
        gap: 0.75rem;
        padding: 1rem;
        align-items: flex-start;
    }
    
    /* Order Icon - Use blue theme */
    .order-icon {
        flex-shrink: 0;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #e3f2fd;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #005ceb;
        font-size: 1.25rem;
    }
    
    .order-info {
        flex: 1;
        min-width: 0;
    }
    
    .order-title {
        font-size: 0.9375rem;
        font-weight: 600;
        color: #1a1a1a;
        margin: 0 0 0.25rem 0;
    }
    
    .order-address {
        font-size: 0.8125rem;
        color: #757575;
        margin: 0 0 0.5rem 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    
    /* Status Badge - Match create order colors */
    .order-status {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.25rem 0.5rem;
        border-radius: 12px;
    }
    
    .order-status i {
        font-size: 0.6875rem;
    }
    
    .order-status-success {
        background: #d1fae5;
        color: #00aa13;
    }
    
    .order-status-primary {
        background: #e3f2fd;
        color: #005ceb;
    }
    
    .order-status-danger {
        background: #fee2e2;
        color: #ef4444;
    }
    
    .order-status-warning {
        background: #fef3c7;
        color: #f59e0b;
    }
    
    .order-status-secondary {
        background: #f0f0f0;
        color: #757575;
    }
    
    .order-price {
        flex-shrink: 0;
        font-size: 1rem;
        font-weight: 700;
        color: #1a1a1a;
        text-align: right;
    }
    
    .order-card-footer {
        padding: 0.75rem 1rem;
        border-top: 1px solid #f0f0f0;
        display: flex;
        justify-content: flex-end;
    }
    
    /* Action Buttons - Match create order style */
    .btn-order-action {
        padding: 0.625rem 1.25rem;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
        display: inline-block;
        text-align: center;
    }
    
    .btn-order-primary {
        background: #005ceb;
        color: white;
    }
    
    .btn-order-primary:hover {
        background: #0047b3;
        color: white;
    }
    
    .btn-order-secondary {
        background: white;
        color: #005ceb;
        border: 1.5px solid #005ceb;
    }
    
    .btn-order-secondary:hover {
        background: #e3f2fd;
        color: #005ceb;
    }
    
    /* Empty State */
    .empty-state {
        background: white;
        border-radius: 12px;
        padding: 3rem 1.5rem;
        text-align: center;
    }
    
    .empty-state-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 1rem;
        background: #f0f0f0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #9ca3af;
        font-size: 2rem;
    }
    
    .empty-state-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1a1a1a;
        margin: 0 0 0.5rem 0;
    }
    
    .empty-state-text {
        font-size: 0.875rem;
        color: #757575;
        margin: 0 0 1.5rem 0;
    }
    
    .btn {
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-size: 0.9375rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        transition: all 0.2s;
    }
    
    .btn-primary {
        background: #005ceb;
        color: white;
    }
    
    .btn-primary:hover {
        background: #0047b3;
        color: white;
    }
    
    .btn-secondary {
        background: white;
        color: #005ceb;
        border: 1.5px solid #005ceb;
    }
    
    .btn-secondary:hover {
        background: #e3f2fd;
        color: #005ceb;
    }
    
    /* Mobile Responsive */
    @media (max-width: 768px) {
        .order-icon {
            width: 44px;
            height: 44px;
            font-size: 1.125rem;
        }
        
        .order-title {
            font-size: 0.875rem;
        }
        
        .order-address {
            font-size: 0.75rem;
        }
        
        .order-price {
            font-size: 0.9375rem;
        }
    }
</style>
@endpush

@section('content')
<div class="order-history-container">
    <!-- Header -->
    <div class="order-history-header">
        <h1 class="order-history-title">Riwayat Pesanan</h1>
        <p class="order-history-subtitle">Semua pesanan laundry Anda</p>
    </div>

    <!-- Filter Tabs -->
    <div class="order-filter-tabs">
        <a href="{{ route('customer.orders.index') }}" 
           class="filter-tab {{ !request('status') ? 'active' : '' }}">
            Semua
        </a>
        <a href="{{ route('customer.orders.index', ['status' => 'dalam_proses']) }}" 
           class="filter-tab {{ request('status') == 'dalam_proses' ? 'active' : '' }}">
            Proses
        </a>
        <a href="{{ route('customer.orders.index', ['status' => 'selesai']) }}" 
           class="filter-tab {{ request('status') == 'selesai' ? 'active' : '' }}">
            Selesai
        </a>
        <a href="{{ route('customer.orders.index', ['status' => 'batal']) }}" 
           class="filter-tab {{ request('status') == 'batal' ? 'active' : '' }}">
            Dibatalkan
        </a>
    </div>

    <!-- Orders List -->
    <div class="orders-container">
        @forelse($orders as $order)
        <div class="order-card">
            <div class="order-card-header">
                <span class="order-date">{{ $order->created_at->format('d M, H:i') }}</span>
                <span class="order-number">#{{ $order->order_number }}</span>
            </div>
            
            <div class="order-card-body">
                <!-- Icon -->
                <div class="order-icon">
                    <i class="fas fa-tshirt"></i>
                </div>
                
                <!-- Order Info -->
                <div class="order-info">
                    <h3 class="order-title">Laundry Service</h3>
                    <p class="order-address">
                        {{ Str::limit($order->pickup_address ?? 'Alamat Pickup', 40) }}
                    </p>
                    
                    <!-- Status Badge -->
                    @php
                        $statusConfig = [
                            'selesai' => ['icon' => 'check-circle', 'text' => 'Selesai', 'class' => 'success'],
                            'dalam_pengerjaan' => ['icon' => 'cog', 'text' => 'Dalam Pengerjaan', 'class' => 'primary'],
                            'diterima' => ['icon' => 'check', 'text' => 'Diterima', 'class' => 'primary'],
                            'batal' => ['icon' => 'times-circle', 'text' => 'Dibatalkan', 'class' => 'danger'],
                            'belum_dibayar' => ['icon' => 'clock', 'text' => 'Belum Dibayar', 'class' => 'warning'],
                        ];
                        $config = $statusConfig[$order->status] ?? ['icon' => 'info-circle', 'text' => ucfirst(str_replace('_', ' ', $order->status)), 'class' => 'secondary'];
                    @endphp
                    
                    <div class="order-status order-status-{{ $config['class'] }}">
                        <i class="fas fa-{{ $config['icon'] }}"></i>
                        <span>{{ $config['text'] }}</span>
                    </div>
                </div>
                
                <!-- Price -->
                <div class="order-price">
                    Rp{{ number_format($order->final_amount, 0, ',', '.') }}
                </div>
            </div>
            
            <!-- Action Button -->
            <div class="order-card-footer">
                @if($order->status == 'selesai')
                <a href="{{ route('customer.orders.create') }}" class="btn-order-action btn-order-primary">
                    Pesan Lagi
                </a>
                @else
                <a href="{{ route('customer.orders.show', $order) }}" class="btn-order-action btn-order-secondary">
                    Lihat Detail
                </a>
                @endif
            </div>
        </div>
        @empty
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-box-open"></i>
            </div>
            <h3 class="empty-state-title">Tidak ada pesanan</h3>
            <p class="empty-state-text">
                @if(request('status'))
                    Tidak ada pesanan dengan status tersebut
                @else
                    Anda belum memiliki riwayat pesanan
                @endif
            </p>
            @if(request('status'))
                <a href="{{ route('customer.orders.index') }}" class="btn btn-secondary">Reset Filter</a>
            @else
                <a href="{{ route('customer.orders.create') }}" class="btn btn-primary">Buat Pesanan Baru</a>
            @endif
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($orders->hasPages())
    <div style="padding: 0 1rem 1rem 1rem;">
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection
