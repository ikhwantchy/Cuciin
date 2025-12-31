@extends('layouts.customer')

@section('page-title', 'Alamat Saya')

@push('styles')
<style>
    body {
        background: #f8f9fa;
    }

    .container-fluid {
        padding: 0 !important;
        background: #f8f9fa;
    }

    /* Address Container */
    .address-container {
        max-width: 600px;
        margin: 0 auto;
        padding: 0;
        min-height: 100vh;
        background: #f8f9fa;
    }

    /* Header */
    .address-header {
        background: white;
        padding: 1rem;
        margin-bottom: 0.75rem;
    }

    .address-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1a1a1a;
        margin: 0 0 0.25rem 0;
    }

    .address-subtitle {
        font-size: 0.875rem;
        color: #757575;
        margin: 0;
    }

    /* Add Button */
    .add-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        width: calc(100% - 2rem);
        margin: 0 1rem 0.75rem 1rem;
        padding: 0.875rem;
        background: #005ceb;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 0.9375rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
    }

    .add-btn:hover {
        background: #0047b3;
        color: white;
    }

    /* Address List */
    .address-list {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        padding: 0 1rem 1rem 1rem;
    }

    /* Address Card - Compact */
    .address-card {
        background: white;
        border-radius: 12px;
        padding: 1rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        position: relative;
        transition: all 0.2s;
    }

    .address-card.default {
        border: 2px solid #00aa13;
    }

    .address-card:active {
        transform: scale(0.98);
    }

    /* Card Header - Compact */
    .card-header {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
    }

    .address-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .card-info {
        flex: 1;
        min-width: 0;
    }

    .label-row {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.25rem;
    }

    .label-name {
        font-size: 0.9375rem;
        font-weight: 600;
        color: #1a1a1a;
    }

    .default-badge {
        background: #d1fae5;
        color: #00aa13;
        font-size: 0.625rem;
        font-weight: 600;
        padding: 0.125rem 0.375rem;
        border-radius: 8px;
    }

    .recipient-name {
        font-size: 0.875rem;
        color: #1a1a1a;
        font-weight: 500;
        margin-bottom: 0.125rem;
    }

    .phone-number {
        font-size: 0.8125rem;
        color: #757575;
    }

    /* Menu Button */
    .menu-btn {
        position: absolute;
        top: 0.75rem;
        right: 0.75rem;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #f0f0f0;
        border: none;
        color: #757575;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 0.875rem;
    }

    .menu-btn:hover {
        background: #e0e0e0;
    }

    /* Dropdown Menu */
    .menu-dropdown {
        display: none;
        position: absolute;
        top: 3rem;
        right: 0.75rem;
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        min-width: 160px;
        z-index: 10;
        overflow: hidden;
    }

    .menu-dropdown.active {
        display: block;
    }

    .menu-dropdown a,
    .menu-dropdown button {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        width: 100%;
        padding: 0.75rem 1rem;
        text-align: left;
        text-decoration: none;
        color: #1a1a1a;
        border: none;
        background: none;
        cursor: pointer;
        font-size: 0.875rem;
        transition: background 0.2s;
    }

    .menu-dropdown a:hover,
    .menu-dropdown button:hover {
        background: #f8f9fa;
    }

    .menu-dropdown .delete-btn {
        color: #ef4444;
    }

    /* Address Text - Compact */
    .address-text {
        font-size: 0.8125rem;
        color: #757575;
        line-height: 1.4;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    /* Empty State */
    .empty-state {
        background: white;
        border-radius: 12px;
        padding: 3rem 1.5rem;
        text-align: center;
        margin: 0 1rem;
    }

    .empty-icon {
        width: 80px;
        height: 80px;
        background: #f0f0f0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 2rem;
        color: #9ca3af;
    }

    .empty-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1a1a1a;
        margin: 0 0 0.5rem 0;
    }

    .empty-text {
        font-size: 0.875rem;
        color: #757575;
        margin: 0 0 1.5rem 0;
    }

    .btn-primary {
        background: #005ceb;
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-size: 0.9375rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        transition: all 0.2s;
    }

    .btn-primary:hover {
        background: #0047b3;
        color: white;
    }
</style>
@endpush

@section('content')
<div class="address-container">
    <!-- Header -->
    <div class="address-header">
        <h1 class="address-title">Alamat Saya</h1>
        <p class="address-subtitle">Kelola alamat pengiriman Anda</p>
    </div>

    <!-- Add Button -->
    <a href="{{ route('customer.addresses.create') }}" class="add-btn">
        <i class="fas fa-plus"></i> Tambah Alamat Baru
    </a>

    <!-- Address List -->
    <div class="address-list">
        @forelse($addresses as $address)
        <div class="address-card {{ $address->is_default ? 'default' : '' }}">
            <!-- Menu Button -->
            <button onclick="toggleMenu({{ $address->id }})" class="menu-btn">
                <i class="fas fa-ellipsis-v"></i>
            </button>

            <!-- Dropdown Menu -->
            <div class="menu-dropdown" id="menu-{{ $address->id }}">
                <a href="{{ route('customer.addresses.edit', $address) }}">
                    <i class="fas fa-edit"></i> Edit
                </a>
                @if(!$address->is_default)
                <form action="{{ route('customer.addresses.set-default', $address) }}" method="POST" style="margin: 0;">
                    @csrf
                    @method('PUT')
                    <button type="submit">
                        <i class="fas fa-star"></i> Jadikan Utama
                    </button>
                </form>
                @endif
                <form action="{{ route('customer.addresses.destroy', $address) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Yakin ingin menghapus alamat ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete-btn">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </form>
            </div>

            <!-- Card Content -->
            <div class="card-header">
                <div class="address-icon" style="background: {{ $address->color }};">
                    <i class="fas {{ $address->icon }}"></i>
                </div>
                <div class="card-info">
                    <div class="label-row">
                        <span class="label-name">{{ $address->label }}</span>
                        @if($address->is_default)
                        <span class="default-badge">Utama</span>
                        @endif
                    </div>
                    <div class="recipient-name">{{ $address->recipient_name }}</div>
                    <div class="phone-number">{{ $address->phone }}</div>
                </div>
            </div>

            <!-- Address Text -->
            <div class="address-text">
                {{ $address->full_address }}
            </div>
        </div>
        @empty
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-map-marked-alt"></i>
            </div>
            <h3 class="empty-title">Belum ada alamat</h3>
            <p class="empty-text">Tambahkan alamat untuk mempermudah pengiriman</p>
            <a href="{{ route('customer.addresses.create') }}" class="btn-primary">
                <i class="fas fa-plus"></i> Tambah Alamat
            </a>
        </div>
        @endforelse
    </div>
</div>

<script>
function toggleMenu(id) {
    const menu = document.getElementById('menu-' + id);
    const allMenus = document.querySelectorAll('.menu-dropdown');
    
    // Close all other menus
    allMenus.forEach(m => {
        if (m !== menu) m.classList.remove('active');
    });
    
    // Toggle this menu
    menu.classList.toggle('active');
}

// Close menu when clicking outside
document.addEventListener('click', function(e) {
    if (!e.target.closest('.menu-btn') && !e.target.closest('.menu-dropdown')) {
        document.querySelectorAll('.menu-dropdown').forEach(m => {
            m.classList.remove('active');
        });
    }
});
</script>
@endsection
