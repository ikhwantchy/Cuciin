{{-- Customer Sidebar Component --}}
<aside class="customer-sidebar">
    <div class="customer-sidebar-inner">
        {{-- Logo Section --}}
        <div class="customer-sidebar-logo">
            <img src="{{ asset('images/logo-dosbros.png') }}" alt="Dosbros" style="height: 40px; width: auto; margin-bottom: 1rem;">
        </div>

        {{-- Section Label --}}
        <div class="sidebar-section-label">Menu Utama</div>

        {{-- Navigation Menu --}}
        <nav class="customer-sidebar-menu">
            <a href="{{ route('customer.dashboard') }}" 
               class="customer-sidebar-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
                <span class="customer-sidebar-link-dot"></span>
                <i class="fa-solid fa-house customer-sidebar-icon"></i>
                <span class="customer-sidebar-text">Dashboard</span>
            </a>

            <a href="{{ route('customer.orders.index') }}" 
               class="customer-sidebar-link {{ request()->routeIs('customer.orders.index') || request()->routeIs('customer.orders.show') ? 'active' : '' }}">
                <span class="customer-sidebar-link-dot"></span>
                <i class="fa-solid fa-list-check customer-sidebar-icon"></i>
                <span class="customer-sidebar-text">Pesanan Saya</span>
            </a>

            <a href="{{ route('customer.orders.create') }}" 
               class="customer-sidebar-link {{ request()->routeIs('customer.orders.create') ? 'active' : '' }}">
                <span class="customer-sidebar-link-dot"></span>
                <i class="fa-solid fa-plus-circle customer-sidebar-icon"></i>
                <span class="customer-sidebar-text">Buat Pesanan Baru</span>
            </a>

            <a href="{{ route('customer.profile.edit') }}" 
               class="customer-sidebar-link {{ request()->routeIs('customer.profile.edit') ? 'active' : '' }}">
                <span class="customer-sidebar-link-dot"></span>
                <i class="fa-solid fa-user-gear customer-sidebar-icon"></i>
                <span class="customer-sidebar-text">Profil Saya</span>
            </a>
        </nav>

        {{-- Spacer --}}
        <div class="customer-sidebar-flex-spacer"></div>

        {{-- Logout Button --}}
        <div class="customer-sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="customer-sidebar-link customer-sidebar-logout">
                    <i class="fa-solid fa-right-from-bracket customer-sidebar-icon"></i>
                    <span class="customer-sidebar-text">Keluar</span>
                </button>
            </form>
        </div>
    </div>
</aside>

{{-- Sidebar Overlay for Mobile --}}
<div class="sidebar-overlay" id="sidebarOverlay"></div>
