@extends('layouts.admin')

@section('page-title', $title ?? 'Halaman')

@section('content')
<div class="container-fluid" style="max-width: 800px; margin-top: 4rem;">
    {{-- Placeholder Card --}}
    <div class="admin-card text-center">
        <div class="admin-card-body" style="padding: var(--admin-space-2xl) var(--admin-space-xl);">
            {{-- Icon --}}
            <div style="width: 100px; height: 100px; margin: 0 auto var(--admin-space-xl); background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(16, 185, 129, 0.05)); border-radius: var(--admin-radius-full); display: flex; align-items: center; justify-content: center;">
                <i class="fas {{ $icon ?? 'fa-wrench' }} fa-3x" style="color: var(--admin-primary);"></i>
            </div>

            {{-- Title --}}
            <h2 style="font-size: var(--admin-font-size-2xl); font-weight: 700; color: var(--admin-text-dark); margin-bottom: var(--admin-space-md);">
                {{ $title ?? 'Halaman Belum Tersedia' }}
            </h2>

            {{-- Message --}}
            <p style="font-size: var(--admin-font-size-base); color: var(--admin-text-muted); margin-bottom: var(--admin-space-xl); max-width: 500px; margin-left: auto; margin-right: auto;">
                {{ $message ?? 'Halaman ini sedang dalam tahap pengembangan dan akan segera hadir.' }}
            </p>

            {{-- Action Button --}}
            <a href="{{ route('admin.dashboard') }}" class="admin-btn admin-btn-primary">
                <i class="fas fa-arrow-left"></i>
                <span>Kembali ke Dashboard</span>
            </a>
        </div>
    </div>

    {{-- Info Card --}}
    <div class="admin-card mt-4" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.05), rgba(16, 185, 129, 0.02)); border: 1px solid rgba(16, 185, 129, 0.1);">
        <div class="admin-card-body">
            <div class="d-flex align-items-start gap-3">
                <i class="fas fa-info-circle fa-lg" style="color: var(--admin-primary); margin-top: 2px;"></i>
                <div>
                    <h5 style="font-weight: 600; color: var(--admin-text-dark); margin-bottom: 0.5rem;">
                        Fitur Segera Hadir
                    </h5>
                    <p style="color: var(--admin-text-muted); margin: 0; font-size: var(--admin-font-size-sm);">
                        Tim pengembangan sedang bekerja untuk melengkapi fitur ini. Untuk sementara, Anda dapat menggunakan menu lain yang sudah tersedia di sidebar.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .mt-4 {
        margin-top: 1.5rem;
    }
    .gap-3 {
        gap: 1rem;
    }
</style>
@endsection
