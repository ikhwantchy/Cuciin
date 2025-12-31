@extends('layouts.customer')

@section('page-title', 'Edit Profil')

@push('styles')
<style>
    body {
        background: #f8f9fa;
    }

    .container-fluid {
        padding: 0 !important;
        background: #f8f9fa;
    }

    .edit-profile-container {
        max-width: 600px;
        margin: 0 auto;
        padding: 0;
        min-height: 100vh;
        background: #f8f9fa;
    }

    /* Header */
    .edit-header {
        background: white;
        padding: 1rem;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .back-button {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #f0f0f0;
        color: #1a1a1a;
        text-decoration: none;
        font-size: 1rem;
    }

    .edit-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1a1a1a;
        margin: 0;
    }

    /* Photo Section */
    .photo-section {
        background: white;
        padding: 1.5rem 1rem;
        margin-bottom: 0.75rem;
        text-align: center;
    }

    .photo-wrapper {
        position: relative;
        display: inline-block;
        margin-bottom: 1rem;
    }

    .profile-photo {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #e0e0e0;
    }

    .photo-placeholder {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: #e3f2fd;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        color: #005ceb;
        border: 3px solid #e0e0e0;
    }

    .camera-btn {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #005ceb;
        color: white;
        border: 2px solid white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 0.875rem;
    }

    .photo-actions {
        display: flex;
        gap: 0.5rem;
        justify-content: center;
        margin-top: 0.75rem;
    }

    .btn-photo {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        border: none;
    }

    .btn-upload {
        background: #005ceb;
        color: white;
    }

    .btn-delete {
        background: white;
        color: #ef4444;
        border: 1.5px solid #ef4444;
    }

    /* Form Section */
    .form-section {
        background: white;
        border-radius: 12px;
        padding: 1rem;
        margin: 0 1rem 0.75rem 1rem;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-group:last-child {
        margin-bottom: 0;
    }

    .form-label {
        display: block;
        font-size: 0.875rem;
        font-weight: 500;
        color: #1a1a1a;
        margin-bottom: 0.5rem;
    }

    .form-control {
        width: 100%;
        padding: 0.75rem;
        border: 1.5px solid #e0e0e0;
        border-radius: 8px;
        font-size: 0.9375rem;
        color: #1a1a1a;
        transition: all 0.2s;
    }

    .form-control:focus {
        outline: none;
        border-color: #005ceb;
        box-shadow: 0 0 0 3px rgba(0, 92, 235, 0.1);
    }

    .btn-submit {
        width: 100%;
        padding: 0.875rem;
        background: #005ceb;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 0.9375rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        margin-top: 1rem;
    }

    .btn-submit:hover {
        background: #0047b3;
    }

    .alert {
        padding: 0.75rem 1rem;
        border-radius: 8px;
        margin: 0 1rem 0.75rem 1rem;
        font-size: 0.875rem;
    }

    .alert-success {
        background: #d1fae5;
        color: #00aa13;
        border: 1px solid #00aa13;
    }

    .alert-danger {
        background: #fee2e2;
        color: #ef4444;
        border: 1px solid #ef4444;
    }

    #photo_input {
        display: none;
    }
</style>
@endpush

@section('content')
<div class="edit-profile-container">
    <!-- Header -->
    <div class="edit-header">
        <a href="{{ route('customer.profile.edit') }}" class="back-button">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="edit-title">Edit Profil</h1>
    </div>

    <!-- Messages -->
    @if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i> 
        @foreach($errors->all() as $error)
            {{ $error }}<br>
        @endforeach
    </div>
    @endif

    <!-- Photo Section -->
    <div class="photo-section">
        <form action="{{ route('customer.profile.update') }}" method="POST" enctype="multipart/form-data" id="photo_form">
            @csrf
            @method('PUT')
            
            <div class="photo-wrapper">
                @if($user->profile_photo)
                    <img src="{{ asset('storage/' . $user->profile_photo) }}?t={{ time() }}" alt="Profile" class="profile-photo" id="photo_preview">
                @else
                    <div class="photo-placeholder" id="photo_preview">
                        <i class="fas fa-user"></i>
                    </div>
                @endif
                <label for="photo_input" class="camera-btn">
                    <i class="fas fa-camera"></i>
                </label>
            </div>
            
            <input type="file" id="photo_input" name="profile_photo" accept="image/jpeg,image/png,image/jpg">
            
            <div class="photo-actions" id="photo_actions" style="display: none;">
                <button type="submit" class="btn-photo btn-upload">
                    <i class="fas fa-upload"></i> Upload
                </button>
                @if($user->profile_photo)
                <button type="button" class="btn-photo btn-delete" onclick="deletePhoto()">
                    <i class="fas fa-trash"></i> Hapus
                </button>
                @endif
            </div>
        </form>
    </div>

    <!-- Edit Form -->
    <form action="{{ route('customer.profile.update') }}" method="POST" class="form-section">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="form-group">
            <label class="form-label">Nomor HP</label>
            <input type="tel" name="phone" class="form-control" value="{{ old('phone', $customer->phone ?? '') }}" required>
        </div>

        <div class="form-group">
            <label class="form-label">Alamat</label>
            <textarea name="address" class="form-control" rows="3">{{ old('address', $customer->address ?? '') }}</textarea>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fas fa-save"></i> Simpan Perubahan
        </button>
    </form>
</div>

<script>
document.getElementById('photo_input').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('photo_preview').innerHTML = '<img src="' + e.target.result + '" alt="Profile" class="profile-photo">';
        }
        reader.readAsDataURL(file);
        document.getElementById('photo_actions').style.display = 'flex';
    }
});

function deletePhoto() {
    if (confirm('Hapus foto profil?')) {
        fetch('{{ route('customer.profile.delete-photo') }}', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            location.reload();
        })
        .catch(error => {
            alert('Gagal menghapus foto');
        });
    }
}
</script>
@endsection
