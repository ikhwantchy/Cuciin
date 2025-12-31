@extends('layouts.customer')

@section('page-title', 'Dashboard')

@section('content')
    {{-- MOBILE VIEW --}}
    <div class="mobile-dashboard d-lg-none">
        {{-- Search Bar --}}
        <div class="mobile-search-container">
            <div class="mobile-search-box">
                <i class="fa-solid fa-search"></i>
                <input type="text" placeholder="Cari layanan laundry..." readonly onclick="window.location.href='{{ route('customer.orders.create') }}'">
            </div>
        </div>

        {{-- Promo Carousel --}}
        @include('customer.partials.promo-carousel')

        {{-- Greeting --}}
        <div class="mobile-greeting">
            <h1>Halo, {{ auth()->user()->name }}! 👋</h1>
            <p>Selamat datang kembali di Cuciin. Berikut ringkasan pesanan Anda.</p>
        </div>

        {{-- Stats Grid Mobile --}}
        <div class="mobile-stats-grid">
            <div class="mobile-stat-card">
                <div class="mobile-stat-icon blue">
                    <i class="fa-solid fa-shopping-bag"></i>
                </div>
                <span class="mobile-stat-label">Total Pesanan</span>
                <span class="mobile-stat-value">{{ $totalOrders }}</span>
            </div>
            <div class="mobile-stat-card">
                <div class="mobile-stat-icon orange">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <span class="mobile-stat-label">Belum Diproses</span>
                <span class="mobile-stat-value">{{ $pendingOrders }}</span>
            </div>
            <div class="mobile-stat-card">
                <div class="mobile-stat-icon cyan">
                    <i class="fa-solid fa-spinner"></i>
                </div>
                <span class="mobile-stat-label">Sedang Dikerjakan</span>
                <span class="mobile-stat-value">{{ $processingOrders }}</span>
            </div>
            <div class="mobile-stat-card">
                <div class="mobile-stat-icon green">
                    <i class="fa-solid fa-check-circle"></i>
                </div>
                <span class="mobile-stat-label">Selesai</span>
                <span class="mobile-stat-value">{{ $completedOrders }}</span>
            </div>
        </div>

        {{-- Quick Actions Mobile --}}
        <div class="mobile-services-section">
            <h2 class="mobile-section-title">Layanan Kami</h2>
            <div class="mobile-services-grid">
                <a href="{{ route('customer.orders.create') }}" class="mobile-service-item">
                    <div class="mobile-service-icon blue">
                        <i class="fa-solid fa-plus"></i>
                    </div>
                    <span>Pesan Baru</span>
                </a>
                <a href="{{ route('track-order') }}" class="mobile-service-item">
                    <div class="mobile-service-icon orange">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <span>Lacak Pesanan</span>
                </a>
                <a href="{{ route('customer.orders.create') }}" class="mobile-service-item">
                    <div class="mobile-service-icon green">
                        <i class="fa-solid fa-bolt"></i>
                        <span class="service-badge">CEPAT</span>
                    </div>
                    <span>Cuci Kilat</span>
                </a>
                <a href="{{ route('customer.orders.index') }}" class="mobile-service-item">
                    <div class="mobile-service-icon purple">
                        <i class="fa-solid fa-history"></i>
                    </div>
                    <span>Riwayat</span>
                </a>
                <a href="{{ route('customer.addresses.index') }}" class="mobile-service-item">
                    <div class="mobile-service-icon pink">
                        <i class="fa-solid fa-map-marker-alt"></i>
                        <span class="service-badge green">GRATIS</span>
                    </div>
                    <span>Alamat</span>
                </a>
                <a href="{{ route('customer.profile.edit') }}" class="mobile-service-item">
                    <div class="mobile-service-icon teal">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <span>Profil</span>
                </a>
            </div>
        </div>
    </div>

    {{-- DESKTOP VIEW (unchanged) --}}
    <div class="desktop-dashboard d-none d-lg-block">
        {{-- Promo Carousel --}}
        @include('customer.partials.promo-carousel')
        
        <div>
            <h1 class="page-title">Halo, {{ auth()->user()->name }}! 👋</h1>
            <p class="page-subtitle">Selamat datang kembali di Cuciin. Berikut ringkasan pesanan Anda.</p>

            {{-- Stats Grid --}}
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #eff6ff; color: #3b82f6;">
                        <i class="fa-solid fa-shopping-bag"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Total Pesanan</h3>
                        <p>{{ $totalOrders }}</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: #fff7ed; color: #c2410c;">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Belum Diproses</h3>
                        <p>{{ $pendingOrders }}</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: #f0f9ff; color: #0284c7;">
                        <i class="fa-solid fa-spinner"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Sedang Dikerjakan</h3>
                        <p>{{ $processingOrders }}</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: #f0fdf4; color: #15803d;">
                        <i class="fa-solid fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Selesai</h3>
                        <p>{{ $completedOrders }}</p>
                    </div>
                </div>
            </div>

            {{-- Quick Actions Grid --}}
            @include('customer.partials.quick-actions')
        </div>
    </div>
@endsection

@push('styles')
<style>
/* ========================================
   MOBILE DASHBOARD STYLES
   ======================================== */

/* Search Bar */
.mobile-search-container {
    padding: 0 1rem 1rem;
    margin-top: -0.5rem;
}

.mobile-search-box {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    background: #f1f5f9;
    border-radius: 12px;
    padding: 0.875rem 1rem;
    cursor: pointer;
    transition: all 0.2s ease;
}

.mobile-search-box:hover {
    background: #e2e8f0;
}

.mobile-search-box i {
    color: #94a3b8;
    font-size: 1rem;
}

.mobile-search-box input {
    flex: 1;
    border: none;
    background: transparent;
    font-size: 0.9rem;
    color: #64748b;
    cursor: pointer;
    outline: none;
}


/* Mobile Greeting */
.mobile-greeting {
    padding: 1.25rem 1rem 0.75rem;
}

.mobile-greeting h1 {
    font-size: 1.375rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 0.25rem 0;
}

.mobile-greeting p {
    font-size: 0.875rem;
    color: #64748b;
    margin: 0;
    line-height: 1.4;
}

/* Mobile Stats Grid */
.mobile-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0.5rem;
    padding: 0.75rem 1rem;
}

.mobile-stat-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    background: white;
    border-radius: 16px;
    padding: 1rem 0.5rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    border: 1px solid #f1f5f9;
}

.mobile-stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.625rem;
    font-size: 1.125rem;
}

.mobile-stat-icon.blue {
    background: #e3f2fd;
    color: #005ceb;
}

.mobile-stat-icon.orange {
    background: #fff7ed;
    color: #ea580c;
}

.mobile-stat-icon.cyan {
    background: #e3f2fd;
    color: #005ceb;
}

.mobile-stat-icon.green {
    background: #d1fae5;
    color: #00aa13;
}

.mobile-stat-label {
    font-size: 0.625rem;
    color: #757575;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    font-weight: 500;
    margin-bottom: 0.25rem;
}

.mobile-stat-value {
    font-size: 1.375rem;
    font-weight: 700;
    color: #1a1a1a;
}

/* Mobile Services Section */
.mobile-services-section {
    padding: 1rem;
}

.mobile-section-title {
    font-size: 1.125rem;
    font-weight: 700;
    color: #1a1a1a;
    margin: 0 0 1rem 0;
}

.mobile-services-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
}

.mobile-service-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    text-decoration: none;
    gap: 0.5rem;
}

.mobile-service-icon {
    position: relative;
    width: 56px;
    height: 56px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.375rem;
    transition: transform 0.2s ease;
}

.mobile-service-item:hover .mobile-service-icon {
    transform: scale(1.05);
}

.mobile-service-icon.blue {
    background: #005ceb;
    color: white;
}

.mobile-service-icon.orange {
    background: #f59e0b;
    color: white;
}

.mobile-service-icon.green {
    background: #00aa13;
    color: white;
}

.mobile-service-icon.purple {
    background: #8b5cf6;
    color: white;
}

.mobile-service-icon.pink {
    background: #ec4899;
    color: white;
}

.mobile-service-icon.teal {
    background: #14b8a6;
    color: white;
}

.service-badge {
    position: absolute;
    top: -6px;
    right: -6px;
    background: #ef4444;
    color: white;
    font-size: 0.5rem;
    font-weight: 700;
    padding: 2px 4px;
    border-radius: 4px;
    letter-spacing: 0.3px;
}

.service-badge.green {
    background: #10b981;
}

.mobile-service-item span:last-child {
    font-size: 0.75rem;
    color: #475569;
    font-weight: 500;
}
</style>
@endpush
