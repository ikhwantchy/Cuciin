@extends('layouts.admin')

@section('page-title', 'Edit Layanan')

@section('content')
<div class="page-wrapper">
    {{-- Header Card --}}
    <div class="page-header-card">
        <div class="page-header-left">
            <div class="page-title-with-icon">
                <i class="fa-solid fa-edit page-title-icon"></i>
                <div>
                    <h1 class="page-title">Edit Layanan</h1>
                    <p class="page-subtitle">Perbarui data layanan {{ $service->name }}</p>
                </div>
            </div>
        </div>
        <div class="page-header-right">
            <a href="{{ route('admin.services.index') }}" class="btn-secondary-action">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="page-card">
        <form action="{{ route('admin.services.update', $service) }}" method="POST" class="form-layout">
            @csrf
            @method('PUT')

            <div class="form-section">
                <h3 class="form-section-title">Informasi Layanan</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="name" class="form-label required">Nama Layanan</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $service->name) }}" class="form-input @error('name') is-invalid @enderror" placeholder="Contoh: Deepclean" required>
                        @error('name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="type" class="form-label required">Jenis Layanan</label>
                        <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                            <option value="">Pilih Jenis</option>
                            <option value="kg" {{ old('type', $service->type) == 'kg' ? 'selected' : '' }}>Per Kilogram</option>
                            <option value="piece" {{ old('type', $service->type) == 'piece' ? 'selected' : '' }}>Per pasang / tas / paket</option>
                            <option value="both" {{ old('type', $service->type) == 'both' ? 'selected' : '' }}>Paket (Kg & Pcs)</option>
                        </select>
                        @error('type')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="price_per_kg" class="form-label">Harga per Kilogram</label>
                        <input type="number" name="price_per_kg" id="price_per_kg" value="{{ old('price_per_kg', $service->price_per_kg) }}" class="form-input @error('price_per_kg') is-invalid @enderror" placeholder="Contoh: 5000" min="0" step="100">
                        @error('price_per_kg')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                        <small class="form-hint">Kosongkan jika tidak menggunakan harga per kg</small>
                    </div>

                    <div class="form-group">
                        <label for="price_per_piece" class="form-label">Harga per pasang / tas / paket</label>
                        <input type="number" name="price_per_piece" id="price_per_piece" value="{{ old('price_per_piece', $service->price_per_piece) }}" class="form-input @error('price_per_piece') is-invalid @enderror" placeholder="Contoh: 3000" min="0" step="100">
                        @error('price_per_piece')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                        <small class="form-hint">Kosongkan jika tidak menggunakan harga satuan</small>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="estimated_time" class="form-label required">Estimasi Waktu</label>
                        <input type="number" name="estimated_time" id="estimated_time" value="{{ old('estimated_time', $service->estimated_time ?? $service->estimated_hours ?? 24) }}" class="form-input @error('estimated_time') is-invalid @enderror" placeholder="Contoh: 24" min="1" required>
                        @error('estimated_time')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                        <small class="form-hint">Berapa lama estimasi pengerjaan layanan ini</small>
                    </div>

                    <div class="form-group">
                        <label for="estimated_unit" class="form-label required">Satuan Waktu</label>
                        <select name="estimated_unit" id="estimated_unit" class="form-select @error('estimated_unit') is-invalid @enderror" required>
                            <option value="hours" {{ old('estimated_unit', $service->estimated_unit ?? 'hours') == 'hours' ? 'selected' : '' }}>Jam</option>
                            <option value="days" {{ old('estimated_unit', $service->estimated_unit) == 'days' ? 'selected' : '' }}>Hari</option>
                        </select>
                        @error('estimated_unit')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                        <small class="form-hint">Pilih satuan waktu (Jam atau Hari)</small>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="status" class="form-label required">Status Layanan</label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="active" {{ old('status', $service->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ old('status', $service->status) == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('status')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        {{-- Empty space for alignment --}}
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="category" class="form-label">Kategori</label>
                        <input type="text" name="category" id="category" list="categoryList" value="{{ old('category', $service->category) }}" class="form-input" maxlength="50" placeholder="Sepatu">
                        <datalist id="categoryList">
                            @foreach(['Sepatu', 'Paket', 'Express', 'Sepatu lain', 'Tas'] as $category)<option value="{{ $category }}">@endforeach
                        </datalist>
                        <small class="form-hint">Layanan dikelompokkan menurut kategori di beranda dan form pesan</small>
                    </div>
                    <div class="form-group">
                        <label for="estimate_label" class="form-label">Teks Estimasi</label>
                        <input type="text" name="estimate_label" id="estimate_label" value="{{ old('estimate_label', $service->estimate_label) }}" class="form-input" maxlength="50" placeholder="2-3 hari">
                        <small class="form-hint">Yang dibaca pelanggan. Kosongkan untuk memakai estimasi di atas</small>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="sort_order" class="form-label">Urutan Tampil</label>
                        <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $service->sort_order) }}" class="form-input" min="0" max="9999">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="price_from">Harga "mulai dari"</label>
                        <div class="form-check">
                            <input type="checkbox" name="price_from" id="price_from" value="1" class="form-check-input" @checked(old('_token') ? old('price_from') : $service->price_from)>
                            <label class="form-check-label" for="price_from">Harga akhir dipastikan admin setelah barang dicek</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3 class="form-section-title">Deskripsi (Opsional)</h3>
                
                <div class="form-group">
                    <label for="description" class="form-label">Deskripsi Layanan</label>
                    <textarea name="description" id="description" rows="4" class="form-textarea @error('description') is-invalid @enderror" placeholder="Jelaskan detail layanan ini...">{{ old('description', $service->description) }}</textarea>
                    @error('description')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.services.index') }}" class="btn-secondary-action">
                    <i class="fa-solid fa-times"></i>
                    <span>Batal</span>
                </a>
                <button type="submit" class="btn-primary-action">
                    <i class="fa-solid fa-save"></i>
                    <span>Perbarui Layanan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
