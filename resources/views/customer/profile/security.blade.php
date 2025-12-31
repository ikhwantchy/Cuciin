@extends('layouts.customer')

@section('page-title', 'Keamanan Akun')

@push('styles')
<style>
    body {
        background: #f8f9fa;
    }

    .container-fluid {
        padding: 0 !important;
        background: #f8f9fa;
    }

    .security-container {
        max-width: 600px;
        margin: 0 auto;
        padding: 0;
        min-height: 100vh;
        background: #f8f9fa;
    }

    /* Header */
    .security-header {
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

    .security-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1a1a1a;
        margin: 0;
    }

    /* Form Section */
    .form-section {
        background: white;
        border-radius: 12px;
        padding: 1rem;
        margin: 0 1rem 0.75rem 1rem;
    }

    .section-title {
        font-size: 0.9375rem;
        font-weight: 600;
        color: #1a1a1a;
        margin: 0 0 1rem 0;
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

    .password-input-wrapper {
        position: relative;
    }

    .form-control {
        width: 100%;
        padding: 0.75rem;
        padding-right: 3rem;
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

    .toggle-password {
        position: absolute;
        right: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #757575;
        cursor: pointer;
        font-size: 1rem;
        padding: 0.5rem;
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

    .password-hint {
        font-size: 0.75rem;
        color: #757575;
        margin-top: 0.25rem;
    }

    .info-box {
        background: #e3f2fd;
        border-left: 3px solid #005ceb;
        padding: 0.75rem;
        border-radius: 8px;
        margin-bottom: 1rem;
    }

    .info-box-title {
        font-size: 0.875rem;
        font-weight: 600;
        color: #005ceb;
        margin: 0 0 0.25rem 0;
    }

    .info-box-text {
        font-size: 0.8125rem;
        color: #1a1a1a;
        margin: 0;
        line-height: 1.4;
    }
</style>
@endpush

@section('content')
<div class="security-container">
    <!-- Header -->
    <div class="security-header">
        <a href="{{ route('customer.profile.edit') }}" class="back-button">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="security-title">Keamanan Akun</h1>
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

    <!-- Info Box -->
    <div style="padding: 0 1rem;">
        <div class="info-box">
            <div class="info-box-title">
                <i class="fas fa-info-circle"></i> Tips Keamanan
            </div>
            <div class="info-box-text">
                Gunakan password yang kuat dengan kombinasi huruf besar, huruf kecil, angka, dan simbol. Minimal 8 karakter.
            </div>
        </div>
    </div>

    <!-- Password Change Form -->
    <form action="{{ route('customer.profile.password') }}" method="POST" class="form-section">
        @csrf
        @method('PUT')
        
        <h2 class="section-title">Ubah Password</h2>
        
        <div class="form-group">
            <label class="form-label">Password Lama</label>
            <div class="password-input-wrapper">
                <input type="password" name="current_password" class="form-control" id="current_password" required>
                <button type="button" class="toggle-password" onclick="togglePassword('current_password')">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Password Baru</label>
            <div class="password-input-wrapper">
                <input type="password" name="password" class="form-control" id="new_password" required>
                <button type="button" class="toggle-password" onclick="togglePassword('new_password')">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
            <div class="password-hint">Minimal 8 karakter</div>
        </div>

        <div class="form-group">
            <label class="form-label">Konfirmasi Password Baru</label>
            <div class="password-input-wrapper">
                <input type="password" name="password_confirmation" class="form-control" id="confirm_password" required>
                <button type="button" class="toggle-password" onclick="togglePassword('confirm_password')">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fas fa-key"></i> Ubah Password
        </button>
    </form>
</div>

<script>
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const button = input.nextElementSibling;
    const icon = button.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>
@endsection
