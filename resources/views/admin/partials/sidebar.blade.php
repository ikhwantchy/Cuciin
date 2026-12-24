{{-- Admin Sidebar Component - White Rounded Design --}}
<aside class="admin-sidebar">
    <div class="admin-sidebar-inner">
        {{-- Logo Section --}}
        <div class="sidebar-logo">
            <img src="{{ asset('images/logo-dosbros.png') }}" alt="" width="58" height="40">
            <div class="sidebar-logo-text">
                <div class="brand-name">Dosbros</div>
                <div class="brand-subtitle">Admin Panel</div>
            </div>
        </div>

        {{-- Search Bar --}}
        <div class="sidebar-search">
            <div class="sidebar-search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Cari menu..." />
            </div>
        </div>

        {{-- Section Label --}}
        <div class="sidebar-section-label">Navigation</div>

        {{-- Navigation Menu --}}
        <nav class="sidebar-menu">
            <a href="{{ route('admin.dashboard') }}" 
               class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="sidebar-link-dot"></span>
                <i class="fa-solid fa-house sidebar-icon"></i>
                <span class="sidebar-text">Ringkasan Usaha</span>
            </a>

            <a href="{{ route('admin.orders.index') }}" 
               class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <span class="sidebar-link-dot"></span>
                <i class="fa-solid fa-list-check sidebar-icon"></i>
                <span class="sidebar-text">Pesanan</span>
            </a>

            <a href="{{ route('admin.customers.index') }}" 
               class="sidebar-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                <span class="sidebar-link-dot"></span>
                <i class="fa-solid fa-users sidebar-icon"></i>
                <span class="sidebar-text">Pelanggan</span>
            </a>

            <a href="{{ route('admin.employees.index') }}" 
               class="sidebar-link {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">
                <span class="sidebar-link-dot"></span>
                <i class="fa-solid fa-user-tie sidebar-icon"></i>
                <span class="sidebar-text">Karyawan</span>
            </a>

            <a href="{{ route('admin.services.index') }}" 
               class="sidebar-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                <span class="sidebar-link-dot"></span>
                <i class="fa-solid fa-shoe-prints sidebar-icon"></i>
                <span class="sidebar-text">Layanan</span>
            </a>

            <a href="{{ route('admin.payments.index') }}" 
               class="sidebar-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                <span class="sidebar-link-dot"></span>
                <i class="fa-solid fa-credit-card sidebar-icon"></i>
                <span class="sidebar-text">Pembayaran</span>
            </a>


            <a href="{{ route('admin.reports.index') }}" 
               class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <span class="sidebar-link-dot"></span>
                <i class="fa-solid fa-chart-line sidebar-icon"></i>
                <span class="sidebar-text">Laporan</span>
            </a>


            <a href="{{ route('admin.communication.index') }}" 
               class="sidebar-link {{ request()->routeIs('admin.communication.*') || request()->routeIs('admin.notifications.*') || request()->routeIs('admin.live-chat*') ? 'active' : '' }}">
                <span class="sidebar-link-dot"></span>
                <i class="fa-solid fa-comments sidebar-icon"></i>
                <span class="sidebar-text">Communication Center</span>
            </a>

            <a href="{{ route('admin.homepage.edit') }}" 
               class="sidebar-link {{ request()->routeIs('admin.homepage.*') ? 'active' : '' }}">
                <span class="sidebar-link-dot"></span>
                <i class="fa-solid fa-store sidebar-icon"></i>
                <span class="sidebar-text">Isi Beranda</span>
            </a>

            <a href="{{ route('admin.content.index') }}" 
               class="sidebar-link {{ request()->routeIs('admin.content.*') || request()->routeIs('admin.promo-banners.*') || request()->routeIs('admin.banners.*') || request()->routeIs('admin.auth-sliders.*') ? 'active' : '' }}">
                <span class="sidebar-link-dot"></span>
                <i class="fa-solid fa-image sidebar-icon"></i>
                <span class="sidebar-text">Content Management</span>
            </a>

            <a href="{{ route('admin.inventory.index') }}" 
               class="sidebar-link {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}">
                <span class="sidebar-link-dot"></span>
                <i class="fa-solid fa-boxes-stacked sidebar-icon"></i>
                <span class="sidebar-text">Stok & Bahan</span>
            </a>

        </nav>

        {{-- Spacer --}}
        <div class="sidebar-flex-spacer"></div>

        {{-- Logout Button --}}
        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-link sidebar-logout">
                    <i class="fa-solid fa-right-from-bracket sidebar-icon"></i>
                    <span class="sidebar-text">Keluar</span>
                </button>
            </form>
        </div>
    </div>
</aside>

{{-- Sidebar Overlay for Mobile --}}
<div class="sidebar-overlay" id="sidebarOverlay"></div>
