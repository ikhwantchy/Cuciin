<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#064e3b">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <title>@yield('title', 'Dosbros - Cuci Sepatu & Tas')</title>
    <meta name="description" content="@yield('description', 'Cuci, repaint, dan reparasi sepatu serta tas di Tangerang Selatan. Bisa dijemput dan diantar.')">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/brand.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/public.css') }}">

    @yield('styles')
    @stack('styles')
</head>
<body>
    @php $site = \App\Models\SiteSetting::values(); @endphp

    <nav class="navbar navbar-expand-lg navbar-dark site-nav">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/logo-dosbros.png') }}" alt="Dosbros Shoes" width="87" height="60">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#layanan">Layanan & Harga</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('track-order') }}">Lacak Pesanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#kontak">Kontak</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-outline-light">Akun Saya</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light">Masuk</a>
                    @endauth
                    <a href="{{ route('order.form') }}" class="btn btn-light fw-semibold">Pesan</a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container d-flex flex-column flex-md-row justify-content-between gap-3">
            <div>
                <strong>Dosbros Shoes</strong><br>
                {{ $site['address'] }}<br>
                {{ $site['hours'] }}
            </div>
            <div class="text-md-end">
                <a href="{{ \App\Models\SiteSetting::whatsappUrl() }}" target="_blank" rel="noopener">WhatsApp {{ $site['whatsapp'] }}</a><br>
                <a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a><br>
                &copy; {{ date('Y') }} Dosbros
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
    @stack('scripts')
</body>
</html>
