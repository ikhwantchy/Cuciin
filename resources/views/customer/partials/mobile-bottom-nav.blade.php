{{-- Mobile Bottom Navigation Component --}}
<nav class="mobile-bottom-nav">
    <a href="{{ route('customer.dashboard') }}" 
       class="mobile-nav-item {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
        <i class="fas fa-home"></i>
        <span>Home</span>
    </a>
    
    <a href="{{ route('customer.orders.index') }}" 
       class="mobile-nav-item {{ request()->routeIs('customer.orders.*') && !request()->routeIs('customer.orders.create') ? 'active' : '' }}">
        <i class="fas fa-box"></i>
        <span>Orders</span>
    </a>
    
    <a href="{{ route('customer.orders.create') }}" 
       class="mobile-nav-item mobile-nav-fab {{ request()->routeIs('customer.orders.create') ? 'active' : '' }}">
        <div class="fab-button">
            <i class="fas fa-plus"></i>
        </div>
    </a>
    
    <a href="{{ route('customer.notifications') }}" 
       class="mobile-nav-item {{ request()->routeIs('customer.notifications') ? 'active' : '' }}">
        <i class="fas fa-bell"></i>
        <span>Notif</span>
        <span class="nav-badge">3</span>
    </a>
    
    <a href="{{ route('customer.profile.edit') }}" 
       class="mobile-nav-item {{ request()->routeIs('customer.profile.*') ? 'active' : '' }}">
        <i class="fas fa-user"></i>
        <span>Profile</span>
    </a>
</nav>

<style>
    /* Mobile Bottom Navigation */
    .mobile-bottom-nav {
        display: none;
    }
    
    @media (max-width: 768px) {
        .mobile-bottom-nav {
            display: flex;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #ffffff;
            border-top: 1px solid #e5e7eb;
            padding: 8px 0;
            padding-bottom: calc(8px + env(safe-area-inset-bottom));
            z-index: 1000;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.05);
            justify-content: space-around;
            align-items: center;
        }
        
        body {
            padding-bottom: calc(70px + env(safe-area-inset-bottom)) !important;
        }
        
        /* Force chat widget above navbar */
        .chat-widget-button,
        .chat-button {
            bottom: calc(80px + env(safe-area-inset-bottom)) !important;
            z-index: 999 !important;
        }
    }
    
    .mobile-nav-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        padding: 8px 12px;
        color: #6b7280;
        text-decoration: none;
        transition: all 0.2s ease;
        flex: 1;
        position: relative;
        -webkit-tap-highlight-color: transparent;
    }
    
    .mobile-nav-item i {
        font-size: 1.25rem;
        transition: all 0.2s ease;
    }
    
    .mobile-nav-item span {
        font-size: 0.7rem;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    
    .mobile-nav-item.active {
        color: #0066ff;
    }
    
    .mobile-nav-item.active i {
        transform: scale(1.1);
    }
    
    /* Badge for notifications */
    .nav-badge {
        position: absolute;
        top: 4px;
        right: 8px;
        background: #ef4444;
        color: white;
        font-size: 0.625rem;
        font-weight: 700;
        padding: 2px 5px;
        border-radius: 10px;
        min-width: 16px;
        text-align: center;
    }
    
    /* FAB Button */
    .mobile-nav-fab {
        margin-top: -20px;
    }
    
    .fab-button {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: linear-gradient(135deg, #005ef7 0%, #0066ff 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(10, 36, 114, 0.4);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .fab-button i {
        color: white;
        font-size: 1.5rem;
    }
    
    .mobile-nav-fab.active .fab-button,
    .fab-button:active {
        transform: scale(0.95);
        box-shadow: 0 2px 8px rgba(10, 36, 114, 0.3);
    }
    
    /* Ripple effect */
    .mobile-nav-item::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(30, 58, 138, 0.2);
        transform: translate(-50%, -50%);
        transition: width 0.3s, height 0.3s;
    }
    
    .mobile-nav-item:active::before {
        width: 100%;
        height: 100%;
    }
</style>
