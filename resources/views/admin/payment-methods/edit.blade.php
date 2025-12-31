@extends('layouts.admin')

@section('page-title', 'Edit Metode Pembayaran')

@section('content')
<div class="page-wrapper">
    {{-- Header Card --}}
    <div class="page-header-card">
        <div class="page-header-left">
            <div class="page-title-with-icon">
                <i class="fa-solid fa-edit page-title-icon"></i>
                <div>
                    <h1 class="page-title">Edit Metode Pembayaran</h1>
                    <p class="page-subtitle">Perbarui data metode pembayaran {{ $paymentMethod->name }}</p>
                </div>
            </div>
        </div>
        <div class="page-header-right">
            <a href="{{ route('admin.payment-methods.index') }}" class="btn-secondary-action">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="page-card">
        <form action="{{ route('admin.payment-methods.update', $paymentMethod) }}" method="POST" enctype="multipart/form-data" class="form-layout">
            @csrf
            @method('PUT')

            <div class="form-section">
                <h3 class="form-section-title">Informasi Dasar</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="name" class="form-label required">Nama Metode</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $paymentMethod->name) }}" class="form-input @error('name') is-invalid @enderror" placeholder="Contoh: Transfer BCA" required>
                        @error('name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                        <small class="form-hint">Nama yang akan ditampilkan ke pelanggan</small>
                    </div>

                    <div class="form-group">
                        <label for="type" class="form-label required">Tipe Pembayaran</label>
                        <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                            <option value="">Pilih Tipe</option>
                            <option value="transfer" {{ old('type', $paymentMethod->type) == 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                            <option value="qris" {{ old('type', $paymentMethod->type) == 'qris' ? 'selected' : '' }}>QRIS</option>
                            <option value="va" {{ old('type', $paymentMethod->type) == 'va' ? 'selected' : '' }}>Virtual Account</option>
                            <option value="ewallet" {{ old('type', $paymentMethod->type) == 'ewallet' ? 'selected' : '' }}>E-Wallet</option>
                            <option value="cash" {{ old('type', $paymentMethod->type) == 'cash' ? 'selected' : '' }}>Cash/Tunai</option>
                        </select>
                        @error('type')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="provider" class="form-label">Provider/Bank</label>
                        <input type="text" name="provider" id="provider" value="{{ old('provider', $paymentMethod->provider) }}" class="form-input @error('provider') is-invalid @enderror" placeholder="Contoh: BCA, Mandiri, GoPay">
                        @error('provider')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                        <small class="form-hint">Nama bank atau penyedia layanan</small>
                    </div>

                    <div class="form-group">
                        <label for="account_number" class="form-label">Nomor Akun/Rekening</label>
                        <input type="text" name="account_number" id="account_number" value="{{ old('account_number', $paymentMethod->account_number) }}" class="form-input @error('account_number') is-invalid @enderror" placeholder="Contoh: 1234567890">
                        @error('account_number')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                        <small class="form-hint">Nomor rekening, VA, atau nomor HP</small>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="account_name" class="form-label">Atas Nama</label>
                        <input type="text" name="account_name" id="account_name" value="{{ old('account_name', $paymentMethod->account_name) }}" class="form-input @error('account_name') is-invalid @enderror" placeholder="Contoh: Laundry Sejahtera">
                        @error('account_name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                        <small class="form-hint">Nama pemilik rekening/akun</small>
                    </div>

                    <div class="form-group">
                        <label for="logo" class="form-label">Logo/Icon</label>
                        
                        {{-- Preview Logo Existing --}}
                        @if($paymentMethod->logo_path)
                            <div style="margin-bottom: 0.75rem;">
                                <img src="{{ $paymentMethod->logo_url }}" alt="{{ $paymentMethod->name }}" style="width: 80px; height: 80px; object-fit: contain; border: 1px solid #E5E7EB; border-radius: 8px; padding: 8px; background: #F9FAFB;">
                                <p style="font-size: 0.75rem; color: #6B7280; margin-top: 0.25rem;">Logo saat ini</p>
                            </div>
                        @endif
                        
                        <input type="file" name="logo" id="logo" class="form-input @error('logo') is-invalid @enderror" accept="image/*">
                        @error('logo')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                        <small class="form-hint">Format: JPG, PNG, SVG. Maksimal 2MB. Kosongkan jika tidak ingin mengubah logo.</small>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="sort_order" class="form-label">Urutan Tampilan</label>
                        <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $paymentMethod->sort_order) }}" class="form-input @error('sort_order') is-invalid @enderror" min="0" placeholder="0">
                        @error('sort_order')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                        <small class="form-hint">Urutan tampilan (0 = paling atas)</small>
                    </div>

                    <div class="form-group">
                        <label for="is_active" class="form-label required">Status</label>
                        <select name="is_active" id="is_active" class="form-select @error('is_active') is-invalid @enderror" required>
                            <option value="1" {{ old('is_active', $paymentMethod->is_active) == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('is_active', $paymentMethod->is_active) == '0' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('is_active')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                        <small class="form-hint">Hanya metode aktif yang ditampilkan ke pelanggan</small>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3 class="form-section-title">Instruksi Pembayaran</h3>
                
                <div class="form-group">
                    <label for="instructions" class="form-label">Instruksi untuk Pelanggan</label>
                    <textarea name="instructions" id="instructions" rows="6" class="form-textarea @error('instructions') is-invalid @enderror" placeholder="Contoh:&#10;1. Transfer ke rekening di atas&#10;2. Kirim bukti transfer melalui WhatsApp&#10;3. Tunggu konfirmasi dari admin">{{ old('instructions', $paymentMethod->instructions) }}</textarea>
                    @error('instructions')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                    <small class="form-hint">Instruksi yang akan ditampilkan ke pelanggan setelah memilih metode ini</small>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.payment-methods.index') }}" class="btn-secondary-action">
                    <i class="fa-solid fa-times"></i>
                    <span>Batal</span>
                </a>
                <button type="submit" class="btn-primary-action">
                    <i class="fa-solid fa-save"></i>
                    <span>Perbarui Metode</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
