@extends('layouts.admin')

@section('page-title', 'Manajemen Konten')

@push('styles')
<style>
/* Critical Content Management Styles - Inline to ensure immediate application */
.content-tabs {
    display: flex;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
}

.content-tab {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.625rem 1.25rem;
    border: 2px solid #E5E7EB;
    border-radius: 10px;
    background: white;
    font-size: 0.9375rem;
    font-weight: 600;
    color: #6B7280;
    cursor: pointer;
    transition: all 0.2s ease;
}

.content-tab:hover {
    border-color: #047857;
    color: #047857;
    background: #d1fae5;
}

.content-tab.active {
    border-color: #047857;
    background: #047857;
    color: white;
}

.tab-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 24px;
    height: 24px;
    padding: 0 0.5rem;
    background: rgba(0, 0, 0, 0.1);
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 700;
}

.content-tab.active .tab-count {
    background: rgba(255, 255, 255, 0.25);
}

.content-section {
    display: none;
}

.content-section.active {
    display: block;
}

/* Improved Section Header */
.content-section-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 1.5rem;
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: linear-gradient(135deg, #F9FAFB 0%, #FFFFFF 100%);
    border: 1px solid #E5E7EB;
    border-radius: 12px;
}


.content-section-info {
    flex: 1;
}

.section-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #111827;
    margin: 0 0 0.5rem 0;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.section-title i {
    color: #047857;
    font-size: 1.375rem;
}

.section-subtitle {
    font-size: 0.9375rem;
    color: #6B7280;
    margin: 0;
    line-height: 1.5;
}

/* CRITICAL: Thumbnail Grid - This prevents huge images */
.content-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 2rem;
    margin-bottom: 1.5rem;
}


.content-thumb-card {
    background: white;
    border: 1px solid #E5E7EB;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
    padding: 0.5rem;
}


.content-thumb-card:hover {
    border-color: #D1D5DB;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    transform: translateY(-2px);
}

/* CRITICAL: Fixed height container prevents full-size images */
.content-thumb {
    position: relative;
    width: 100%;
    height: 160px !important;
    background: linear-gradient(135deg, #F9FAFB 0%, #F3F4F6 100%);
    overflow: hidden;
}

.content-thumb--slider {
    height: 140px !important;
}

/* Position Badge on Thumbnail */
.position-badge {
    position: absolute;
    top: 0.75rem;
    left: 0.75rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 32px;
    height: 32px;
    padding: 0 0.625rem;
    background: rgba(0, 0, 0, 0.75);
    backdrop-filter: blur(8px);
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 700;
    color: white;
    z-index: 2;
}

.position-badge i {
    margin-right: 0.25rem;
    font-size: 0.75rem;
}

/* CRITICAL: object-fit cover ensures images are cropped, not stretched */
.content-thumb img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    object-position: center !important;
    display: block !important;
    max-width: none !important;
    max-height: none !important;
    transition: transform 0.3s ease;
}

.content-thumb-card:hover .content-thumb img {
    transform: scale(1.05);
}

.content-thumb-empty {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #D1D5DB;
    font-size: 3rem;
}

.content-thumb-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to bottom, rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.7));
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.content-thumb-card:hover .content-thumb-overlay {
    opacity: 1;
}

.thumb-action-btn {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    border: none;
    background: white;
    color: #111827;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}

.thumb-action-btn:hover {
    background: #047857;
    color: white;
    transform: scale(1.1);
}

.thumb-action-btn--danger:hover {
    background: #EF4444;
}

.content-thumb-info {
    padding: 1.5rem;
}

/* Info Box */
.content-info-box {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 1.25rem;
    margin-bottom: 1.5rem;
    background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
    border: 1px solid #34d399;
    border-left: 4px solid #047857;
    border-radius: 10px;
}

.content-info-box i {
    color: #047857;
    font-size: 1.25rem;
    margin-top: 0.125rem;
    flex-shrink: 0;
}

.content-info-text {
    flex: 1;
}

.content-info-text strong {
    display: block;
    color: #064e3b;
    font-size: 0.9375rem;
    font-weight: 700;
    margin-bottom: 0.375rem;
}

.content-info-text p {
    color: #064e3b;
    font-size: 0.875rem;
    margin: 0;
    line-height: 1.5;
}


.content-thumb-title {
    font-size: 0.9375rem;
    font-weight: 700;
    color: #111827;
    margin: 0 0 0.5rem 0;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.content-thumb-desc {
    font-size: 0.8125rem;
    color: #6B7280;
    margin: 0 0 0.625rem 0;
    line-height: 1.5;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.content-thumb-meta {
    display: flex;
    align-items: center;
    gap: 0.625rem;
    margin-bottom: 0.5rem;
}

.badge-status {
    display: inline-flex;
    align-items: center;
    padding: 0.25rem 0.625rem;
    border-radius: 6px;
    font-size: 0.75rem;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: all 0.2s ease;
}

.badge-status--active {
    background: #22C55E;
    color: white;
}

.badge-status--active:hover {
    background: #16A34A;
}

.badge-status--inactive {
    background: #F3F4F6;
    color: #6B7280;
}

.badge-status--inactive:hover {
    background: #E5E7EB;
    color: #374151;
}

.content-meta-text {
    font-size: 0.75rem;
    color: #9CA3AF;
    font-weight: 500;
}

.content-thumb-details {
    display: flex;
    flex-direction: column;
    gap: 0.375rem;
    padding-top: 0.5rem;
    border-top: 1px solid #F3F4F6;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.75rem;
    color: #6B7280;
}

.detail-item i {
    width: 14px;
    text-align: center;
    color: #9CA3AF;
    font-size: 0.6875rem;
}

.modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(4px);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    padding: 1rem;
}

.modal-overlay.active {
    display: flex;
}

.modal-container {
    background: white;
    border-radius: 16px;
    width: 100%;
    max-width: 600px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
}

.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.5rem;
    border-bottom: 2px solid #F3F4F6;
}

.modal-header h3 {
    font-size: 1.25rem;
    font-weight: 700;
    color: #111827;
    margin: 0;
}

.modal-close {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    border: none;
    background: #F3F4F6;
    color: #6B7280;
    font-size: 1.25rem;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-close:hover {
    background: #E5E7EB;
    color: #111827;
    transform: rotate(90deg);
}

.modal-body {
    padding: 1.5rem;
}

.modal-footer {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 0.75rem;
    padding: 1.25rem 1.5rem;
    border-top: 2px solid #F3F4F6;
    background: #F9FAFB;
}

.image-preview {
    margin-top: 1rem;
    border-radius: 10px;
    overflow: hidden;
    border: 2px solid #E5E7EB;
}

.image-preview img {
    width: 100%;
    height: auto;
    max-height: 300px;
    object-fit: contain;
    background: #F9FAFB;
    display: block;
}

@media (max-width: 768px) {
    .content-tabs {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .content-tab {
        width: 100%;
        justify-content: center;
    }
    
    .content-grid {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 1rem;
    }
    
    .content-section-header {
        flex-direction: column;
        gap: 1rem;
    }
    
    .content-section-header .btn-primary-action {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .content-grid {
        grid-template-columns: 1fr;
    }
    
    .content-thumb {
        height: 140px !important;
    }
    
    .content-thumb--slider {
        height: 120px !important;
    }
}
</style>
@endpush

@section('content')

{{-- Single Card Container --}}
<div class="admin-card" style="padding: 0; overflow: hidden;">
    {{-- Header Section (inside card) --}}
    <div style="padding: 24px 24px 20px 24px; border-bottom: 1px solid #f1f5f9;">
        <div class="d-flex align-items-center gap-3">
            <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #047857 0%, #064e3b 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.25rem;">
                <i class="fa-solid fa-image"></i>
            </div>
            <div>
                <h2 style="margin: 0; font-size: 1.25rem; font-weight: 700; color: #1e293b;">Manajemen Konten</h2>
                <p style="margin: 0; font-size: 0.875rem; color: #64748b;">Kelola banner promo dan slider halaman login</p>
            </div>
        </div>
    </div>

    {{-- Tab Pills (inside card) --}}
    <div style="padding: 0 24px; background: white;">
        <div class="d-flex gap-2" style="padding-top: 16px;">
            <button class="content-tab {{ $activeTab == 'banners' ? 'active' : '' }}" onclick="switchTab('banners')" style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; border: none; border-radius: 8px; background: {{ $activeTab == 'banners' ? '#047857' : '#f1f5f9' }}; color: {{ $activeTab == 'banners' ? 'white' : '#64748b' }}; font-weight: 600; font-size: 0.875rem; cursor: pointer; transition: all 0.2s;">
                <i class="fa-solid fa-bullhorn"></i>
                <span>Banner Promo</span>
                <span class="tab-count" style="background: {{ $activeTab == 'banners' ? 'rgba(255, 255, 255, 0.25)' : '#e2e8f0' }}; color: {{ $activeTab == 'banners' ? 'white' : '#64748b' }}; padding: 2px 8px; border-radius: 10px; font-size: 0.7rem; min-width: 20px; text-align: center;">{{ $banners->total() }}</span>
            </button>
            <button class="content-tab {{ $activeTab == 'sliders' ? 'active' : '' }}" onclick="switchTab('sliders')" style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; border: none; border-radius: 8px; background: {{ $activeTab == 'sliders' ? '#047857' : '#f1f5f9' }}; color: {{ $activeTab == 'sliders' ? 'white' : '#64748b' }}; font-weight: 600; font-size: 0.875rem; cursor: pointer; transition: all 0.2s;">
                <i class="fa-solid fa-images"></i>
                <span>Slider Login</span>
                <span class="tab-count" style="background: {{ $activeTab == 'sliders' ? 'rgba(255, 255, 255, 0.25)' : '#e2e8f0' }}; color: {{ $activeTab == 'sliders' ? 'white' : '#64748b' }}; padding: 2px 8px; border-radius: 10px; font-size: 0.7rem; min-width: 20px; text-align: center;">{{ $sliders->total() }}</span>
            </button>
            <button class="content-tab {{ $activeTab == 'promo-banners' ? 'active' : '' }}" onclick="switchTab('promo-banners')" style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; border: none; border-radius: 8px; background: {{ $activeTab == 'promo-banners' ? '#047857' : '#f1f5f9' }}; color: {{ $activeTab == 'promo-banners' ? 'white' : '#64748b' }}; font-weight: 600; font-size: 0.875rem; cursor: pointer; transition: all 0.2s;">
                <i class="fa-solid fa-rectangle-ad"></i>
                <span>Banner Customer</span>
                <span class="tab-count" style="background: {{ $activeTab == 'promo-banners' ? 'rgba(255, 255, 255, 0.25)' : '#e2e8f0' }}; color: {{ $activeTab == 'promo-banners' ? 'white' : '#64748b' }}; padding: 2px 8px; border-radius: 10px; font-size: 0.7rem; min-width: 20px; text-align: center;">{{ $promoBanners->total() }}</span>
            </button>
        </div>
    </div>

    {{-- Banner Promo Section --}}
    <div id="banners-section" class="content-section {{ $activeTab == 'banners' ? 'active' : '' }}" style="padding: 20px 24px 24px 24px; border-top: 1px solid #f1f5f9;">
        {{-- Section Header --}}
        <div class="d-flex align-items-center gap-2 mb-3">
            <i class="fa-solid fa-bullhorn" style="color: #047857; font-size: 1.1rem;"></i>
            <h5 style="margin: 0; font-weight: 600; font-size: 1rem; color: #1e293b;">Banner Promo Landing Page</h5>
        </div>
        <p style="margin: 0 0 20px 0; font-size: 0.875rem; color: #64748b;">Banner yang ditampilkan di halaman utama website</p>
        
        {{-- Add Button --}}
        <div class="mb-3 text-end">
            <button type="button" class="btn btn-primary" onclick="openBannerModal()" style="border-radius: 12px; padding: 12px 24px; background: linear-gradient(135deg, #047857 0%, #064e3b 100%); border: none; box-shadow: 0 4px 12px rgba(4, 120, 87, 0.3);">
                <i class="fa-solid fa-plus"></i> Tambah Banner
            </button>
        </div>

            @if($banners->count() > 0)
                <div class="content-grid">
                    @foreach($banners as $banner)
                        <div class="content-thumb-card">
                            <div class="content-thumb">
                                {{-- Position Badge --}}
                                <div class="position-badge">
                                    <i class="fa-solid fa-hashtag"></i>
                                    {{ $banner->sort_order ?? $loop->iteration }}
                                </div>
                                
                                @if($banner->image_path)
                                    <img src="{{ asset('storage/' . $banner->image_path) }}" alt="{{ $banner->title }}">
                                @else
                                    <div class="content-thumb-empty">
                                        <i class="fa-solid fa-image"></i>
                                    </div>
                                @endif
                                <div class="content-thumb-overlay">
                                    <button type="button" class="thumb-action-btn" onclick="editBanner({{ $banner->id }})" title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <form action="{{ route('admin.content.banner.destroy', $banner) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus banner ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="thumb-action-btn thumb-action-btn--danger" title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="content-thumb-info">
                                <h4 class="content-thumb-title">{{ $banner->title ?: 'Banner #' . $loop->iteration }}</h4>
                                
                                {{-- Description if exists --}}
                                @if($banner->description)
                                    <p class="content-thumb-desc">{{ Str::limit($banner->description, 80) }}</p>
                                @endif
                                
                                <div class="content-thumb-meta">
                                    <form action="{{ route('admin.content.banner.toggle', $banner) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="badge-status {{ $banner->is_active ? 'badge-status--active' : 'badge-status--inactive' }}">
                                            {{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </form>
                                    <span class="content-meta-text">
                                        <i class="fa-solid fa-clock"></i> {{ $banner->updated_at->diffForHumans() }}
                                    </span>
                                </div>
                                
                                @if($banner->link_url || $banner->start_date || $banner->end_date)
                                    <div class="content-thumb-details">
                                        @if($banner->link_url)
                                            <div class="detail-item">
                                                <i class="fa-solid fa-link"></i>
                                                <span>{{ Str::limit($banner->link_url, 30) }}</span>
                                            </div>
                                        @endif
                                        @if($banner->start_date || $banner->end_date)
                                            <div class="detail-item">
                                                <i class="fa-solid fa-calendar"></i>
                                                <span>
                                                    {{ $banner->start_date ? $banner->start_date->format('d/m/Y') : '-' }} 
                                                    → 
                                                    {{ $banner->end_date ? $banner->end_date->format('d/m/Y') : '-' }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($banners->hasPages())
                    <div class="pagination-wrapper">
                        {{ $banners->appends(['tab' => 'banners'])->links() }}
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>
                    <h3 class="empty-state-title">Belum Ada Banner</h3>
                    <p class="empty-state-text">Klik Tambah Banner untuk menambahkan banner promo pertama Anda</p>
                    <button type="button" class="btn-primary-action" onclick="openBannerModal()">
                        <i class="fa-solid fa-plus"></i>
                        <span>Tambah Banner</span>
                    </button>
                </div>
            @endif
    </div>

    {{-- Slider Login Section --}}
    <div id="sliders-section" class="content-section {{ $activeTab == 'sliders' ? 'active' : '' }}" style="padding: 20px 24px 24px 24px; border-top: 1px solid #f1f5f9;">
        {{-- Section Header --}}
        <div class="d-flex align-items-center gap-2 mb-3">
            <i class="fa-solid fa-images" style="color: #047857; font-size: 1.1rem;"></i>
            <h5 style="margin: 0; font-weight: 600; font-size: 1rem; color: #1e293b;">Slider Halaman Login</h5>
        </div>
        <p style="margin: 0 0 20px 0; font-size: 0.875rem; color: #64748b;">Konten yang ditampilkan di sisi kanan halaman login/register</p>
        
        {{-- Add Button --}}
        <div class="mb-3 text-end">
            <button type="button" class="btn btn-primary" onclick="openSliderModal()" style="border-radius: 12px; padding: 12px 24px; background: linear-gradient(135deg, #047857 0%, #064e3b 100%); border: none; box-shadow: 0 4px 12px rgba(4, 120, 87, 0.3);">
                <i class="fa-solid fa-plus"></i> Tambah Slider
            </button>
        </div>

            @if($sliders->count() > 0)
                <div class="content-grid">
                    @foreach($sliders as $slider)
                        <div class="content-thumb-card">
                            <div class="content-thumb content-thumb--slider">
                                {{-- Position Badge --}}
                                <div class="position-badge">
                                    <i class="fa-solid fa-hashtag"></i>
                                    {{ $slider->sort_order ?? $loop->iteration }}
                                </div>
                                
                                @if($slider->image_path)
                                    <img src="{{ asset('storage/' . $slider->image_path) }}" alt="{{ $slider->title }}">
                                @else
                                    <div class="content-thumb-empty">
                                        <i class="fa-solid fa-image"></i>
                                    </div>
                                @endif
                                <div class="content-thumb-overlay">
                                    <button type="button" class="thumb-action-btn" onclick="editSlider({{ $slider->id }})" title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <form action="{{ route('admin.content.slider.destroy', $slider) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus slider ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="thumb-action-btn thumb-action-btn--danger" title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="content-thumb-info">
                                <h4 class="content-thumb-title">{{ $slider->title }}</h4>
                                <p class="content-thumb-desc">{{ Str::limit($slider->description, 80) }}</p>
                                <div class="content-thumb-meta">
                                    <form action="{{ route('admin.content.slider.toggle', $slider) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="badge-status {{ $slider->is_active ? 'badge-status--active' : 'badge-status--inactive' }}">
                                            {{ $slider->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </form>
                                    <span class="content-meta-text">
                                        <i class="fa-solid fa-clock"></i> {{ $slider->updated_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($sliders->hasPages())
                    <div class="pagination-wrapper">
                        {{ $sliders->appends(['tab' => 'sliders'])->links() }}
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fa-solid fa-images"></i>
                    </div>
                    <h3 class="empty-state-title">Belum Ada Slider</h3>
                    <p class="empty-state-text">Klik Tambah Slider untuk menambahkan slider login pertama Anda</p>
                    <button type="button" class="btn-primary-action" onclick="openSliderModal()">
                        <i class="fa-solid fa-plus"></i>
                        <span>Tambah Slider</span>
                    </button>
                </div>
            @endif
    </div>

{{-- Banner Customer (Promo Banners) Section --}}
@include('admin.content.partials.promo-banners-section')

{{-- Banner Modal --}}
<div id="bannerModal" class="modal-overlay">
    <div class="modal-container">
        <div class="modal-header">
            <h3 id="bannerModalTitle">Tambah Banner Baru</h3>
            <button type="button" class="modal-close" onclick="closeBannerModal()">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>
        <form id="bannerForm" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="bannerMethod" name="_method" value="POST">
            <div class="modal-body">
                <div class="form-group">
                    <label for="banner_title" class="form-label">Judul Banner (Opsional)</label>
                    <input type="text" name="title" id="banner_title" class="form-input" placeholder="Contoh: Promo Cuci Kering 50%">
                </div>

                <div class="form-group">
                    <label for="banner_image" class="form-label" id="banner_image_label">Gambar Banner <span class="text-danger">*</span></label>
                    <input type="file" name="image" id="banner_image" class="form-input" accept="image/*">
                    <small class="form-hint">Format: JPG, PNG, GIF. Maksimal 2MB. Rekomendasi: 1920x600px</small>
                    <div id="banner_preview" class="image-preview" style="display: none;">
                        <img id="banner_preview_img" src="" alt="Preview">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="banner_link" class="form-label">Link URL (Opsional)</label>
                        <input type="url" name="link_url" id="banner_link" class="form-input" placeholder="https://...">
                    </div>

                    <div class="form-group">
                        <label for="banner_sort" class="form-label">Urutan Tampilan</label>
                        <input type="number" name="sort_order" id="banner_sort" class="form-input" value="0" min="0">
                        <small class="form-hint">Angka kecil = tampil lebih dulu</small>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="banner_start" class="form-label">Tanggal Mulai</label>
                        <input type="date" name="start_date" id="banner_start" class="form-input">
                    </div>

                    <div class="form-group">
                        <label for="banner_end" class="form-label">Tanggal Selesai</label>
                        <input type="date" name="end_date" id="banner_end" class="form-input">
                    </div>
                </div>

                <div class="form-group">
                    <label for="banner_status" class="form-label">Status</label>
                    <select name="is_active" id="banner_status" class="form-select">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary-action" onclick="closeBannerModal()">
                    <i class="fa-solid fa-times"></i>
                    <span>Batal</span>
                </button>
                <button type="submit" class="btn-primary-action">
                    <i class="fa-solid fa-save"></i>
                    <span id="bannerSubmitText">Simpan Banner</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Slider Modal --}}
<div id="sliderModal" class="modal-overlay">
    <div class="modal-container">
        <div class="modal-header">
            <h3 id="sliderModalTitle">Tambah Slider Baru</h3>
            <button type="button" class="modal-close" onclick="closeSliderModal()">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>
        <form id="sliderForm" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="sliderMethod" name="_method" value="POST">
            <div class="modal-body">
                <div class="form-group">
                    <label for="slider_title" class="form-label required">Judul Slider</label>
                    <input type="text" name="title" id="slider_title" class="form-input" placeholder="Contoh: Layanan Cepat & Terpercaya" required>
                </div>

                <div class="form-group">
                    <label for="slider_description" class="form-label required">Deskripsi</label>
                    <textarea name="description" id="slider_description" rows="3" class="form-textarea" placeholder="Jelaskan keunggulan atau fitur..." required></textarea>
                    <small class="form-hint">Maksimal 500 karakter</small>
                </div>

                <div class="form-group">
                    <label for="slider_image" class="form-label">Icon/Gambar (Opsional)</label>
                    <input type="file" name="image" id="slider_image" class="form-input" accept="image/*">
                    <small class="form-hint">Format: JPG, PNG, SVG. Maksimal 2MB. Rekomendasi: 400x400px</small>
                    <div id="slider_preview" class="image-preview" style="display: none;">
                        <img id="slider_preview_img" src="" alt="Preview">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="slider_sort" class="form-label required">Urutan Tampilan</label>
                        <input type="number" name="sort_order" id="slider_sort" class="form-input" value="0" min="0" required>
                        <small class="form-hint">Angka kecil = tampil lebih dulu</small>
                    </div>

                    <div class="form-group">
                        <label for="slider_status" class="form-label">Status</label>
                        <select name="is_active" id="slider_status" class="form-select">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary-action" onclick="closeSliderModal()">
                    <i class="fa-solid fa-times"></i>
                    <span>Batal</span>
                </button>
                <button type="submit" class="btn-primary-action">
                    <i class="fa-solid fa-save"></i>
                    <span id="sliderSubmitText">Simpan Slider</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
// Tab switching
function switchTab(tab) {
    const url = new URL(window.location);
    url.searchParams.set('tab', tab);
    window.history.pushState({}, '', url);

    // Update tab buttons
    document.querySelectorAll('.content-tab').forEach(btn => {
        btn.classList.remove('active');
        // Reset to inactive style
        btn.style.background = '#f1f5f9';
        btn.style.color = '#64748b';
        
        // Update badge
        const badge = btn.querySelector('.tab-count');
        if (badge) {
            badge.style.background = '#e2e8f0';
            badge.style.color = '#64748b';
        }
    });
    
    // Set active tab
    const activeBtn = document.querySelector(`.content-tab[onclick="switchTab('${tab}')"]`);
    if (activeBtn) {
        activeBtn.classList.add('active');
        activeBtn.style.background = '#047857';
        activeBtn.style.color = 'white';
        
        // Update active badge
        const activeBadge = activeBtn.querySelector('.tab-count');
        if (activeBadge) {
            activeBadge.style.background = 'rgba(255, 255, 255, 0.25)';
            activeBadge.style.color = 'white';
        }
    }

    // Update content sections
    document.querySelectorAll('.content-section').forEach(section => section.classList.remove('active'));
    document.getElementById(`${tab}-section`).classList.add('active');
}

// Banner Modal Functions
function openBannerModal() {
    document.getElementById('bannerModalTitle').textContent = 'Tambah Banner Baru';
    document.getElementById('bannerSubmitText').textContent = 'Simpan Banner';
    document.getElementById('bannerForm').action = '{{ route("admin.content.banner.store") }}';
    document.getElementById('bannerMethod').value = 'POST';
    document.getElementById('banner_image_label').innerHTML = 'Gambar Banner <span class="text-danger">*</span>';
    document.getElementById('banner_image').required = true;
    document.getElementById('bannerForm').reset();
    document.getElementById('banner_preview').style.display = 'none';
    document.getElementById('bannerModal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeBannerModal() {
    document.getElementById('bannerModal').classList.remove('active');
    document.body.style.overflow = 'auto';
}

function editBanner(id) {
    fetch(`/admin/content/banner/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('bannerModalTitle').textContent = 'Edit Banner';
            document.getElementById('bannerSubmitText').textContent = 'Perbarui Banner';
            document.getElementById('bannerForm').action = `/admin/content/banner/${id}`;
            document.getElementById('bannerMethod').value = 'PUT';
            document.getElementById('banner_image_label').textContent = 'Gambar Banner (Kosongkan jika tidak diubah)';
            document.getElementById('banner_image').required = false;
            
            document.getElementById('banner_title').value = data.title || '';
            document.getElementById('banner_link').value = data.link_url || '';
            document.getElementById('banner_sort').value = data.sort_order || 0;
            document.getElementById('banner_start').value = data.start_date || '';
            document.getElementById('banner_end').value = data.end_date || '';
            document.getElementById('banner_status').value = data.is_active ? '1' : '0';
            
            if (data.image_path) {
                document.getElementById('banner_preview').style.display = 'block';
                document.getElementById('banner_preview_img').src = `/storage/${data.image_path}`;
            }
            
            document.getElementById('bannerModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        });
}

// Slider Modal Functions
function openSliderModal() {
    document.getElementById('sliderModalTitle').textContent = 'Tambah Slider Baru';
    document.getElementById('sliderSubmitText').textContent = 'Simpan Slider';
    document.getElementById('sliderForm').action = '{{ route("admin.content.slider.store") }}';
    document.getElementById('sliderMethod').value = 'POST';
    document.getElementById('sliderForm').reset();
    document.getElementById('slider_preview').style.display = 'none';
    document.getElementById('sliderModal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeSliderModal() {
    document.getElementById('sliderModal').classList.remove('active');
    document.body.style.overflow = 'auto';
}

function editSlider(id) {
    fetch(`/admin/content/slider/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('sliderModalTitle').textContent = 'Edit Slider';
            document.getElementById('sliderSubmitText').textContent = 'Perbarui Slider';
            document.getElementById('sliderForm').action = `/admin/content/slider/${id}`;
            document.getElementById('sliderMethod').value = 'PUT';
            
            document.getElementById('slider_title').value = data.title || '';
            document.getElementById('slider_description').value = data.description || '';
            document.getElementById('slider_sort').value = data.sort_order || 0;
            document.getElementById('slider_status').value = data.is_active ? '1' : '0';
            
            if (data.image_path) {
                document.getElementById('slider_preview').style.display = 'block';
                document.getElementById('slider_preview_img').src = `/storage/${data.image_path}`;
            }
            
            document.getElementById('sliderModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        });
}

// Image preview
document.getElementById('banner_image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('banner_preview').style.display = 'block';
            document.getElementById('banner_preview_img').src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
});

document.getElementById('slider_image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('slider_preview').style.display = 'block';
            document.getElementById('slider_preview_img').src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
});

// Close modal on ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeBannerModal();
        closeSliderModal();
    }
});

// Close modal on outside click
window.onclick = function(event) {
    if (event.target.classList.contains('modal-overlay')) {
        closeBannerModal();
        closeSliderModal();
    }
}
</script>
@endpush

{{-- Close admin-card container --}}
</div>

@endsection
