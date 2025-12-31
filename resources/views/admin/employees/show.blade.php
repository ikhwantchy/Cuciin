@extends('layouts.admin')

@section('page-title', 'Detail Karyawan')

@section('content')
<div class="page-wrapper">
    {{-- Header Card --}}
    <div class="page-header-card">
        <div class="page-header-left">
            <div class="page-title-with-icon">
                <i class="fa-solid fa-user-tie page-title-icon"></i>
                <div>
                    <h1 class="page-title">Detail Karyawan</h1>
                    <p class="page-subtitle">{{ $employee->employee_code }}</p>
                </div>
            </div>
        </div>
        <div class="page-header-right">
            <a href="{{ route('admin.employees.edit', $employee) }}" class="btn-secondary-action">
                <i class="fa-solid fa-pen"></i>
                <span>Edit Data</span>
            </a>
            <a href="{{ route('admin.employees.index') }}" class="btn-secondary-action">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    <div class="detail-grid">
        {{-- Employee Profile --}}
        <div class="page-card">
            <h3 class="card-title">Informasi Profil</h3>
            <div class="detail-list">
                <div class="detail-item">
                    <span class="detail-label">Kode Karyawan</span>
                    <span class="detail-value">{{ $employee->employee_code }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Nama</span>
                    <span class="detail-value">{{ $employee->name }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Email</span>
                    <span class="detail-value">{{ $employee->email }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Nomor HP</span>
                    <span class="detail-value">{{ $employee->phone }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Alamat</span>
                    <span class="detail-value">{{ $employee->address ?? '-' }}</span>
                </div>
                <div class="detail-divider"></div>
                <div class="detail-item">
                    <span class="detail-label">Jabatan</span>
                    <span class="badge-type">{{ $employee->position }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Status</span>
                    <span class="badge-status badge-status--{{ $employee->status == 'active' ? 'completed' : 'cancelled' }}">
                        {{ $employee->status == 'active' ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Bergabung Sejak</span>
                    <span class="detail-value">{{ $employee->hire_date ? \Carbon\Carbon::parse($employee->hire_date)->format('d/m/Y') : $employee->created_at->format('d/m/Y') }}</span>
                </div>
            </div>
        </div>

        {{-- Statistics --}}
        <div class="page-card">
            <h3 class="card-title">Statistik Karyawan</h3>
            <div class="detail-list">
                <div class="detail-item">
                    <span class="detail-label">Total Pesanan Ditangani</span>
                    <span class="detail-value font-bold">{{ $totalOrders }} pesanan</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Total Nilai Transaksi</span>
                    <span class="detail-value font-bold text-success">Rp {{ number_format($totalTransactions, 0, ',', '.') }}</span>
                </div>
                <div class="detail-divider"></div>
                @if($employee->salary > 0)
                    <div class="detail-item">
                        <span class="detail-label">Gaji</span>
                        <span class="detail-value">Rp {{ number_format($employee->salary, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="detail-item">
                    <span class="detail-label">Lama Bekerja</span>
                    <span class="detail-value">
                        {{ \Carbon\Carbon::parse($employee->hire_date ?? $employee->created_at)->diffForHumans(['parts' => 2]) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Order History --}}
    <div class="page-card">
        <h3 class="card-title">Riwayat Pesanan yang Ditangani</h3>
        @if($employee->orders->count() > 0)
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode Pesanan</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Status</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employee->orders as $order)
                            <tr>
                                <td class="font-semibold">{{ $order->order_number }}</td>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $order->customer->name ?? '-' }}</td>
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
                <p class="empty-state-text">Karyawan ini belum menangani pesanan apapun.</p>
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
