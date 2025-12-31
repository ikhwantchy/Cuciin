@extends('layouts.admin')

@section('page-title', 'Kelola Layanan')

@section('content')
<div class="page-wrapper">
    {{-- Header Card --}}
    <div class="page-header-card">
        <div class="page-header-left">
            <div class="page-title-with-icon">
                <i class="fa-solid fa-concierge-bell page-title-icon"></i>
                <div>
                    <h1 class="page-title">Kelola Layanan</h1>
                    <p class="page-subtitle">Atur layanan laundry yang tersedia</p>
                </div>
            </div>
        </div>
        <div class="page-header-right">
            <form method="GET" action="{{ route('admin.services.index') }}" class="header-search-form">
                <div class="search-input-wrapper">
                    <i class="fa-solid fa-search"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari layanan..." class="search-input">
                </div>
                <select name="status" class="filter-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </form>
            <a href="{{ route('admin.services.create') }}" class="btn-primary-action">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Layanan Baru</span>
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
        @if($services->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="min-width: 1100px;">
                    <thead class="bg-primary table-header-rounded">
                        <tr>
                            <th class="text-white fw-bold small text-uppercase py-3 ps-4 text-nowrap" style="width: 250px;">Nama Layanan</th>
                            <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 150px;">Jenis</th>
                            <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 130px;">Harga/Kg</th>
                            <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 130px;">Harga/Pcs</th>
                            <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 120px;">Estimasi</th>
                            <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 120px;">Status</th>
                            <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($services as $service)
                        <tr class="border-bottom service-row">
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $service->name }}</div>
                            </td>
                            <td class="text-center">
                                @php
                                    $typeLabel = match($service->type) {
                                        'kg' => 'Per Kilogram',
                                        'piece' => 'Per Pieces',
                                        default => 'Paket'
                                    };
                                    $typeBadgeClass = 'bg-blue-soft text-blue';
                                @endphp
                                <span class="badge {{ $typeBadgeClass }} px-3 py-2 fw-bold">
                                    {{ $typeLabel }}
                                </span>
                            </td>
                            <td class="text-center">
                                @if($service->price_per_kg)
                                    <span class="fw-bold text-dark">Rp {{ number_format($service->price_per_kg, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($service->price_per_piece)
                                    <span class="fw-bold text-dark">Rp {{ number_format($service->price_per_piece, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($service->estimated_time && $service->estimated_unit)
                                    <span class="text-muted small">
                                        <i class="fa-solid fa-clock me-1"></i>
                                        {{ $service->estimated_time }} {{ $service->estimated_unit == 'hours' ? 'jam' : 'hari' }}
                                    </span>
                                @elseif($service->estimated_hours)
                                    <span class="text-muted small">
                                        <i class="fa-solid fa-clock me-1"></i>
                                        {{ $service->estimated_hours }} jam
                                    </span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($service->status == 'active')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 fw-medium">
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-2 fw-medium">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.services.edit', $service) }}" 
                                       class="btn btn-sm btn-outline-primary" 
                                       title="Edit"
                                       data-bs-toggle="tooltip">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <form action="{{ route('admin.services.toggle-status', $service) }}" 
                                          method="POST" 
                                          class="d-inline">
                                        @csrf
                                        <button type="submit" 
                                                class="btn btn-sm btn-outline-{{ $service->status == 'active' ? 'warning' : 'success' }}" 
                                                title="{{ $service->status == 'active' ? 'Nonaktifkan' : 'Aktifkan' }}"
                                                data-bs-toggle="tooltip">
                                            <i class="fa-solid fa-{{ $service->status == 'active' ? 'ban' : 'check' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.services.destroy', $service) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus layanan {{ $service->name }}? Data yang sudah dihapus tidak dapat dikembalikan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-sm btn-outline-danger" 
                                                title="Hapus"
                                                data-bs-toggle="tooltip">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fa-solid fa-concierge-bell fa-3x mb-3 opacity-25"></i>
                                    <p class="mb-0">Tidak ada data layanan</p>
                                    @if(request('search') || request('status'))
                                        <small>Coba kata kunci pencarian lain</small>
                                        <div class="mt-3">
                                            <a href="{{ route('admin.services.index') }}" class="btn-secondary-action">
                                                <i class="fa-solid fa-arrow-rotate-left"></i>
                                                <span>Reset Filter</span>
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($services->hasPages())
                <div class="p-4 border-top bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted small">
                            Menampilkan {{ $services->firstItem() }} - {{ $services->lastItem() }} dari {{ $services->total() }} layanan
                        </div>
                        <div>
                            {{ $services->links() }}
                        </div>
                    </div>
                </div>
            @endif
        @else
            {{-- Empty State (if no services at all) --}}
             @if($services->count() == 0 && !(request('search') || request('status')))
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fa-solid fa-concierge-bell"></i>
                </div>
                <h3 class="empty-state-title">Belum Ada Layanan</h3>
                <p class="empty-state-text">
                    Mulai tambahkan layanan laundry untuk bisnis Anda.
                </p>
                <a href="{{ route('admin.services.create') }}" class="btn-primary-action">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah Layanan Pertama</span>
                </a>
            </div>
             @else
               {{-- Fallback empty state handled in table body usually --}}
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="min-width: 1100px;">
                        <thead class="bg-primary table-header-rounded">
                            <tr>
                                <th class="text-white fw-bold small text-uppercase py-3 ps-4 text-nowrap" style="width: 250px;">Nama Layanan</th>
                                <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 150px;">Jenis</th>
                                <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 130px;">Harga/Kg</th>
                                <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 130px;">Harga/Pcs</th>
                                <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 120px;">Estimasi</th>
                                <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 120px;">Status</th>
                                <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                             <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fa-solid fa-concierge-bell fa-3x mb-3 opacity-25"></i>
                                        <p class="mb-0">Tidak ada data layanan</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
             @endif
        @endif
    </div>
</div>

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

.service-row {
    transition: all 0.2s ease;
}

.service-row:hover {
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

.border-secondary-subtle {
    border-color: #e2e3e5 !important;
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
</style>
@endpush
@endsection
