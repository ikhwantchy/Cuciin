<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#047857">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <title>@yield('title', 'Customer Dashboard') - Dosbros</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/brand.css') }}">

    <!-- Customer Styles -->
    <link rel="stylesheet" href="{{ asset('css/customer.css') }}">
    
    <!-- Chat Widget CSS -->
    <link rel="stylesheet" href="{{ asset('css/chat-widget.css') }}?v={{ time() }}">
    
    <!-- CRITICAL MOBILE CSS -->
    <style>
        @media (max-width: 768px) {
            /* FORCE HIDE SIDEBAR ON MOBILE */
            .customer-sidebar {
                position: fixed !important;
                left: -100% !important;
                top: 0 !important;
                bottom: 0 !important;
                width: 280px !important;
                z-index: 9999 !important;
                transition: left 0.3s ease !important;
                background: white !important;
                display: block !important;
            }
            
            .customer-sidebar.mobile-open {
                left: 0 !important;
            }
            
            /* FORCE FULL WIDTH CONTENT */
            .customer-main-wrapper {
                margin-left: 0 !important;
                width: 100% !important;
            }
            
            .customer-content {
                padding: 0.75rem !important;
                padding-top: 1rem !important;
                padding-bottom: calc(70px + env(safe-area-inset-bottom)) !important;
            }
            
            /* HIDE DESKTOP TOPBAR */
            .customer-topbar {
                display: none !important;
            }
            
            /* MOBILE HEADER - FIXED AT TOP */
            .mobile-header {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                right: 0 !important;
                z-index: 1000 !important;
            }
            
            /* MOBILE BOTTOM NAV - FIXED AT BOTTOM */
            .mobile-bottom-nav {
                position: fixed !important;
                bottom: 0 !important;
                left: 0 !important;
                right: 0 !important;
                z-index: 1000 !important;
            }
            
            /* SIDEBAR OVERLAY */
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 9998;
            }
            
            .sidebar-overlay.active {
                display: block !important;
            }
            
            /* ADJUST BODY FOR FIXED HEADER/NAV */
            body.customer-body {
                padding-top: 60px !important;
                padding-bottom: 70px !important;
            }
            
            /* FIX ICON SIZES IN BOTTOM NAV */
            .mobile-nav-item i {
                font-size: 1.25rem !important;
            }
            
            .fab-button {
                width: 56px !important;
                height: 56px !important;
            }
            
            .fab-button i {
                font-size: 1.5rem !important;
            }
            
            h1, .page-title {
                font-size: 1.25rem !important;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body class="customer-body">
    
    @auth
        <div class="customer-container">
            <!-- Mobile Header (Mobile Only) -->
            @include('customer.partials.mobile-header')
            
            <!-- Sidebar (Desktop) -->
            @include('customer.partials.sidebar')

            <!-- Main Content Wrapper -->
            <div class="customer-main-wrapper">
                <!-- Topbar (Desktop Only) -->
                @include('customer.partials.topbar')

                <!-- Page Content -->
                <div class="customer-content">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>
            
            <!-- Mobile Bottom Navigation (Mobile Only) -->
            @include('customer.partials.mobile-bottom-nav')
        </div>
    @else
        <!-- Layout for Guests -->
        <div class="customer-container" style="display: block;">
             <header class="customer-header">
                <div class="customer-header-left">
                    <span class="customer-logo">
                        <img src="{{ asset('images/logo-dosbros.png') }}" alt="Dosbros" height="40">
                    </span>
                </div>
                <div class="customer-header-right">
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                </div>
            </header>
            
            <div class="customer-main">
                @yield('content')
            </div>
        </div>
    @endauth

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Mobile Sidebar Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileToggle = document.getElementById('mobileSidebarToggle');
            const sidebar = document.querySelector('.customer-sidebar');
            const overlay = document.getElementById('sidebarOverlay');

            if (mobileToggle && sidebar && overlay) {
                mobileToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    sidebar.classList.toggle('mobile-open');
                    overlay.classList.toggle('active');
                });

                overlay.addEventListener('click', function() {
                    sidebar.classList.remove('mobile-open');
                    overlay.classList.remove('active');
                });
            }
        });
    </script>
    
    <!-- Chat Widget JS -->
    @auth
        @if(auth()->user()->role === 'customer')
            <script src="{{ asset('js/chat-widget.js') }}"></script>
        @endif
    @endauth
    
    {{-- Payment Success Modal --}}
    @include('components.payment-success-modal')
    
    {{-- Auto-show modal if payment success --}}
    @if(session('show_success_modal') && session('payment_data'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const paymentData = @json(session('payment_data'));
            showPaymentSuccessModal({
                orderCode: paymentData.order_code,
                amount: paymentData.amount,
                datetime: paymentData.datetime,
                paymentName: paymentData.payment_name,
                paymentNumber: paymentData.payment_number,
                orderUrl: '{{ url("/customer/orders") }}/' + paymentData.order_id
            });
        });
    </script>
    @endif
    
    @stack('scripts')
</body>
</html>
