@extends('layouts.admin')

@section('page-title', 'Kelola Pelanggan')

@section('content')
<div class="page-wrapper">
    {{-- Header Card --}}
    <div class="page-header-card">
        <div class="page-header-left">
            <div class="page-title-with-icon">
                <i class="fa-solid fa-users page-title-icon"></i>
                <div>
                    <h1 class="page-title">Kelola Pelanggan</h1>
                    <p class="page-subtitle">Manajemen data pelanggan laundry</p>
                </div>
            </div>
        </div>
        <div class="page-header-right">
            <form method="GET" action="{{ route('admin.customers.index') }}" class="header-search-form">
                <div class="search-input-wrapper">
                    <i class="fa-solid fa-search"></i>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari pelanggan..." class="search-input">
                </div>
            </form>
            <a href="{{ route('admin.customers.create') }}" class="btn-primary-action">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Pelanggan</span>
            </a>
        </div>
    </div>

    {{-- Tab Navigation --}}
    <div class="page-card mb-3">
        <ul class="nav nav-tabs border-0" role="tablist" style="padding: 1rem 1rem 0;">
            <li class="nav-item" role="presentation">
                <a class="nav-link {{ !request('status') || request('status') == 'all' ? 'active' : '' }}" 
                   href="{{ route('admin.customers.index', ['status' => 'all', 'search' => request('search')]) }}">
                    <i class="fa-solid fa-users me-2"></i>Semua
                    <span class="badge bg-primary ms-2">{{ $counts['all'] ?? 0 }}</span>
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link {{ request('status') == 'active' ? 'active' : '' }}" 
                   href="{{ route('admin.customers.index', ['status' => 'active', 'search' => request('search')]) }}">
                    <i class="fa-solid fa-user-check me-2"></i>Aktif
                    <span class="badge bg-success ms-2">{{ $counts['active'] ?? 0 }}</span>
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link {{ request('status') == 'inactive' ? 'active' : '' }}" 
                   href="{{ route('admin.customers.index', ['status' => 'inactive', 'search' => request('search')]) }}">
                    <i class="fa-solid fa-user-xmark me-2"></i>Tidak Aktif
                    <span class="badge bg-secondary ms-2">{{ $counts['inactive'] ?? 0 }}</span>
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
                        <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 120px;">Kode</th>
                        <th class="text-white fw-bold small text-uppercase py-3 ps-4 text-nowrap" style="width: 200px;">Nama</th>
                        <th class="text-white fw-bold small text-uppercase py-3 ps-4 text-nowrap">Email</th>
                        <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 140px;">No. HP</th>
                        <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 130px;">Total Order</th>
                        <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 150px;">Total Belanja</th>
                        <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 120px;">Status</th>
                        <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                    <tbody>
                        @forelse($customers as $customer)
                        <tr class="border-bottom customer-row">
                            <td class="text-center">
                                <span class="badge bg-primary text-white px-3 py-2 fw-bold" style="font-size: 0.75rem;">
                                    {{ $customer->customer_code }}
                                </span>
                            </td>
                            <td class="ps-4">
                                <div>
                                    <div class="fw-bold text-dark mb-1">{{ $customer->name }}</div>
                                    <small class="text-muted">Member sejak {{ $customer->created_at->format('M Y') }}</small>
                                </div>
                            </td>
                            <td class="ps-4">
                                <span class="text-muted small">{{ $customer->email }}</span>
                            </td>
                            <td class="text-center">
                                <span class="text-dark fw-medium">{{ $customer->phone }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-blue-soft text-blue px-3 py-2 fw-bold">
                                    {{ $customer->orders_count ?? 0 }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="fw-bold text-blue">Rp {{ number_format($customer->total_spending ?? 0) }}</span>
                            </td>
                            <td class="text-center">
                                @if($customer->status == 'active')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 fw-medium">
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-2 fw-medium">
                                        Non-Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.customers.show', $customer) }}" 
                                       class="btn btn-sm btn-outline-primary" 
                                       title="Lihat Detail"
                                       data-bs-toggle="tooltip">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.customers.edit', $customer) }}" 
                                       class="btn btn-sm btn-outline-primary" 
                                       title="Edit"
                                       data-bs-toggle="tooltip">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-danger" 
                                            title="Hapus"
                                            data-bs-toggle="tooltip"
                                            onclick="confirmDelete({{ $customer->id }})">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                                
                                <form id="delete-form-{{ $customer->id }}" 
                                      action="{{ route('admin.customers.destroy', $customer) }}" 
                                      method="POST" 
                                      class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fa-solid fa-users fa-3x mb-3 opacity-25"></i>
                                    <p class="mb-0">Tidak ada data pelanggan</p>
                                    @if($search)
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
            @if($customers->hasPages())
            <div class="p-4 border-top bg-light">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted small">
                        Menampilkan {{ $customers->firstItem() }} - {{ $customers->lastItem() }} dari {{ $customers->total() }} pelanggan
                    </div>
                    <div>
                        {{ $customers->links() }}
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
function confirmDelete(customerId) {
    if (confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')) {
        document.getElementById('delete-form-' + customerId).submit();
    }
}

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

.customer-row {
    transition: all 0.2s ease;
}

.customer-row:hover {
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

/* Custom badge colors */
.bg-primary-subtle {
    background-color: #e7f1ff !important;
}

.bg-success-subtle {
    background-color: #d1f4e0 !important;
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

/* Soft blue colors for statistics */
.bg-blue-soft {
    background-color: #eff6ff !important;
}

.text-blue {
    color: #3b82f6 !important;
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
</style>
@endpush
@endsection
