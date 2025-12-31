@extends('layouts.admin')

@section('page-title', 'Detail Pelanggan')

@section('content')
<div class="page-wrapper">
    {{-- Header Card --}}
    <div class="page-header-card">
        <div class="page-header-left">
            <div class="page-title-with-icon">
                <i class="fa-solid fa-user page-title-icon"></i>
                <div>
                    <h1 class="page-title">Detail Pelanggan</h1>
                    <p class="page-subtitle">{{ $customer->customer_code }}</p>
                </div>
            </div>
        </div>
        <div class="page-header-right">
            <a href="{{ route('admin.customers.edit', $customer) }}" class="btn-secondary-action">
                <i class="fa-solid fa-pen"></i>
                <span>Edit Data</span>
            </a>
            <a href="{{ route('admin.customers.index') }}" class="btn-secondary-action">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    <div class="detail-grid">
        {{-- Customer Profile --}}
        <div class="page-card">
            <h3 class="card-title">Informasi Profil</h3>
            <div class="detail-list">
                <div class="detail-item">
                    <span class="detail-label">Kode Pelanggan</span>
                    <span class="detail-value">{{ $customer->customer_code }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Nama</span>
                    <span class="detail-value">{{ $customer->name }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Email</span>
                    <span class="detail-value">{{ $customer->email ?? '-' }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Nomor HP</span>
                    <span class="detail-value">{{ $customer->phone }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Alamat</span>
                    <span class="detail-value">{{ $customer->address ?? '-' }}</span>
                </div>
                <div class="detail-divider"></div>
                <div class="detail-item">
                    <span class="detail-label">Status</span>
                    <span class="badge-status badge-status--{{ $customer->status == 'active' ? 'completed' : 'cancelled' }}">
                        {{ $customer->status == 'active' ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Terdaftar Sejak</span>
                    <span class="detail-value">{{ $customer->created_at->format('d/m/Y') }}</span>
                </div>
            </div>
        </div>

        {{-- Statistics --}}
        <div class="page-card">
            <h3 class="card-title">Statistik Pelanggan</h3>
            <div class="detail-list">
                <div class="detail-item">
                    <span class="detail-label">Total Pesanan</span>
                    <span class="detail-value font-bold">{{ $totalOrders }} pesanan</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Total Belanja</span>
                    <span class="detail-value font-bold text-success">Rp {{ number_format($totalSpending, 0, ',', '.') }}</span>
                </div>
                <div class="detail-divider"></div>
                @if($lastOrder)
                    <div class="detail-item">
                        <span class="detail-label">Pesanan Terakhir</span>
                        <span class="detail-value">{{ $lastOrder->created_at->format('d/m/Y') }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Nominal Terakhir</span>
                        <span class="detail-value">Rp {{ number_format($lastOrder->final_amount, 0, ',', '.') }}</span>
                    </div>
                @else
                    <div class="detail-item">
                        <span class="detail-label">Pesanan Terakhir</span>
                        <span class="detail-value text-muted">Belum ada pesanan</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Order History --}}
    <div class="page-card">
        <h3 class="card-title">Riwayat Pesanan Terakhir</h3>
        @if($customer->orders->count() > 0)
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode Pesanan</th>
                            <th>Tanggal</th>
                            <th>Layanan</th>
                            <th>Status</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customer->orders as $order)
                            <tr>
                                <td class="font-semibold">{{ $order->order_number }}</td>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($order->items->count() > 0)
                                        {{ $order->items->first()->service->name ?? '-' }}
                                        @if($order->items->count() > 1)
                                            <span class="text-muted">+{{ $order->items->count() - 1 }} lainnya</span>
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <span class="badge-status badge-status--{{ $order->status }}">
                                        @switch($order->status)
                                            @case('pending') Menunggu @break
                                            @case('processing') Dikerjakan @break
                                            @case('completed') Selesai @break
                                            @case('delivered') Diantar @break
                                            @case('cancelled') Dibatalkan @break
                                            @default {{ ucfirst($order->status) }}
                                        @endswitch
                                    </span>
                                </td>
                                <td class="font-semibold">Rp {{ number_format($order->final_amount, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fa-solid fa-inbox"></i>
                </div>
                <h3 class="empty-state-title">Belum Ada Pesanan</h3>
                <p class="empty-state-text">Pelanggan ini belum pernah melakukan pesanan.</p>
            </div>
        @endif
    </div>
</div>

<style>
.text-success {
    color: #10b981;
}
</style>
@endsection
