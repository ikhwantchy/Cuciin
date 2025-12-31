@extends('layouts.admin')

@section('title', 'Manajemen Slider Login')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manajemen Slider Login</h1>
        <a href="{{ route('admin.auth-sliders.create') }}" class="btn btn-primary">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Slider Baru
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card shadow mb-4 border-0">
        <div class="card-body p-4">
            {{-- Card Grid Layout --}}
            <div class="row g-4">
                @forelse($sliders as $slider)
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="card h-100 border rounded-4 shadow-sm hover-lift" style="transition: all 0.3s ease;">
                            {{-- Slider Image/Icon --}}
                            <div class="position-relative" style="height: 200px; overflow: hidden; border-radius: 1rem 1rem 0 0; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                @if($slider->image_path)
                                    <img src="{{ asset('storage/' . $slider->image_path) }}" alt="{{ $slider->title }}" class="w-100 h-100" style="object-fit: cover;">
                                @else
                                    <div class="d-flex align-items-center justify-content-center h-100">
                                        <i class="fas fa-image fa-4x text-white opacity-50"></i>
                                    </div>
                                @endif
                                
                                {{-- Status Badge --}}
                                <div class="position-absolute top-0 start-0 m-3">
                                    @if($slider->is_active)
                                        <span class="badge bg-success px-3 py-2 rounded-pill">
                                            <i class="fas fa-circle" style="font-size: 0.5rem;"></i> Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary px-3 py-2 rounded-pill">
                                            <i class="fas fa-circle" style="font-size: 0.5rem;"></i> Draft
                                        </span>
                                    @endif
                                </div>
                                
                                {{-- Sort Order Badge --}}
                                <div class="position-absolute top-0 end-0 m-3">
                                    <span class="badge bg-dark px-3 py-2 rounded-pill">
                                        # {{ $slider->sort_order }}
                                    </span>
                                </div>
                                
                                {{-- Action Menu --}}
                                <div class="position-absolute bottom-0 end-0 m-3">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light rounded-circle" type="button" data-bs-toggle="dropdown" style="width: 32px; height: 32px; padding: 0;">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('admin.auth-sliders.edit', $slider) }}">
                                                    <i class="fas fa-edit me-2"></i> Edit
                                                </a>
                                            </li>
                                            <li>
                                                <form action="{{ route('admin.auth-sliders.toggle-status', $slider) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="fas {{ $slider->is_active ? 'fa-eye-slash' : 'fa-eye' }} me-2"></i>
                                                        {{ $slider->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </form>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form action="{{ route('admin.auth-sliders.destroy', $slider) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus slider ini?')">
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
                                    {{ Str::limit($slider->title, 50) }}
                                </h6>
                                
                                {{-- Description --}}
                                <p class="text-muted small mb-3" style="font-size: 0.8rem; line-height: 1.4;">
                                    {{ Str::limit($slider->description, 80) }}
                                </p>
                                
                                {{-- Meta Information --}}
                                <div class="d-flex align-items-center gap-3 text-muted" style="font-size: 0.75rem;">
                                    {{-- Last Updated --}}
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-clock me-1"></i>
                                        <span>{{ $slider->updated_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fas fa-images fa-3x text-gray-300"></i>
                            </div>
                            <h5 class="text-gray-600">Belum ada slider</h5>
                            <p class="text-muted mb-4">Klik 'Tambah Slider Baru' untuk mulai menambahkan.</p>
                            <a href="{{ route('admin.auth-sliders.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i> Tambah Slider Baru
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
            
            {{-- Pagination --}}
            @if($sliders->count() > 0)
                <div class="mt-4">
                    {{ $sliders->links() }}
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
