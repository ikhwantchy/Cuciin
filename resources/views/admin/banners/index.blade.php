@extends('layouts.admin')

@section('title', 'Banner Promo')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Banner Promo</h1>
            <p class="text-muted">Kelola banner promosi yang ditampilkan kepada pelanggan.</p>
        </div>
        <a href="{{ route('admin.banners.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i> Tambah Banner Baru
        </a>
    </div>

    <div class="card shadow mb-4 border-0">
        <div class="card-body p-4">
            @if($banners->count() > 0)
                {{-- Card Grid Layout --}}
                <div class="row g-4">
                    @foreach($banners as $banner)
                        <div class="col-md-6 col-lg-4 col-xl-3">
                            <div class="card h-100 border rounded-4 shadow-sm hover-lift" style="transition: all 0.3s ease;">
                                {{-- Banner Image --}}
                                <div class="position-relative" style="height: 200px; overflow: hidden; border-radius: 1rem 1rem 0 0;">
                                    <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="w-100 h-100" style="object-fit: cover;">
                                    
                                    {{-- Status Badge --}}
                                    <div class="position-absolute top-0 start-0 m-3">
                                        @if($banner->is_active)
                                            <span class="badge bg-success px-3 py-2 rounded-pill">
                                                <i class="fas fa-circle" style="font-size: 0.5rem;"></i> Aktif
                                            </span>
                                        @else
                                            <span class="badge bg-secondary px-3 py-2 rounded-pill">
                                                <i class="fas fa-circle" style="font-size: 0.5rem;"></i> Draft
                                            </span>
                                        @endif
                                    </div>
                                    
                                    {{-- Action Menu --}}
                                    <div class="position-absolute top-0 end-0 m-3">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light rounded-circle" type="button" data-bs-toggle="dropdown" style="width: 32px; height: 32px; padding: 0;">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('admin.banners.edit', $banner) }}">
                                                        <i class="fas fa-edit me-2"></i> Edit
                                                    </a>
                                                </li>
                                                <li>
                                                    <form action="{{ route('admin.banners.toggle-status', $banner) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="dropdown-item">
                                                            <i class="fas {{ $banner->is_active ? 'fa-eye-slash' : 'fa-eye' }} me-2"></i>
                                                            {{ $banner->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                        </button>
                                                    </form>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus banner ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <i class="fas fa-trash me-2"></i> Hapus
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                
                                {{-- Card Body --}}
                                <div class="card-body p-3">
                                    {{-- Title --}}
                                    <h6 class="fw-bold mb-2 text-dark" style="font-size: 0.95rem; line-height: 1.4;">
                                        {{ Str::limit($banner->title, 50) }}
                                    </h6>
                                    
                                    {{-- Link URL (if exists) --}}
                                    @if($banner->link_url)
                                        <p class="text-muted small mb-2" style="font-size: 0.75rem;">
                                            <i class="fas fa-link me-1"></i> {{ Str::limit($banner->link_url, 30) }}
                                        </p>
                                    @endif
                                    
                                    {{-- Meta Information --}}
                                    <div class="d-flex align-items-center gap-3 text-muted" style="font-size: 0.75rem;">
                                        {{-- Last Updated --}}
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-clock me-1"></i>
                                            <span>{{ $banner->updated_at->diffForHumans() }}</span>
                                        </div>
                                        
                                        {{-- Period --}}
                                        @if($banner->start_date && $banner->end_date)
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-calendar me-1"></i>
                                                <span>{{ $banner->start_date->format('d M') }} - {{ $banner->end_date->format('d M') }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                {{-- Pagination --}}
                <div class="mt-4">
                    {{ $banners->links() }}
                </div>
            @else
                {{-- Empty State --}}
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="fas fa-bullhorn fa-3x text-gray-300"></i>
                    </div>
                    <h5 class="text-gray-600">Belum ada banner promo</h5>
                    <p class="text-muted mb-4">Klik 'Tambah Banner Baru' untuk mulai menambahkan.</p>
                    <a href="{{ route('admin.banners.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i> Tambah Banner Baru
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
<style>
    .hover-lift {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    }
</style>
@endpush
@endsection
