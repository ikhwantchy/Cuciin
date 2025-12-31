@extends('layouts.admin')

@section('page-title', 'Tambah Pelanggan Baru')

@section('content')
<div class="container-fluid px-4 py-4">
    
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Tambah Pelanggan Baru</h4>
            <p class="text-muted mb-0 small">Daftarkan pelanggan baru</p>
        </div>
        <a href="{{ route('admin.customers.index') }}" class="btn btn-light px-4">
            <i class="fa-solid fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <form action="{{ route('admin.customers.store') }}" method="POST">
        @csrf
        
        {{-- Main Card --}}
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            {{-- Blue Header --}}
            <div class="card-header border-0 p-4" style="background-color: #005ceb;">
                <div class="d-flex align-items-center text-white">
                    <div class="rounded-circle bg-white bg-opacity-25 p-3 me-3">
                        <i class="fa-solid fa-user-plus fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Pelanggan Baru</h5>
                        <p class="mb-0 small opacity-90">Daftarkan pelanggan baru</p>
                    </div>
                </div>
            </div>

            {{-- White Body --}}
            <div class="card-body p-4 bg-white">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted">NAMA PELANGGAN *</label>
                        <input 
                            type="text" 
                            name="name" 
                            class="form-control @error('name') is-invalid @enderror" 
                            value="{{ old('name') }}"
                            placeholder="Contoh: Budi Santoso"
                            required
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted">NOMOR HP *</label>
                        <input 
                            type="text" 
                            name="phone" 
                            class="form-control @error('phone') is-invalid @enderror" 
                            value="{{ old('phone') }}"
                            placeholder="Contoh: 081234567890"
                            required
                        >
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted">EMAIL</label>
                        <input 
                            type="email" 
                            name="email" 
                            class="form-control @error('email') is-invalid @enderror" 
                            value="{{ old('email') }}"
                            placeholder="Contoh: budi@email.com"
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Opsional, tapi disarankan untuk komunikasi</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted">STATUS</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Non-Aktif</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold small text-muted">ALAMAT</label>
                        <textarea 
                            name="address" 
                            rows="3" 
                            class="form-control @error('address') is-invalid @enderror" 
                            placeholder="Alamat lengkap pelanggan..."
                        >{{ old('address') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-light px-4">
                        <i class="fa-solid fa-times me-2"></i>Batal
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fa-solid fa-save me-2"></i>Simpan Pelanggan
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
