@extends('layouts.admin')

@section('page-title', 'Edit Pelanggan')

@section('content')
<div class="page-wrapper">
    {{-- Header Card --}}
    <div class="page-header-card">
        <div class="page-header-left">
            <div class="page-title-with-icon">
                <i class="fa-solid fa-user-pen page-title-icon"></i>
                <div>
                    <h1 class="page-title">Edit Data Pelanggan</h1>
                    <p class="page-subtitle">{{ $customer->name }}</p>
                </div>
            </div>
        </div>
        <div class="page-header-right">
            <a href="{{ route('admin.customers.index') }}" class="btn-secondary-action">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="page-card">
        <form action="{{ route('admin.customers.update', $customer) }}" method="POST" class="form-layout">
            @csrf
            @method('PUT')

            <div class="form-section">
                <h3 class="form-section-title">Informasi Pelanggan</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="customer_code" class="form-label">Kode Pelanggan</label>
                        <input type="text" id="customer_code" value="{{ $customer->customer_code }}" class="form-input" readonly disabled>
                        <small class="form-hint">Kode pelanggan tidak dapat diubah</small>
                    </div>

                    <div class="form-group">
                        <label for="name" class="form-label required">Nama Pelanggan</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $customer->name) }}" class="form-input @error('name') is-invalid @enderror" placeholder="Contoh: Budi Santoso" required>
                        @error('name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="phone" class="form-label required">Nomor HP</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $customer->phone) }}" class="form-input @error('phone') is-invalid @enderror" placeholder="Contoh: 081234567890" required>
                        @error('phone')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $customer->email) }}" class="form-input @error('email') is-invalid @enderror" placeholder="Contoh: budi@email.com">
                        @error('email')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="status" class="form-label required">Status</label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="active" {{ old('status', $customer->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ old('status', $customer->status) == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('status')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <!-- Empty space for grid alignment -->
                    </div>
                </div>

                <div class="form-group">
                    <label for="address" class="form-label">Alamat</label>
                    <textarea name="address" id="address" rows="3" class="form-textarea @error('address') is-invalid @enderror" placeholder="Alamat lengkap pelanggan...">{{ old('address', $customer->address) }}</textarea>
                    @error('address')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.customers.index') }}" class="btn-secondary-action">
                    <i class="fa-solid fa-times"></i>
                    <span>Batal</span>
                </a>
                <button type="submit" class="btn-primary-action">
                    <i class="fa-solid fa-save"></i>
                    <span>Update Data</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
