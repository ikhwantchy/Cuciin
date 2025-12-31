@extends('layouts.admin')

@section('title', 'Kirim Notifikasi')

@section('content')
{{-- Page Header --}}
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">
                <i class="fa-solid fa-bell"></i> Kirim Notifikasi
            </h1>
            <p class="page-subtitle">Kirim notifikasi ke semua pengguna atau customer saja</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

{{-- Main Card --}}
<div class="admin-card" style="max-width: 900px; margin: 0 auto;">
    <form action="{{ route('admin.notifications.store') }}" method="POST" id="notificationForm">
        @csrf
        
        {{-- Form Grid --}}
        <div class="row g-4">
            {{-- Judul Notifikasi --}}
            <div class="col-12">
                <label for="title" class="form-label fw-semibold">
                    <i class="fa-solid fa-heading text-primary"></i> Judul Notifikasi *
                </label>
                <input type="text" 
                       name="title" 
                       id="title" 
                       class="form-control form-control-lg @error('title') is-invalid @enderror" 
                       value="{{ old('title') }}" 
                       required 
                       placeholder="Contoh: Promo Spesial Hari Ini!"
                       style="border-radius: 12px; border: 2px solid #e2e8f0; padding: 14px 18px;">
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Pesan --}}
            <div class="col-12">
                <label for="message" class="form-label fw-semibold">
                    <i class="fa-solid fa-message text-primary"></i> Pesan *
                </label>
                <textarea name="message" 
                          id="message" 
                          rows="5" 
                          class="form-control @error('message') is-invalid @enderror" 
                          required 
                          placeholder="Tulis pesan notifikasi di sini..."
                          style="border-radius: 12px; border: 2px solid #e2e8f0; padding: 14px 18px; resize: vertical;">{{ old('message') }}</textarea>
                <small class="text-muted">Maksimal 1000 karakter</small>
                @error('message')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tipe & Target --}}
            <div class="col-md-6">
                <label for="type" class="form-label fw-semibold">
                    <i class="fa-solid fa-tag text-primary"></i> Tipe Notifikasi *
                </label>
                <select name="type" 
                        id="type" 
                        class="form-control @error('type') is-invalid @enderror" 
                        required
                        style="border-radius: 12px; border: 2px solid #e2e8f0; padding: 12px 18px;">
                    <option value="promo" {{ old('type') == 'promo' ? 'selected' : '' }}>🎁 Promo</option>
                    <option value="system" {{ old('type') == 'system' ? 'selected' : '' }}>⚙️ System</option>
                </select>
                @error('type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="target" class="form-label fw-semibold">
                    <i class="fa-solid fa-users text-primary"></i> Kirim Ke *
                </label>
                <select name="target" 
                        id="target" 
                        class="form-control @error('target') is-invalid @enderror" 
                        required
                        style="border-radius: 12px; border: 2px solid #e2e8f0; padding: 12px 18px;">
                    <option value="customers" {{ old('target') == 'customers' ? 'selected' : '' }}>👥 Customer Saja</option>
                    <option value="all" {{ old('target') == 'all' ? 'selected' : '' }}>🌐 Semua Pengguna</option>
                </select>
                @error('target')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Icon & Link --}}
            <div class="col-md-6">
                <label for="icon" class="form-label fw-semibold">
                    <i class="fa-solid fa-icons text-primary"></i> Icon (Opsional)
                </label>
                <input type="text" 
                       name="icon" 
                       id="icon" 
                       class="form-control @error('icon') is-invalid @enderror" 
                       value="{{ old('icon') }}" 
                       placeholder="fa-gift"
                       style="border-radius: 12px; border: 2px solid #e2e8f0; padding: 12px 18px;">
                <small class="text-muted">Font Awesome class, contoh: fa-gift, fa-bell, fa-star</small>
                @error('icon')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="link" class="form-label fw-semibold">
                    <i class="fa-solid fa-link text-primary"></i> Link (Opsional)
                </label>
                <input type="text" 
                       name="link" 
                       id="link" 
                       class="form-control @error('link') is-invalid @enderror" 
                       value="{{ old('link') }}" 
                       placeholder="/customer/orders/create"
                       style="border-radius: 12px; border: 2px solid #e2e8f0; padding: 12px 18px;">
                <small class="text-muted">URL tujuan saat notifikasi diklik</small>
                @error('link')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Preview Section --}}
        <div class="mt-5 p-4" style="background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); border-radius: 16px; border: 2px solid #bae6fd;">
            <div class="d-flex align-items-center mb-3">
                <i class="fa-solid fa-eye text-primary me-2" style="font-size: 1.25rem;"></i>
                <h5 class="mb-0 fw-bold" style="color: #0369a1;">Preview Notifikasi</h5>
            </div>
            
            <div class="notification-preview" style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);">
                <div style="display: flex; gap: 16px; align-items: start;">
                    {{-- Icon --}}
                    <div style="width: 56px; height: 56px; border-radius: 14px; background: linear-gradient(135deg, #005ceb 0%, #0047b3 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem; flex-shrink: 0; box-shadow: 0 4px 12px rgba(0, 92, 235, 0.3);">
                        <i class="fa-solid fa-gift" id="preview-icon"></i>
                    </div>
                    
                    {{-- Content --}}
                    <div style="flex: 1; min-width: 0;">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 8px;">
                            <h6 style="margin: 0; font-weight: 700; font-size: 1.1rem; color: #1e293b;" id="preview-title">Judul Notifikasi</h6>
                            <span style="font-size: 0.75rem; color: #94a3b8; white-space: nowrap; margin-left: 12px;">Baru saja</span>
                        </div>
                        <p style="margin: 0; font-size: 0.95rem; color: #64748b; line-height: 1.6;" id="preview-message">Pesan notifikasi akan muncul di sini...</p>
                        
                        {{-- Type Badge --}}
                        <div class="mt-2">
                            <span class="badge" id="preview-type-badge" style="background: #dbeafe; color: #1e40af; padding: 4px 12px; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">
                                🎁 Promo
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="mt-4 d-flex gap-3 justify-content-end">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-lg" style="border-radius: 12px; padding: 12px 32px;">
                <i class="fa-solid fa-times"></i> Batal
            </a>
            <button type="submit" class="btn btn-primary btn-lg" onclick="return confirm('Yakin ingin mengirim notifikasi ini ke semua pengguna?')" style="border-radius: 12px; padding: 12px 32px; background: linear-gradient(135deg, #005ceb 0%, #0047b3 100%); border: none; box-shadow: 0 4px 12px rgba(0, 92, 235, 0.3);">
                <i class="fa-solid fa-paper-plane"></i> Kirim Notifikasi
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    // Live preview
    const titleInput = document.getElementById('title');
    const messageInput = document.getElementById('message');
    const iconInput = document.getElementById('icon');
    const typeSelect = document.getElementById('type');
    
    const previewTitle = document.getElementById('preview-title');
    const previewMessage = document.getElementById('preview-message');
    const previewIcon = document.getElementById('preview-icon');
    const previewTypeBadge = document.getElementById('preview-type-badge');
    
    // Title preview
    titleInput.addEventListener('input', function() {
        previewTitle.textContent = this.value || 'Judul Notifikasi';
    });
    
    // Message preview
    messageInput.addEventListener('input', function() {
        previewMessage.textContent = this.value || 'Pesan notifikasi akan muncul di sini...';
    });
    
    // Icon preview
    iconInput.addEventListener('input', function() {
        const iconClass = this.value || 'fa-gift';
        previewIcon.className = 'fa-solid ' + iconClass;
    });
    
    // Type badge preview
    typeSelect.addEventListener('change', function() {
        if (this.value === 'promo') {
            previewTypeBadge.innerHTML = '🎁 Promo';
            previewTypeBadge.style.background = '#dbeafe';
            previewTypeBadge.style.color = '#1e40af';
        } else {
            previewTypeBadge.innerHTML = '⚙️ System';
            previewTypeBadge.style.background = '#f3f4f6';
            previewTypeBadge.style.color = '#4b5563';
        }
    });
    
    // Form validation
    document.getElementById('notificationForm').addEventListener('submit', function(e) {
        const title = titleInput.value.trim();
        const message = messageInput.value.trim();
        
        if (!title || !message) {
            e.preventDefault();
            alert('Judul dan Pesan harus diisi!');
            return false;
        }
        
        if (message.length > 1000) {
            e.preventDefault();
            alert('Pesan terlalu panjang! Maksimal 1000 karakter.');
            return false;
        }
    });
</script>
@endpush
@endsection
