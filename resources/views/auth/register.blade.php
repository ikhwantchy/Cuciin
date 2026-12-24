<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <title>Daftar - Dosbros</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/brand.css') }}">
    
    <style>
        /* Auth Page Styles - Inline for reliability */
        :root {
            --primary-color: #047857;
            --primary-dark: #047857;
            --text-dark: #1e293b;
            --text-body: #475569;
            --text-muted: #94a3b8;
            --bg-white: #ffffff;
            --border-color: #e2e8f0;
            --radius-md: 0.75rem;
            --radius-lg: 1rem;
            --radius-xl: 1.5rem;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), 
                        url('/images/hero-background.jpg') center/cover fixed;
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 2rem;
            color: var(--text-body);
        }

        .auth-card {
            background: var(--bg-white);
            border-radius: var(--radius-xl);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 1000px;
            display: flex;
            overflow: hidden;
            min-height: 600px;
        }

        .auth-form-side {
            flex: 1;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: var(--bg-white);
            overflow-y: auto;
            max-height: 90vh;
        }

        .auth-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 2rem;
            color: var(--primary-color);
            font-weight: 800;
            font-size: 1.5rem;
            text-decoration: none;
        }

        .auth-title {
            font-size: 1.875rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .auth-subtitle {
            color: var(--text-body);
            margin-bottom: 2rem;
            font-size: 1rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .form-control, select.form-control, textarea.form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            font-size: 1rem;
            transition: all 0.2s;
            font-family: inherit;
        }

        .form-control:focus, select.form-control:focus, textarea.form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        .btn-primary {
            background: var(--primary-color);
            color: white;
            border: none;
            width: 100%;
            padding: 0.875rem;
            border-radius: var(--radius-md);
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .auth-footer {
            margin-top: 1.5rem;
            text-align: center;
            font-size: 0.95rem;
            color: var(--text-body);
        }

        .auth-footer a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 1rem;
            border-radius: var(--radius-md);
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }

        .alert-danger {
            background: #fef2f2;
            border: 1px solid #fee2e2;
            color: #991b1b;
        }

        .auth-divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 1.5rem 0;
            color: var(--text-muted);
            font-size: 0.875rem;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid var(--border-color);
        }

        .auth-divider span {
            padding: 0 1rem;
        }

        .social-buttons {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .btn-social {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            background: white;
            color: var(--text-dark);
            font-weight: 500;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-social:hover {
            background: #f8fafc;
            border-color: var(--text-muted);
        }

        .auth-visual-side {
            flex: 1;
            background: linear-gradient(135deg, #047857 0%, #064e3b 100%);
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .visual-content {
            position: relative;
            z-index: 2;
            max-width: 400px;
        }

        .visual-icon {
            font-size: 4rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .visual-title {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 1rem;
            line-height: 1.2;
        }

        .visual-text {
            font-size: 1.1rem;
            opacity: 0.9;
            line-height: 1.6;
        }

        .visual-shape {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            z-index: 1;
        }

        .shape-1 {
            width: 300px;
            height: 300px;
            top: -100px;
            right: -100px;
        }

        .shape-2 {
            width: 200px;
            height: 200px;
            bottom: -50px;
            left: -50px;
        }

        @media (max-width: 991px) {
            .auth-card {
                flex-direction: column;
                max-width: 500px;
                min-height: auto;
            }

            .auth-visual-side {
                display: none;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 0.5rem;
                align-items: flex-start;
            }

            .auth-card {
                margin-top: 0;
                border-radius: 1rem;
            }

            .auth-form-side {
                padding: 1.5rem;
            }

            .auth-title {
                font-size: 1.5rem;
            }

            .social-buttons {
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 0;
                min-height: auto;
                align-items: flex-start;
            }

            .auth-card {
                border-radius: 0;
                box-shadow: none;
                min-height: 100vh;
            }

            .auth-form-side {
                padding: 1.5rem 1rem;
                max-height: none;
                overflow-y: visible;
            }

            .auth-brand {
                font-size: 1.25rem;
                margin-bottom: 1rem;
            }

            .auth-title {
                font-size: 1.375rem;
                margin-bottom: 0.5rem;
            }

            .auth-subtitle {
                font-size: 0.875rem;
                margin-bottom: 1.5rem;
            }

            .form-group {
                margin-bottom: 1rem;
            }

            .form-control, select.form-control, textarea.form-control {
                padding: 0.625rem 0.875rem;
                font-size: 0.9375rem;
            }
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <!-- Left Side - Form -->
        <div class="auth-form-side">
            <a href="/" class="auth-brand d-block mb-4">
                <!-- Logo biru untuk register page (background putih) -->
                <img src="{{ asset('images/logo-dosbros.png') }}" alt="Dosbros Logo" style="height: 40px; width: auto;">
            </a>
            
            <h1 class="auth-title">Buat Akun Baru</h1>
           
            
            <!-- Error Alert -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Registrasi Gagal</strong><br>
                    <span class="small">Silakan periksa kembali data yang Anda masukkan.</span>
                    <ul class="mb-0 mt-1 small ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <div class="form-group">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required autofocus placeholder="Nama Anda">
                </div>
                
                <div class="form-group">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com">
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Nomor Telepon</label>
                    <input type="tel" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" required placeholder="08123456789">
                </div>


                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="password" class="form-label">Kata Sandi</label>
                            <input type="password" class="form-control" id="password" name="password" required placeholder="••••••••">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="password_confirmation" class="form-label">Konfirmasi Sandi</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required placeholder="••••••••">
                        </div>
                    </div>
                </div>

                <!-- Hidden field - Registration is customer-only -->
                <input type="hidden" name="role" value="customer">
                
                <button type="submit" class="btn-primary">
                    Daftar Sekarang
                </button>

                <div class="auth-divider">
                    <span>atau daftar dengan</span>
                </div>

                <div class="social-buttons">
                    <button type="button" class="btn-social">
                        <i class="fab fa-google text-danger"></i> Google
                    </button>
                    <button type="button" class="btn-social">
                        <i class="fas fa-phone text-success"></i> No. Telepon
                    </button>
                </div>
                
                <div class="auth-footer">
                    Sudah punya akun? <a href="{{ route('login') }}">Masuk disini</a>
                </div>
            </form>
        </div>
        
        <!-- Right Side - Visual -->
        <div class="auth-visual-side">
            <div class="visual-shape shape-1"></div>
            <div class="visual-shape shape-2"></div>
            
            <div class="visual-content">
                <div class="visual-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h2 class="visual-title">Buat Akun dan Nikmati Kemudahannya</h2>
                <p class="visual-text">
                    Dari penjemputan hingga sepatu bersih, semua bisa dipantau secara real-time.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
