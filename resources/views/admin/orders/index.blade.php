@extends('layouts.admin')

@section('page-title', 'Daftar Pesanan')

@section('content')
<div class="page-wrapper">
    {{-- Header Card --}}
    <div class="page-header-card">
        <div class="page-header-left">
            <div class="page-title-with-icon">
                <i class="fa-solid fa-shopping-cart page-title-icon"></i>
                <div>
                    <h1 class="page-title">Daftar Pesanan</h1>
                    <p class="page-subtitle">Kelola semua pesanan laundry</p>
                </div>
            </div>
        </div>
        <div class="page-header-right">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="header-search-form">
                <div class="search-input-wrapper">
                    <i class="fa-solid fa-search"></i>
                    <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari pesanan..." class="search-input">
                </div>
            </form>
            <a href="{{ route('admin.orders.create') }}" class="btn-primary-action">
                <i class="fa-solid fa-plus"></i>
                <span>Pesanan Baru</span>
            </a>
        </div>
    </div>


    {{-- Tab Navigation --}}
    <div class="page-card mb-3">
        <ul class="nav nav-tabs border-0" role="tablist" style="padding: 1rem 1rem 0;">
            <li class="nav-item" role="presentation">
                <a class="nav-link {{ !request('tab') || request('tab') == 'semua' ? 'active' : '' }}" 
                   href="{{ route('admin.orders.index', ['tab' => 'semua', 'q' => request('q')]) }}">
                    <i class="fa-solid fa-list me-2"></i>Semua
                    <span class="badge bg-primary ms-2">{{ $counts['semua'] ?? 0 }}</span>
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link {{ request('tab') == 'penjemputan' ? 'active' : '' }}" 
                   href="{{ route('admin.orders.index', ['tab' => 'penjemputan', 'q' => request('q')]) }}">
                    <i class="fa-solid fa-truck-pickup me-2"></i>Minta Penjemputan
                    <span class="badge bg-info ms-2">{{ $counts['penjemputan'] ?? 0 }}</span>
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link {{ request('tab') == 'diproses' ? 'active' : '' }}" 
                   href="{{ route('admin.orders.index', ['tab' => 'diproses', 'q' => request('q')]) }}">
                    <i class="fa-solid fa-spinner me-2"></i>Diproses
                    <span class="badge bg-warning ms-2">{{ $counts['diproses'] ?? 0 }}</span>
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link {{ request('tab') == 'selesai' ? 'active' : '' }}" 
                   href="{{ route('admin.orders.index', ['tab' => 'selesai', 'q' => request('q')]) }}">
                    <i class="fa-solid fa-check-circle me-2"></i>Selesai
                    <span class="badge bg-success ms-2">{{ $counts['selesai'] ?? 0 }}</span>
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link {{ request('tab') == 'batal' ? 'active' : '' }}" 
                   href="{{ route('admin.orders.index', ['tab' => 'batal', 'q' => request('q')]) }}">
                    <i class="fa-solid fa-times-circle me-2"></i>Batal
                    <span class="badge bg-danger ms-2">{{ $counts['batal'] ?? 0 }}</span>
                </a>
            </li>
        </ul>
    </div>

    {{-- Table Card --}}
    <div class="page-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="min-width: 1100px;">
                <thead class="bg-primary table-header-rounded">
                    <tr>
                        <th class="text-white fw-bold small text-uppercase py-3 text-center" style="width: 120px;">Kode</th>
                        <th class="text-white fw-bold small text-uppercase py-3 ps-4" style="width: 160px;">Pelanggan</th>
                        <th class="text-white fw-bold small text-uppercase py-3 text-center" style="width: 150px;">Jadwal</th>
                        <th class="text-white fw-bold small text-uppercase py-3 text-center" style="width: 120px;">Kasir</th>
                        <th class="text-white fw-bold small text-uppercase py-3 text-center" style="width: 130px;">Status</th>
                        <th class="text-white fw-bold small text-uppercase py-3 text-center" style="width: 110px;">Bayar</th>
                        <th class="text-white fw-bold small text-uppercase py-3 text-center" style="width: 110px;">Total</th>
                        <th class="text-white fw-bold small text-uppercase py-3 text-center" style="width: 120px;">Tanggal</th>
                        <th class="text-white fw-bold small text-uppercase py-3 text-center" style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr class="border-bottom order-row">
                        <td class="text-center">
                            <span class="badge bg-primary text-white px-3 py-2 fw-bold" style="font-size: 0.75rem;">
                                {{ $order->order_number }}
                            </span>
                        </td>
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ $order->customer->name ?? 'N/A' }}</div>
                        </td>
                        <td class="text-center">
                            @if($order->pickup_date && $order->pickup_time)
                                <div class="pickup-schedule">
                                    <div class="pickup-date">
                                        <i class="fa-solid fa-calendar-day text-primary"></i>
                                        {{ \Carbon\Carbon::parse($order->pickup_date)->format('d M Y') }}
                                    </div>
                                    <div class="pickup-time">
                                        <i class="fa-solid fa-clock text-success"></i>
                                        @php
                                            $timeMap = [
                                                '08:00' => '08:00-10:00',
                                                '10:00' => '10:00-12:00',
                                                '13:00' => '13:00-15:00',
                                                '15:00' => '15:00-17:00',
                                                '17:00' => '17:00-19:00',
                                            ];
                                            $timeRange = $timeMap[$order->pickup_time] ?? $order->pickup_time;
                                        @endphp
                                        {{ $timeRange }}
                                    </div>
                                    @if($order->pickup_notes)
                                        <div class="pickup-notes-icon" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $order->pickup_notes }}">
                                            <i class="fa-solid fa-sticky-note text-warning"></i>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="text-muted small">{{ $order->employee->name ?? 'N/A' }}</span>
                        </td>
                        <td class="text-center">
                            @php
                                $statusClass = match($order->status) {
                                    'menunggu_penjemputan', 'sedang_dijemput', 'sedang_ditimbang' => 'warning',
                                    'menunggu_pembayaran' => 'info',
                                    'dalam_proses', 'siap_diantar', 'dalam_pengantaran' => 'primary',
                                    'selesai' => 'success',
                                    'batal' => 'danger',
                                    default => 'secondary'
                                };
                            @endphp
                            <span class="badge bg-{{ $statusClass }}-subtle text-{{ $statusClass }} border border-{{ $statusClass }}-subtle px-3 py-2 fw-medium">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </td>
                        <td class="text-center">
                            @php
                                $paymentClass = match($order->payment_status) {
                                    'lunas' => 'success',
                                    'dibatalkan' => 'danger',
                                    default => 'warning'
                                };
                            @endphp
                            <span class="badge bg-{{ $paymentClass }}-subtle text-{{ $paymentClass }} border border-{{ $paymentClass }}-subtle px-3 py-2 fw-medium">
                                {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="fw-bold text-blue">Rp {{ number_format($order->final_amount, 0, ',', '.') }}</span>
                        </td>
                        <td class="text-center">
                            <span class="text-muted small">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.orders.show', $order) }}" 
                                   class="btn btn-sm btn-outline-primary" 
                                   title="Lihat Detail"
                                   data-bs-toggle="tooltip">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.orders.edit', $order) }}" 
                                   class="btn btn-sm btn-outline-primary" 
                                   title="Edit Status"
                                   data-bs-toggle="tooltip">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="text-muted">
                                <i class="fa-solid fa-inbox fa-3x mb-3 opacity-25"></i>
                                <p class="mb-0">Tidak ada data pesanan</p>
                                @if($search ?? false)
                                    <small>Coba kata kunci pencarian lain</small>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($orders->hasPages())
        <div class="p-4 border-top bg-light">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted small">
                    Menampilkan {{ $orders->firstItem() }} - {{ $orders->lastItem() }} dari {{ $orders->total() }} pesanan
                </div>
                <div>
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endpush

@push('styles')
<style>
/* Table Responsive */
.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.table-responsive::-webkit-scrollbar {
    height: 8px;
}

.table-responsive::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 4px;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}

.table-responsive::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

/* Table header styling */
.table thead {
    position: relative;
    z-index: 1;
}

.table thead.bg-primary th {
    background-color: #2563eb !important;
    color: white !important;
    border: none !important;
}

/* Rounded top corners for table header */
.table-header-rounded th:first-child {
    border-top-left-radius: 1rem;
}

.table-header-rounded th:last-child {
    border-top-right-radius: 1rem;
}

.order-row {
    transition: all 0.2s ease;
}

.order-row:hover {
    background-color: #f8f9fa;
    transform: translateY(-1px);
}

.btn-group .btn {
    border-radius: 0.375rem !important;
    margin: 0 2px;
}

.table > :not(caption) > * > * {
    padding: 1rem 0.75rem;
}

/* Tab Navigation Styling */
.nav-tabs {
    padding: 1rem 1rem 0;
}

.nav-tabs .nav-link {
    border: none;
    border-bottom: 3px solid transparent;
    color: #6b7280;
    font-weight: 600;
    padding: 0.75rem 1.5rem;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
}

.nav-tabs .nav-link:hover {
    color: #2563eb;
    background-color: #eff6ff;
    border-radius: 0.5rem 0.5rem 0 0;
}

.nav-tabs .nav-link.active {
    color: #2563eb;
    background-color: transparent;
    border-bottom-color: #2563eb;
}

.nav-tabs .nav-link .badge {
    font-size: 0.7rem;
    padding: 0.25rem 0.5rem;
}

.nav-tabs .nav-link i {
    display: inline-flex;
    align-items: center;
    font-size: 1rem;
}

/* Custom badge colors */
.bg-primary-subtle {
    background-color: #e7f1ff !important;
}

.bg-success-subtle {
    background-color: #d1f4e0 !important;
}

.bg-warning-subtle {
    background-color: #fff3cd !important;
}

.bg-danger-subtle {
    background-color: #f8d7da !important;
}

.bg-info-subtle {
    background-color: #d1ecf1 !important;
}

.bg-secondary-subtle {
    background-color: #e9ecef !important;
}

.border-primary-subtle {
    border-color: #b6d4fe !important;
}

.border-success-subtle {
    border-color: #a3e4c1 !important;
}

.border-warning-subtle {
    border-color: #ffe69c !important;
}

.border-danger-subtle {
    border-color: #f1aeb5 !important;
}

.border-info-subtle {
    border-color: #9ec5d4 !important;
}

/* Soft blue colors for statistics */
.bg-blue-soft {
    background-color: #eff6ff !important;
}

.text-blue {
    color: #3b82f6 !important;
}

/* Pagination styling */
.pagination {
    margin: 0;
}

.page-link {
    color: #2563eb;
    border: none;
    margin: 0 2px;
    border-radius: 0.375rem;
    font-size: 0.875rem;
    padding: 0.5rem 0.75rem;
}

.page-link:hover {
    background-color: #e7f1ff;
    color: #1d4ed8;
}

.page-item.active .page-link {
    background-color: #2563eb;
    border-color: #2563eb;
}

/* Fix for oversized pagination icons */
.page-link svg,
.page-link i {
    font-size: 1rem !important;
    width: 1rem !important;
    height: 1rem !important;
    max-width: 1rem !important;
    max-height: 1rem !important;
}

/* Additional fix for pagination arrows */
.pagination .page-link {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    min-width: 2.5rem !important;
    height: 2.5rem !important;
}

.pagination svg {
    width: 1rem !important;
    height: 1rem !important;
}

/* Pickup Schedule Styling */
.pickup-schedule {
    display: flex;
    flex-direction: column;
    gap: 0.125rem;
    font-size: 0.75rem;
}

.pickup-date,
.pickup-time {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.25rem;
    white-space: nowrap;
}

.pickup-date {
    font-weight: 600;
    color: #1f2937;
}

.pickup-date i {
    font-size: 0.7rem;
}

.pickup-time {
    color: #059669;
    font-weight: 500;
}

.pickup-time i {
    font-size: 0.7rem;
}

.pickup-notes-icon {
    margin-top: 0.125rem;
    cursor: help;
    text-align: center;
}

.pickup-notes-icon i {
    font-size: 0.75rem;
}
</style>
@endpush
@endsection
