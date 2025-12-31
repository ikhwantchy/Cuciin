@extends('layouts.admin')

@section('content')
<div class="admin-header">
    <div>
        <a href="{{ route('admin.promo-banners.index') }}" class="btn btn-secondary mb-2">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <h1>Edit Banner Promo</h1>
    </div>
</div>

<div class="admin-card">
    <form action="{{ route('admin.promo-banners.update', $promoBanner) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="title" class="form-label">Judul Banner (Opsional)</label>
            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                   value="{{ old('title', $promoBanner->title) }}">
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea name="description" id="description" rows="3" 
                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $promoBanner->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="image" class="form-label">Gambar Banner (Max 2MB)</label>
            
            <!-- Current Image -->
            <div class="mb-2">
                <p class="text-muted mb-1">Gambar saat ini:</p>
                <img src="{{ $promoBanner->image_url }}" alt="{{ $promoBanner->title }}" 
                     style="max-width: 300px; border-radius: 8px; border: 2px solid #e5e7eb;">
            </div>
            
            <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" 
                   accept="image/jpeg,image/png,image/jpg,image/webp">
            <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar. Format: JPEG, PNG, JPG, WebP. Max 2MB</small>
            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            
            <!-- New Image Preview -->
            <div id="imagePreview" class="mt-2" style="display: none;">
                <p class="text-muted mb-1">Preview gambar baru:</p>
                <img id="preview" src="" alt="Preview" style="max-width: 300px; border-radius: 8px;">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="cta_text" class="form-label">Teks Tombol CTA</label>
                    <input type="text" name="cta_text" id="cta_text" class="form-control @error('cta_text') is-invalid @enderror" 
                           value="{{ old('cta_text', $promoBanner->cta_text) }}" placeholder="Contoh: Pesan Sekarang">
                    @error('cta_text')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="cta_link" class="form-label">Link CTA</label>
                    <input type="text" name="cta_link" id="cta_link" class="form-control @error('cta_link') is-invalid @enderror" 
                           value="{{ old('cta_link', $promoBanner->cta_link) }}" placeholder="/customer/orders/create">
                    @error('cta_link')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="sort_order" class="form-label">Urutan Tampil</label>
                    <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror" 
                           value="{{ old('sort_order', $promoBanner->sort_order) }}" min="0">
                    <small class="text-muted">Angka lebih kecil akan tampil lebih dulu</small>
                    @error('sort_order')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <div class="form-check">
                        <input type="checkbox" name="is_active" id="is_active" class="form-check-input" 
                               value="1" {{ old('is_active', $promoBanner->is_active) ? 'checked' : '' }}>
                        <label for="is_active" class="form-check-label">Aktif</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-group mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update Banner
            </button>
            <a href="{{ route('admin.promo-banners.index') }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>

<script>
    // Image preview
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview').src = e.target.result;
                document.getElementById('imagePreview').style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
