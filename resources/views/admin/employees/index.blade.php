@extends('layouts.admin')

@section('page-title', 'Kelola Karyawan')

@section('content')
<div class="page-wrapper">
    {{-- Header Card --}}
    <div class="page-header-card">
        <div class="page-header-left">
            <div class="page-title-with-icon">
                <i class="fa-solid fa-user-tie page-title-icon"></i>
                <div>
                    <h1 class="page-title">Kelola Karyawan</h1>
                    <p class="page-subtitle">Manajemen data karyawan</p>
                </div>
            </div>
        </div>
        <div class="page-header-right">
            <a href="{{ route('admin.employees.create') }}" class="btn-primary-action">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Karyawan Baru</span>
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

    {{-- Search & Filter Card --}}
    <div class="page-card mb-3">
        <form method="GET" action="{{ route('admin.employees.index') }}" class="search-filter-form">
            <div class="search-filter-grid">
                <div class="search-input-wrapper">
                    <i class="fa-solid fa-search"></i>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama, email, atau nomor HP..." class="search-input">
                </div>
                <select name="status" class="filter-select">
                    <option value="all">Semua Status</option>
                    <option value="active" {{ ($status ?? '') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ ($status ?? '') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                <select name="position" class="filter-select">
                    <option value="all">Semua Jabatan</option>
                    <option value="Kasir" {{ ($position ?? '') == 'Kasir' ? 'selected' : '' }}>Kasir</option>
                    <option value="Admin" {{ ($position ?? '') == 'Admin' ? 'selected' : '' }}>Admin</option>
                    <option value="Kurir" {{ ($position ?? '') == 'Kurir' ? 'selected' : '' }}>Kurir</option>
                    <option value="Owner" {{ ($position ?? '') == 'Owner' ? 'selected' : '' }}>Owner</option>
                    <option value="Staff" {{ ($position ?? '') == 'Staff' ? 'selected' : '' }}>Staff</option>
                </select>
                <button type="submit" class="btn-primary-action">
                    <i class="fa-solid fa-search"></i>
                    <span>Cari</span>
                </button>
                @if($search || $status || $position)
                    <a href="{{ route('admin.employees.index') }}" class="btn-secondary-action">
                        <i class="fa-solid fa-rotate-left"></i>
                        <span>Reset</span>
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Main Content Card --}}
    <div class="page-card">
        @if($employees->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="min-width: 1100px;">
                    <thead class="bg-primary table-header-rounded">
                        <tr>
                            <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 120px;">Kode</th>
                            <th class="text-white fw-bold small text-uppercase py-3 ps-4 text-nowrap" style="width: 200px;">Nama</th>
                            <th class="text-white fw-bold small text-uppercase py-3 ps-4 text-nowrap">Email</th>
                            <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 140px;">No. HP</th>
                            <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 120px;">Jabatan</th>
                            <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 120px;">Status</th>
                            <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $employee)
                        <tr class="border-bottom employee-row">
                            <td class="text-center">
                                <span class="badge bg-primary text-white px-3 py-2 fw-bold" style="font-size: 0.75rem;">
                                    {{ $employee->employee_code }}
                                </span>
                            </td>
                            <td class="ps-4">
                                <div>
                                    <div class="fw-bold text-dark mb-1">{{ $employee->name }}</div>
                                    <small class="text-muted">Bergabung {{ $employee->created_at->format('M Y') }}</small>
                                </div>
                            </td>
                            <td class="ps-4">
                                <span class="text-muted small">{{ $employee->email }}</span>
                            </td>
                            <td class="text-center">
                                <span class="text-dark fw-medium">{{ $employee->phone }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-blue-soft text-blue px-3 py-2 fw-bold">
                                    {{ $employee->position }}
                                </span>
                            </td>
                            <td class="text-center">
                                @if($employee->status == 'active')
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
                                    <a href="{{ route('admin.employees.show', $employee) }}" 
                                       class="btn btn-sm btn-outline-primary" 
                                       title="Lihat Detail"
                                       data-bs-toggle="tooltip">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.employees.edit', $employee) }}" 
                                       class="btn btn-sm btn-outline-primary" 
                                       title="Edit"
                                       data-bs-toggle="tooltip">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <form action="{{ route('admin.employees.destroy', $employee) }}" 
                                          method="POST" 
                                          class="d-inline" 
                                          onsubmit="return confirm('Yakin ingin menghapus karyawan ini?')">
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
                                    <i class="fa-solid fa-user-tie fa-3x mb-3 opacity-25"></i>
                                    <h3 class="empty-state-title">Belum Ada Karyawan</h3>
                                    <p class="mb-0">
                                        @if($search || $status || $position)
                                            Tidak ada karyawan yang sesuai dengan pencarian atau filter Anda.
                                        @else
                                            Mulai tambahkan karyawan untuk bisnis laundry Anda.
                                        @endif
                                    </p>
                                    @if(!$search && !$status && !$position)
                                        <a href="{{ route('admin.employees.create') }}" class="btn-primary-action mt-3">
                                            <i class="fa-solid fa-plus"></i>
                                            <span>Tambah Karyawan Pertama</span>
                                        </a>
                                    @else
                                        <a href="{{ route('admin.employees.index') }}" class="btn-secondary-action mt-3">
                                            <i class="fa-solid fa-arrow-rotate-left"></i>
                                            <span>Reset Filter</span>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($employees->hasPages())
                <div class="p-4 border-top bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted small">
                            Menampilkan {{ $employees->firstItem() }} - {{ $employees->lastItem() }} dari {{ $employees->total() }} karyawan
                        </div>
                        <div>
                            {{ $employees->links() }}
                        </div>
                    </div>
                </div>
            @endif
        @else
            {{-- Empty State (if no employees at all and not search) --}}
            @if($employees->count() == 0 && !($search || $status || $position))
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fa-solid fa-user-tie"></i>
                </div>
                <h3 class="empty-state-title">Belum Ada Karyawan</h3>
                <p class="empty-state-text">
                    Mulai tambahkan karyawan untuk bisnis laundry Anda.
                </p>
                <a href="{{ route('admin.employees.create') }}" class="btn-primary-action">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah Karyawan Pertama</span>
                </a>
            </div>
            @else
            {{-- Fallback empty state handled in table body usually, but this block covers initial empty db --}}
             <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="min-width: 1100px;">
                    <thead class="bg-primary table-header-rounded">
                        <tr>
                            <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 120px;">Kode</th>
                            <th class="text-white fw-bold small text-uppercase py-3 ps-4 text-nowrap" style="width: 200px;">Nama</th>
                            <th class="text-white fw-bold small text-uppercase py-3 ps-4 text-nowrap">Email</th>
                            <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 140px;">No. HP</th>
                            <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 120px;">Jabatan</th>
                            <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 120px;">Status</th>
                            <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                         <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fa-solid fa-user-tie fa-3x mb-3 opacity-25"></i>
                                    <p class="mb-0">Tidak ada data karyawan</p>
                                      @if($search || $status || $position)
                                        <small>Coba kata kunci pencarian lain</small>
                                        <div class="mt-3">
                                            <a href="{{ route('admin.employees.index') }}" class="btn-secondary-action">
                                                <i class="fa-solid fa-arrow-rotate-left"></i>
                                                <span>Reset Filter</span>
                                            </a>
                                        </div>
                                    @endif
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

.employee-row {
    transition: all 0.2s ease;
}

.employee-row:hover {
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
