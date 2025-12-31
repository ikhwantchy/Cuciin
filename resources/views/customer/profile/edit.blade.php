@extends('layouts.customer')

@section('page-title', 'Profil')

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

    /* Profile Container */
    .profile-container {
        max-width: 600px;
        margin: 0 auto;
        padding: 0;
        min-height: 100vh;
        background: #f8f9fa;
    }

    /* Header */
    .profile-header {
        background: white;
        padding: 1rem;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .back-button {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #f0f0f0;
        color: #1a1a1a;
        text-decoration: none;
        font-size: 1rem;
    }

    .profile-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1a1a1a;
        margin: 0;
    }

    /* Profile Card */
    .profile-card {
        background: white;
        border-radius: 12px;
        padding: 1.25rem;
        margin: 0 1rem 0.75rem 1rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .profile-photo-wrapper {
        position: relative;
        flex-shrink: 0;
    }

    .profile-photo {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e0e0e0;
    }

    .profile-photo-placeholder {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: #e3f2fd;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        color: #005ceb;
        border: 2px solid #e0e0e0;
    }

    .profile-info {
        flex: 1;
        min-width: 0;
    }

    .profile-name {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1a1a1a;
        margin: 0 0 0.25rem 0;
    }

    .profile-email {
        font-size: 0.8125rem;
        color: #757575;
        margin: 0 0 0.125rem 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .profile-phone {
        font-size: 0.8125rem;
        color: #757575;
        margin: 0;
    }

    .edit-profile-btn {
        flex-shrink: 0;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #1a1a1a;
        text-decoration: none;
        transition: all 0.2s;
    }

    .edit-profile-btn:hover {
        background: #e0e0e0;
    }

    /* Menu Sections */
    .menu-section {
        margin-bottom: 1.5rem;
    }

    .section-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #757575;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 0 1rem;
        margin-bottom: 0.5rem;
    }

    .menu-list {
        background: white;
        border-radius: 12px;
        margin: 0 1rem;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .menu-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        text-decoration: none;
        color: #1a1a1a;
        border-bottom: 1px solid #f0f0f0;
        transition: background 0.2s;
    }

    .menu-item:last-child {
        border-bottom: none;
    }

    .menu-item:active {
        background: #f8f9fa;
    }

    .menu-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.125rem;
        color: #1a1a1a;
        flex-shrink: 0;
    }

    .menu-icon.blue {
        background: #e3f2fd;
        color: #005ceb;
    }

    .menu-icon.green {
        background: #d1fae5;
        color: #00aa13;
    }

    .menu-icon.orange {
        background: #fff7ed;
        color: #f59e0b;
    }

    .menu-icon.purple {
        background: #f3e8ff;
        color: #8b5cf6;
    }

    .menu-content {
        flex: 1;
        min-width: 0;
    }

    .menu-title {
        font-size: 0.9375rem;
        font-weight: 500;
        color: #1a1a1a;
        margin: 0 0 0.125rem 0;
    }

    .menu-subtitle {
        font-size: 0.75rem;
        color: #757575;
        margin: 0;
    }

    .menu-badge {
        padding: 0.25rem 0.5rem;
        border-radius: 12px;
        font-size: 0.625rem;
        font-weight: 600;
        background: #00aa13;
        color: white;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .menu-badge.promo {
        background: #ef4444;
    }

    .menu-arrow {
        color: #9ca3af;
        font-size: 1rem;
        flex-shrink: 0;
    }

    /* Alert Messages */
    .alert {
        padding: 0.75rem 1rem;
        border-radius: 8px;
        margin: 0 1rem 0.75rem 1rem;
        font-size: 0.875rem;
    }

    .alert-success {
        background: #d1fae5;
        color: #00aa13;
        border: 1px solid #00aa13;
    }

    /* Logout Button */
    .logout-section {
        padding: 1rem;
    }

    .btn-logout {
        width: 100%;
        padding: 0.875rem;
        background: white;
        color: #ef4444;
        border: 1.5px solid #ef4444;
        border-radius: 8px;
        font-size: 0.9375rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        text-align: center;
        text-decoration: none;
        display: block;
    }

    .btn-logout:hover {
        background: #fef2f2;
        color: #ef4444;
    }
</style>
@endpush

@section('content')
<div class="profile-container">
    <!-- Header -->
    <div class="profile-header">
        <a href="{{ route('customer.dashboard') }}" class="back-button">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="profile-title">Profilku</h1>
    </div>

    <!-- Success Message -->
    @if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    <!-- Profile Card -->
    <div class="profile-card">
        <div class="profile-photo-wrapper">
            @if($user->profile_photo)
                <img src="{{ asset('storage/' . $user->profile_photo) }}?t={{ time() }}" alt="Profile Photo" class="profile-photo">
            @else
                <div class="profile-photo-placeholder">
                    <i class="fas fa-user"></i>
                </div>
            @endif
        </div>
        
        <div class="profile-info">
            <h2 class="profile-name">{{ $user->name }}</h2>
            <p class="profile-email">{{ $user->email }}</p>
            <p class="profile-phone">{{ $customer->phone ?? '-' }}</p>
        </div>

        <a href="{{ route('customer.profile.edit') }}?tab=edit" class="edit-profile-btn">
            <i class="fas fa-pen"></i>
        </a>
    </div>

    <!-- Preferensi Section -->
    <div class="menu-section">
        <div class="section-label">Preferensi</div>
        <div class="menu-list">
            <a href="{{ route('customer.profile.edit') }}?tab=security" class="menu-item">
                <div class="menu-icon blue">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="menu-content">
                    <div class="menu-title">Keamanan Akun</div>
                    <div class="menu-subtitle">Ubah password & keamanan</div>
                </div>
                <i class="fas fa-chevron-right menu-arrow"></i>
            </a>

            <a href="{{ route('customer.addresses.index') }}" class="menu-item">
                <div class="menu-icon green">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div class="menu-content">
                    <div class="menu-title">Alamat Tersimpan</div>
                    <div class="menu-subtitle">Kelola alamat pengiriman</div>
                </div>
                <i class="fas fa-chevron-right menu-arrow"></i>
            </a>

            <a href="{{ route('customer.orders.index') }}" class="menu-item">
                <div class="menu-icon orange">
                    <i class="fas fa-history"></i>
                </div>
                <div class="menu-content">
                    <div class="menu-title">Riwayat Pesanan</div>
                    <div class="menu-subtitle">Lihat semua pesanan Anda</div>
                </div>
                <i class="fas fa-chevron-right menu-arrow"></i>
            </a>
        </div>
    </div>

    <!-- Pengaturan Section -->
    <div class="menu-section">
        <div class="section-label">Pengaturan</div>
        <div class="menu-list">
            <a href="{{ route('customer.notifications') }}" class="menu-item">
                <div class="menu-icon purple">
                    <i class="fas fa-bell"></i>
                </div>
                <div class="menu-content">
                    <div class="menu-title">Notifikasi</div>
                    <div class="menu-subtitle">Kelola notifikasi Anda</div>
                </div>
                <i class="fas fa-chevron-right menu-arrow"></i>
            </a>

            <a href="#" class="menu-item">
                <div class="menu-icon">
                    <i class="fas fa-info-circle"></i>
                </div>
                <div class="menu-content">
                    <div class="menu-title">Tentang Aplikasi</div>
                    <div class="menu-subtitle">Versi 1.0.0</div>
                </div>
                <i class="fas fa-chevron-right menu-arrow"></i>
            </a>
        </div>
    </div>

    <!-- Logout Button -->
    <div class="logout-section">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Keluar
            </button>
        </form>
    </div>
</div>
@endsection
