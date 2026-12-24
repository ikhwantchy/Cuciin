@extends('layouts.admin')

@section('page-title', 'Profil Saya')

@section('content')
<div class="container-fluid px-4 py-4">
    
    {{-- Header --}}
    <div class="mb-4">
        <h4 class="fw-bold text-dark mb-1">Profil Saya</h4>
        <p class="text-muted mb-0 small">Kelola informasi profil dan foto Anda</p>
    </div>

    <div class="row">
        {{-- Profile Photo Card --}}
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 text-center">
                    <h5 class="fw-bold mb-4">Foto Profil</h5>
                    
                    <div class="mb-4">
                        <div class="profile-photo-preview mx-auto mb-3" style="width: 150px; height: 150px; border-radius: 50%; overflow: hidden; border: 4px solid #d1fae5;">
                            @if($user->profile_photo)
                                <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Profile Photo" class="w-100 h-100" style="object-fit: cover;">
                            @else
                                <div class="w-100 h-100 bg-primary d-flex align-items-center justify-content-center">
                                    <i class="fas fa-user fa-4x text-white"></i>
                                </div>
                            @endif
                        </div>
                        <small class="text-muted">JPG, PNG atau GIF (Max. 2MB)</small>
                    </div>

                    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" id="photoForm">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="name" value="{{ $user->name }}">
                        <input type="hidden" name="email" value="{{ $user->email }}">
                        <input type="hidden" name="phone" value="{{ $user->phone }}">
                        <input type="hidden" name="address" value="{{ $user->address }}">
                        <input type="file" name="profile_photo" id="profilePhotoInput" class="d-none" accept="image/*">
                        <button type="button" class="btn btn-primary w-100 mb-2" onclick="document.getElementById('profilePhotoInput').click()">
                            <i class="fas fa-upload me-2"></i>Upload Foto Baru
                        </button>
                    </form>

                    @if($user->profile_photo)
                    <form action="{{ route('admin.profile.delete-photo') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100" onclick="return confirm('Hapus foto profil?')">
                            <i class="fas fa-trash me-2"></i>Hapus Foto
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>

        {{-- Profile Info Card --}}
        <div class="col-md-8 mb-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Informasi Profil</h5>

                    <form action="{{ route('admin.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">No. Telepon</label>
                                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Role</label>
                                <input type="text" class="form-control" value="{{ ucfirst($user->role) }}" disabled>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold small">Alamat</label>
                                <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="3">{{ old('address', $user->address) }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <hr class="my-4">

                        <h6 class="fw-bold mb-3">Ubah Password (Opsional)</h6>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">Password Saat Ini</label>
                                <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror">
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">Password Baru</label>
                                <input type="password" name="new_password" class="form-control @error('new_password') is-invalid @enderror">
                                @error('new_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold small">Konfirmasi Password Baru</label>
                                <input type="password" name="new_password_confirmation" class="form-control">
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Auto submit when file is selected
document.getElementById('profilePhotoInput').addEventListener('change', function() {
    if (this.files && this.files[0]) {
        // Preview image
        const reader = new FileReader();
        reader.onload = function(e) {
            document.querySelector('.profile-photo-preview').innerHTML = 
                '<img src="' + e.target.result + '" alt="Preview" class="w-100 h-100" style="object-fit: cover;">';
        };
        reader.readAsDataURL(this.files[0]);
        
        // Submit form
        document.getElementById('photoForm').submit();
    }
});
</script>
@endpush
@endsection
