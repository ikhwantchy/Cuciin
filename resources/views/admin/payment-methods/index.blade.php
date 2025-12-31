@extends('layouts.admin')

@section('page-title', 'Metode Pembayaran')

@section('content')
<div class="page-wrapper">
    {{-- Header Card --}}
    <div class="page-header-card">
        <div class="page-header-left">
            <div class="page-title-with-icon">
                <i class="fa-solid fa-wallet page-title-icon"></i>
                <div>
                    <h1 class="page-title">Metode Pembayaran</h1>
                    <p class="page-subtitle">Kelola metode pembayaran yang tersedia untuk pelanggan</p>
                </div>
            </div>
        </div>
        <div class="page-header-right">
            <form method="GET" action="{{ route('admin.payment-methods.index') }}" class="header-search-form">
                <select name="type" class="filter-select" onchange="this.form.submit()">
                    <option value="">Semua Tipe</option>
                    <option value="transfer" {{ request('type') == 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                    <option value="qris" {{ request('type') == 'qris' ? 'selected' : '' }}>QRIS</option>
                    <option value="va" {{ request('type') == 'va' ? 'selected' : '' }}>Virtual Account</option>
                    <option value="ewallet" {{ request('type') == 'ewallet' ? 'selected' : '' }}>E-Wallet</option>
                    <option value="cash" {{ request('type') == 'cash' ? 'selected' : '' }}>Cash/Tunai</option>
                </select>
                <select name="status" class="filter-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </form>
            <a href="{{ route('admin.payment-methods.create') }}" class="btn-primary-action">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Metode Baru</span>
            </a>
        </div>
    </div>

    {{-- Success/Error Messages --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fa-solid fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- Main Content Card --}}
    <div class="page-card">
        @if($paymentMethods->count() > 0)
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Urutan</th>
                            <th>Logo</th>
                            <th>Nama Metode</th>
                            <th>Tipe</th>
                            <th>Provider</th>
                            <th>Nomor Akun</th>
                            <th>Atas Nama</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($paymentMethods as $method)
                            <tr>
                                <td class="text-center">
                                    <span class="badge-type">{{ $method->sort_order }}</span>
                                </td>
                                <td>
                                    @if($method->logo_path)
                                        <img src="{{ $method->logo_url }}" alt="{{ $method->name }}" style="width: 40px; height: 40px; object-fit: contain; border-radius: 4px;">
                                    @else
                                        <div style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; background: #F3F4F6; border-radius: 4px;">
                                            <i class="{{ $method->logo_url }} fa-lg" style="color: #6B7280;"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="font-semibold">{{ $method->name }}</td>
                                <td>
                                    <span class="badge-type">
                                        @if($method->type == 'transfer')
                                            <i class="fa-solid fa-building-columns"></i> Transfer Bank
                                        @elseif($method->type == 'qris')
                                            <i class="fa-solid fa-qrcode"></i> QRIS
                                        @elseif($method->type == 'va')
                                            <i class="fa-solid fa-credit-card"></i> Virtual Account
                                        @elseif($method->type == 'ewallet')
                                            <i class="fa-solid fa-wallet"></i> E-Wallet
                                        @else
                                            <i class="fa-solid fa-money-bill"></i> Cash/Tunai
                                        @endif
                                    </span>
                                </td>
                                <td>{{ $method->provider ?? '-' }}</td>
                                <td>{{ $method->account_number ?? '-' }}</td>
                                <td>{{ $method->account_name ?? '-' }}</td>
                                <td>
                                    <span class="badge-status badge-status--{{ $method->is_active ? 'completed' : 'cancelled' }}">
                                        {{ $method->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.payment-methods.edit', $method) }}" 
                                           class="btn-action btn-action--edit" 
                                           title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <form action="{{ route('admin.payment-methods.toggle-status', $method) }}" 
                                              method="POST" 
                                              style="display: inline;">
                                            @csrf
                                            <button type="submit" 
                                                    class="btn-action btn-action--{{ $method->is_active ? 'delete' : 'view' }}" 
                                                    title="{{ $method->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                <i class="fa-solid fa-{{ $method->is_active ? 'ban' : 'check' }}"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.payment-methods.destroy', $method) }}" 
                                              method="POST" 
                                              style="display: inline;"
                                              onsubmit="return confirm('Yakin ingin menghapus metode pembayaran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn-action btn-action--delete" 
                                                    title="Hapus">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($paymentMethods->hasPages())
                <div class="pagination-wrapper">
                    {{ $paymentMethods->links() }}
                </div>
            @endif
        @else
            {{-- Empty State --}}
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fa-solid fa-wallet"></i>
                </div>
                <h3 class="empty-state-title">Belum Ada Metode Pembayaran</h3>
                <p class="empty-state-text">
                    @if(request('type') || request('status'))
                        Tidak ada metode pembayaran yang sesuai dengan filter Anda.
                    @else
                        Mulai tambahkan metode pembayaran untuk pelanggan Anda.
                    @endif
                </p>
                @if(!request('type') && !request('status'))
                    <a href="{{ route('admin.payment-methods.create') }}" class="btn-primary-action">
                        <i class="fa-solid fa-plus"></i>
                        <span>Tambah Metode Pertama</span>
                    </a>
                @else
                    <a href="{{ route('admin.payment-methods.index') }}" class="btn-secondary-action">
                        <i class="fa-solid fa-arrow-rotate-left"></i>
                        <span>Reset Filter</span>
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
