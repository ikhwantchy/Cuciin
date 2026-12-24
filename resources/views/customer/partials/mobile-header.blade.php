{{-- Mobile Header Component --}}
<header class="mobile-header">
    <div class="mobile-header-brand">
        <img src="{{ asset('images/logo-dosbros.png') }}" alt="Dosbros" style="height: 32px; width: auto;">
    </div>
    
    <div class="mobile-header-actions">
        <button class="mobile-notification-btn" onclick="alert('Notifications feature coming soon!')">
            <i class="fas fa-bell"></i>
            <span class="notification-badge">3</span>
        </button>
        
        <div class="mobile-avatar" onclick="window.location.href='{{ route('customer.profile.edit') }}'">
            <i class="fas fa-user"></i>
        </div>
    </div>
</header>

<style>
    /* Mobile Header */
    .mobile-header {
        display: none;
        position: sticky;
        top: 0;
        left: 0;
        right: 0;
        background: linear-gradient(135deg, #047857 0%, #047857 100%);
        padding: 12px 16px;
        padding-top: calc(12px + env(safe-area-inset-top));
        z-index: 999;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    
    @media (max-width: 768px) {
        .mobile-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        /* Hide desktop topbar on mobile */
        .customer-topbar {
            display: none !important;
        }
    }
    
    .mobile-header-brand {
        display: flex;
        align-items: center;
        gap: 8px;
        color: white;
        font-weight: 700;
        font-size: 1.125rem;
    }
    
    .mobile-header-brand i {
        font-size: 1.25rem;
    }
    
    .mobile-header-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .mobile-notification-btn {
        position: relative;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.125rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .mobile-notification-btn:active {
        background: rgba(255, 255, 255, 0.3);
        transform: scale(0.95);
    }
    
    .notification-badge {
        position: absolute;
        top: 6px;
        right: 6px;
        background: #ef4444;
        color: white;
        font-size: 0.625rem;
        font-weight: 700;
        padding: 2px 5px;
        border-radius: 10px;
        min-width: 16px;
        text-align: center;
    }
    
    .mobile-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        border: 2px solid rgba(255, 255, 255, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .mobile-avatar:active {
        transform: scale(0.95);
        background: rgba(255, 255, 255, 0.3);
    }
</style>
