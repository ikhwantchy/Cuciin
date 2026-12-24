<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <title>Dosbros - Nyuci Jadi Semudah Upload Instastory</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', Inter;
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: #047857;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .logo {
            height: 45px;
            width: auto;
        }

        .nav-buttons {
            display: flex;
            gap: 1rem;
        }

        .btn {
            padding: 0.625rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9375rem;
            cursor: pointer;
            text-decoration: none;
            border: none;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-outline {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-outline:hover {
            background: white;
            color: #047857;
        }

        .btn-primary {
            background: white;
            color: #047857;
        }

        .btn-primary:hover {
            background: #f0f0f0;
        }

        /* Hero Section */
        .hero-section {
            position: relative;
            height: 100vh;
            min-height: 600px;
            /* Background image: hero-background.jpg di folder public/images/ */
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                        url('/images/hero-background.jpg') center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 2rem;
        }

        .hero-content {
            max-width: 900px;
            margin-top: 80px;
        }

        .hero-title {
            font-size: clamp(2.5rem, 6vw, 4rem);
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            text-shadow: 0 2px 20px rgba(0, 0, 0, 0.3);
        }

        .hero-subtitle {
            font-size: clamp(1rem, 2vw, 1.25rem);
            line-height: 1.6;
            margin-bottom: 2.5rem;
            opacity: 0.95;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .hero-button {
            display: inline-block;
            padding: 1rem 2.5rem;
            background: #047857;
            color: white;
            font-size: 1.125rem;
            font-weight: 700;
            border-radius: 12px;
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(4, 120, 87, 0.4);
            transition: all 0.3s ease;
        }

        .hero-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(4, 120, 87, 0.5);
            background: #064e3b;
        }

        /* Tracking Section */
        .tracking-section {
            position: relative;
            padding: 0 0 4rem 0;
            background: #047857;
            /* Background biru tetap di posisi normal */
            margin-top: 0;
        }

        .tracking-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .tracking-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 24px;
            padding: 2.5rem 3rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            /* Ubah nilai translateY untuk naik/turun card saja */
            /* Nilai negatif = naik, positif = turun */
            /* Contoh: translateY(-100px) = naik 100px */
            transform: translateY(-120px);
        }

        .tracking-title {
            font-size: 2rem;
            font-weight: 800;
            color: white;
            margin-bottom: 0.75rem;
            text-align: center;
        }

        .tracking-subtitle {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 2rem;
            text-align: center;
        }

        .tracking-form {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .tracking-input {
            flex: 1;
            padding: 1rem 1.5rem;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            background: white;
            transition: all 0.3s ease;
        }

        .tracking-input:focus {
            outline: none;
            box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.3);
        }

        .tracking-input::placeholder {
            color: #000000ff;
        }

        .tracking-button {
            padding: 1rem 2rem;
            background: #047857;
            color: #ffffffff;
            border: 2px solid #ffffffff;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .tracking-button:hover {
            background: #064e3b;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(4, 120, 87, 0.4);
        }

        /* Chat Card */
        .chat-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 24px;
            padding: 2.5rem 3rem;
            text-align: center;
            color: white;
            margin-top: 2rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .chat-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.25);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
        }

        .chat-title {
            font-size: 1.75rem;
            font-weight: 800;
            margin-bottom: 0.75rem;
            color: white;
        }

        .chat-subtitle {
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 2rem;
            color: rgba(255, 255, 255, 0.9);
        }

        .chat-button {
            display: inline-block;
            padding: 1rem 2.5rem;
            background: white;
            color: #047857;
            font-size: 1.125rem;
            font-weight: 700;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .chat-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
            background: #f8f9fa;
        }

        /* Mobile: Adjust hero background position */
        @media (max-width: 768px) {
            .hero-section {
                /* Geser background ke kanan pada mobile */
                /* Ubah nilai 60% untuk mengatur posisi horizontal (0% = kiri, 100% = kanan) */
                /* Ubah nilai 50% untuk mengatur posisi vertikal (0% = atas, 100% = bawah) */
                background-position: 35% 25%;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                padding: 1rem;
            }

            .logo {
                height: 35px;
            }

            .nav-buttons {
                gap: 0.5rem;
            }

            .btn {
                padding: 0.5rem 1rem;
                font-size: 0.875rem;
            }

            .hero-section {
                height: auto;
                min-height: 100vh;
                padding: 6rem 1.5rem 2rem;
            }

            .tracking-section {
                margin-top: 0;
            }

            .tracking-card {
                padding: 2rem 1.5rem;
                /* Override transform untuk mobile - jangan terlalu naik */
                transform: translateY(-50px);
            }

            .tracking-title {
                font-size: 1.5rem;
            }

            .tracking-subtitle {
                font-size: 0.9375rem;
            }

            .tracking-form {
                flex-direction: column;
            }

            .tracking-button {
                width: 100%;
            }

            .chat-card {
                padding: 2rem 1.5rem;
                margin-top: 1.5rem;
            }

            .chat-icon {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }

            .chat-title {
                font-size: 1.5rem;
            }

            .chat-subtitle {
                font-size: 0.9375rem;
            }

            .chat-button {
                width: 100%;
                padding: 0.875rem 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <a href="/">
            <img src="{{ asset('images/logo-dosbros.png') }}" alt="Dosbros" class="logo">
        </a>
        <div class="nav-buttons">
            @auth
                @php
                    $dashboardRoute = match(auth()->user()->role) {
                        'admin', 'owner' => route('admin.dashboard'),
                        'employee' => route('employee.dashboard'),
                        'customer' => route('customer.dashboard'),
                        default => url('/'),
                    };
                @endphp
                <a href="{{ $dashboardRoute }}" class="btn btn-primary">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
            @endauth
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title">Nyuci Jadi Semudah Upload Instastory</h1>
            <p class="hero-subtitle">
                Layanan laundry profesional dengan teknologi modern.
            </p>
            @auth
                @php
                    $startRoute = match(auth()->user()->role) {
                        'admin', 'owner' => route('admin.dashboard'),
                        'employee' => route('employee.dashboard'),
                        'customer' => route('customer.dashboard'),
                        default => url('/'),
                    };
                @endphp
                <a href="{{ $startRoute }}" class="hero-button">
                    Mulai Sekarang
                </a>
            @else
                <a href="{{ route('register') }}" class="hero-button">
                    Mulai Sekarang
                </a>
            @endauth
        </div>
    </section>

    <!-- Tracking Section -->
    <section class="tracking-section">
        <div class="tracking-container">
            <!-- Track Order Card -->
            <div class="tracking-card">
                <h2 class="tracking-title">Lacak Pesanan Anda</h2>
                <p class="tracking-subtitle">
                    Masukkan kode pesanan untuk melacak status sepatu Anda secara real-time
                </p>
                <form action="{{ route('track-order.search') }}" method="POST" class="tracking-form">
                    @csrf
                    <input 
                        type="text" 
                        name="order_code" 
                        class="tracking-input" 
                        placeholder="Contoh: ORD-2024-001" 
                        required
                    >
                    <button type="submit" class="tracking-button">
                        <i class="fas fa-search me-2"></i>Lacak Sekarang
                    </button>
                </form>
            </div>

            <!-- Chat Card -->
            <div class="chat-card">
                <div class="chat-icon">
                    <i class="fas fa-comments"></i>
                </div>
                <h3 class="chat-title">Butuh Bantuan?</h3>
                <p class="chat-subtitle">
                    Chat langsung dengan admin kami untuk konsultasi atau pertanyaan seputar layanan
                </p>
                <a href="{{ route('guest-chat') }}" class="chat-button">
                    <i class="fas fa-comments me-2"></i>Chat dengan Admin
                </a>
            </div>
        </div>
    </section>

    <script>
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
