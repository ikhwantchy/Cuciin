<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Laundry Management System">
    <meta name="author" content="Laundry System">
    <title>@yield('title', 'Admin - Laundry Management System')</title>

    {{-- Font Awesome --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Admin Custom Styles --}}
    <link rel="stylesheet" href="{{ asset('build/assets/admin-DG1rFqOU.css') }}">
    
    {{-- CRITICAL MOBILE CSS - INLINE --}}
    <style>
        /* Hide all Bootstrap alert boxes - using modal notifications instead */
        .alert.alert-success,
        .alert.alert-danger,
        .alert.alert-warning,
        .alert.alert-info {
            display: none !important;
        }
        
        /* GLOBAL ADMIN PAGE LAYOUT STANDARDS - Match Content Management */
        .admin-content {
            padding: 24px !important;
        }
        
        /* Page Header Card - Consistent across all pages */
        .page-header-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        
        /* Main Content Card - Consistent spacing */
        .admin-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        
        /* Page Title Styling */
        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }
        
        .page-subtitle {
            font-size: 0.875rem;
            color: #64748b;
            margin: 4px 0 0 0;
        }
        
        /* Ensure consistent button positioning */
        .btn-primary-action {
            padding: 12px 24px;
            border-radius: 12px;
            background: linear-gradient(135deg, #005ceb 0%, #0047b3 100%);
            border: none;
            color: white;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 92, 235, 0.3);
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .btn-primary-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 92, 235, 0.4);
        }
        
        @media (max-width: 768px) {
            /* Sidebar - Hidden by default */
            .admin-sidebar {
                position: fixed !important;
                left: -100% !important;
                top: 0 !important;
                bottom: 0 !important;
                width: 280px !important;
                z-index: 9999 !important;
                transition: left 0.3s ease !important;
            }
            
            .admin-sidebar.mobile-open {
                left: 0 !important;
            }
            
            /* Main content - Full width */
            .admin-main {
                margin-left: 0 !important;
                width: 100% !important;
            }
            
            .admin-content {
                padding: 0.75rem !important;
            }
            
            /* Hamburger button - MUST BE VISIBLE AND CLICKABLE */
            .mobile-sidebar-toggle {
                display: flex !important;
                position: relative !important;
                z-index: 10000 !important;
                width: 40px !important;
                height: 40px !important;
                align-items: center !important;
                justify-content: center !important;
                background: #f3f4f6 !important;
                border: none !important;
                border-radius: 8px !important;
                cursor: pointer !important;
                color: #111827 !important;
                font-size: 1.125rem !important;
                flex-shrink: 0 !important;
                pointer-events: auto !important;
            }
            
            .mobile-sidebar-toggle:active {
                background: #e5e7eb !important;
            }
            
            /* Topbar - ensure it doesn't block button */
            .admin-topbar {
                padding: 0.75rem 1rem !important;
                gap: 0.5rem !important;
                position: relative !important;
                z-index: 999 !important;
            }
            
            .topbar-left {
                gap: 0.5rem !important;
            }
            
            .topbar-title {
                font-size: 1.125rem !important;
            }
            
            .topbar-center {
                display: none !important;
            }
            
            .topbar-right {
                gap: 0.5rem !important;
            }
            
            .topbar-filter-btn {
                display: none !important;
            }
            
            .user-name {
                display: none !important;
            }
            
            .user-avatar {
                width: 32px !important;
                height: 32px !important;
            }
            
            /* Overlay */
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
            
            /* Typography */
            h1, .page-title, .topbar-title {
                font-size: 1.25rem !important;
            }
            
            h2 {
                font-size: 1.125rem !important;
            }
            
            /* Dashboard stats - Single column */
            .dashboard-stats,
            .dashboard-kpi-row {
                grid-template-columns: 1fr !important;
                gap: 0.75rem !important;
            }
            
            .kpi-card {
                padding: 1rem !important;
            }
            
            /* Cards */
            .dashboard-card,
            .admin-card {
                padding: 1rem !important;
                margin-bottom: 1rem !important;
                border-radius: 12px !important;
            }
            
            .dashboard-card-header {
                padding: 1rem !important;
            }
            
            .dashboard-card-body {
                padding: 1rem !important;
            }
            
            /* Tables */
            table {
                font-size: 0.8125rem !important;
                display: block;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            
            /* Buttons */
            .btn {
                padding: 0.625rem 1rem !important;
                font-size: 0.875rem !important;
            }
            
            /* Forms */
            .form-group {
                margin-bottom: 1rem !important;
            }
            
            .form-control {
                font-size: 0.875rem !important;
            }
            
            /* Charts */
            .chart-container {
                height: 250px !important;
            }
        }
        
        @media (max-width: 480px) {
            .admin-content {
                padding: 0.5rem !important;
            }
            
            h1, .topbar-title {
                font-size: 1.125rem !important;
            }
            
            .kpi-card {
                padding: 0.75rem !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="admin-body">
    <div class="admin-container">
        {{-- Sidebar Component --}}
        @include('admin.partials.sidebar')

        {{-- Main Content Area --}}
        <main class="admin-main">
            {{-- Topbar Component --}}
            @include('admin.partials.topbar')

            {{-- Main Content --}}
            <div class="admin-content">
                {{-- Success Alert --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert" 
                         style="border-radius: var(--admin-radius-lg); border: none; background: linear-gradient(135deg, rgba(34, 197, 94, 0.1), rgba(34, 197, 94, 0.05)); color: var(--admin-success); font-weight: 500;">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Error Alert --}}
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert"
                         style="border-radius: var(--admin-radius-lg); border: none; background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(239, 68, 68, 0.05)); color: var(--admin-danger); font-weight: 500;">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Page Content --}}
                @yield('content')
            </div>
        </main>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Admin Custom Scripts --}}
    <script src="{{ asset('build/assets/admin-08NUN50T.js') }}"></script>
    
    {{-- Mobile Sidebar Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileToggle = document.getElementById('mobileSidebarToggle');
            const sidebar = document.querySelector('.admin-sidebar');
            const overlay = document.getElementById('sidebarOverlay');

            console.log('Admin Mobile Elements:', {
                toggle: mobileToggle,
                sidebar: sidebar,
                overlay: overlay
            });

            if (mobileToggle && sidebar && overlay) {
                // Add click event with high priority
                mobileToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    console.log('Admin toggle clicked!');
                    
                    sidebar.classList.toggle('mobile-open');
                    overlay.classList.toggle('active');
                    
                    console.log('Sidebar classes:', sidebar.className);
                    console.log('Overlay classes:', overlay.className);
                }, { capture: true });

                overlay.addEventListener('click', function() {
                    console.log('Admin overlay clicked!');
                    sidebar.classList.remove('mobile-open');
                    overlay.classList.remove('active');
                });
                
                // Test if button is clickable
                console.log('Button styles:', window.getComputedStyle(mobileToggle));
            } else {
                console.error('Admin missing elements:', {
                    toggle: !!mobileToggle,
                    sidebar: !!sidebar,
                    overlay: !!overlay
                });
            }
        });
    </script>

    {{-- Modals Stack --}}
    @stack('modals')

    {{-- Success/Error Modal --}}
    <div id="notification-modal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.5); backdrop-filter: blur(4px); z-index: 99999; align-items: center; justify-content: center;">
        <div style="background: white; border-radius: 20px; padding: 40px; max-width: 400px; width: 90%; text-align: center; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); animation: modalFadeIn 0.3s ease-out;">
            <div id="modal-icon-container" style="margin-bottom: 24px;">
                <!-- Icon will be inserted here -->
            </div>
            <h3 id="modal-message" style="margin: 0 0 24px 0; font-size: 1.25rem; font-weight: 700; color: #1e293b; line-height: 1.4;">
                <!-- Message will be inserted here -->
            </h3>
            <button onclick="closeNotificationModal()" style="width: 100%; padding: 14px 24px; background: linear-gradient(135deg, #005ceb 0%, #0047b3 100%); color: white; border: none; border-radius: 12px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: all 0.2s; box-shadow: 0 4px 12px rgba(0, 92, 235, 0.3);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(0, 92, 235, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(0, 92, 235, 0.3)';">
                OK
            </button>
        </div>
    </div>

    {{-- Show modal if session has success/error --}}
    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                showNotificationModal('{{ session('success') }}', 'success');
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                showNotificationModal('{{ session('error') }}', 'error');
            });
        </script>
    @endif

    <script>
    function showNotificationModal(message, type = 'success') {
        const modal = document.getElementById('notification-modal');
        const iconContainer = document.getElementById('modal-icon-container');
        const messageEl = document.getElementById('modal-message');
        
        // Create icon
        if (type === 'success') {
            iconContainer.innerHTML = `
                <div style="width: 80px; height: 80px; margin: 0 auto; border-radius: 50%; background: linear-gradient(135deg, #10b981 0%, #059669 100%); display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);">
                    <i class="fa-solid fa-check" style="color: white; font-size: 2.5rem;"></i>
                </div>
            `;
        } else {
            iconContainer.innerHTML = `
                <div style="width: 80px; height: 80px; margin: 0 auto; border-radius: 50%; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 24px rgba(239, 68, 68, 0.3);">
                    <i class="fa-solid fa-exclamation" style="color: white; font-size: 2.5rem;"></i>
                </div>
            `;
        }
        
        messageEl.textContent = message;
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    
    function closeNotificationModal() {
        const modal = document.getElementById('notification-modal');
        modal.style.animation = 'modalFadeOut 0.3s ease-in';
        setTimeout(() => {
            modal.style.display = 'none';
            modal.style.animation = '';
            document.body.style.overflow = 'auto';
        }, 300);
    }
    
    // Close on backdrop click
    document.getElementById('notification-modal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeNotificationModal();
        }
    });
    
    // Add animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: scale(0.9) translateY(-20px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }
        
        @keyframes modalFadeOut {
            from {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
            to {
                opacity: 0;
                transform: scale(0.9) translateY(-20px);
            }
        }
    `;
    document.head.appendChild(style);
    </script>

    @stack('scripts')
</body>

</html>
