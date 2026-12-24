{{-- Quick Actions Grid Component --}}
<div class="quick-actions-section">
    <h2 class="section-title">Layanan Kami</h2>
    
    <div class="quick-actions-grid">
        {{-- Buat Pesanan Baru --}}
        <a href="{{ route('customer.orders.create') }}" class="quick-action-item">
            <div class="quick-action-icon" style="background: linear-gradient(135deg, #047857 0%, #047857 100%);">
                <i class="fas fa-plus"></i>
            </div>
            <span class="quick-action-label">Pesan Baru</span>
        </a>

        {{-- Lacak Pesanan --}}
        <a href="{{ route('track-order') }}" class="quick-action-item">
            <div class="quick-action-icon" style="background: linear-gradient(135deg, #047857 0%, #047857 100%);">
                <i class="fas fa-box"></i>
            </div>
            <span class="quick-action-label">Lacak Pesanan</span>
        </a>

        {{-- Cuci Kilat --}}
        <a href="{{ route('customer.orders.create', ['service' => 'express']) }}" class="quick-action-item">
            <div class="quick-action-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                <i class="fas fa-bolt"></i>
                <span class="quick-action-badge">CEPAT</span>
            </div>
            <span class="quick-action-label">Cuci Kilat</span>
        </a>

        {{-- Dry Clean --}}
        <a href="{{ route('customer.orders.create', ['service' => 'dry-clean']) }}" class="quick-action-item">
            <div class="quick-action-icon" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);">
                <i class="fas fa-tshirt"></i>
            </div>
            <span class="quick-action-label">Dry Clean</span>
        </a>

        {{-- Setrika --}}
        <a href="{{ route('customer.orders.create', ['service' => 'iron']) }}" class="quick-action-item">
            <div class="quick-action-icon" style="background: linear-gradient(135deg, #ec4899 0%, #db2777 100%);">
                <i class="fas fa-fire"></i>
            </div>
            <span class="quick-action-label">Setrika</span>
        </a>

        {{-- Antar Jemput --}}
        <a href="{{ route('customer.orders.create', ['pickup' => true]) }}" class="quick-action-item">
            <div class="quick-action-icon" style="background: linear-gradient(135deg, #0f766e 0%, #0f766e 100%);">
                <i class="fas fa-truck"></i>
                <span class="quick-action-badge">GRATIS</span>
            </div>
            <span class="quick-action-label">Antar Jemput</span>
        </a>

        {{-- Riwayat --}}
        <a href="{{ route('customer.orders.index') }}" class="quick-action-item">
            <div class="quick-action-icon" style="background: linear-gradient(135deg, #64748b 0%, #475569 100%);">
                <i class="fas fa-history"></i>
            </div>
            <span class="quick-action-label">Riwayat</span>
        </a>

        {{-- Hubungi CS --}}
        <a href="javascript:void(0)" onclick="openChat()" class="quick-action-item">
            <div class="quick-action-icon" style="background: linear-gradient(135deg, #14b8a6 0%, #0d9488 100%);">
                <i class="fas fa-headset"></i>
            </div>
            <span class="quick-action-label">Hubungi CS</span>
        </a>
    </div>
</div>

<style>
    .quick-actions-section {
        margin-bottom: 1.5rem;
    }
    
    .section-title {
        font-size: 1.125rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 1rem;
    }
    
    .quick-actions-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
    }
    
    .quick-action-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
        transition: transform 0.2s ease;
    }
    
    .quick-action-item:active {
        transform: scale(0.95);
    }
    
    .quick-action-icon {
        position: relative;
        width: 56px;
        height: 56px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transition: all 0.2s ease;
    }
    
    .quick-action-item:hover .quick-action-icon {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
    }
    
    .quick-action-badge {
        position: absolute;
        top: -6px;
        right: -6px;
        background: #ef4444;
        color: white;
        font-size: 0.5rem;
        font-weight: 700;
        padding: 2px 4px;
        border-radius: 4px;
        line-height: 1;
    }
    
    .quick-action-label {
        font-size: 0.75rem;
        font-weight: 500;
        color: #1f2937;
        text-align: center;
        line-height: 1.2;
    }
    
    /* Mobile Responsive */
    @media (max-width: 768px) {
        .quick-actions-grid {
            gap: 0.75rem;
        }
        
        .quick-action-icon {
            width: 52px;
            height: 52px;
            font-size: 1.25rem;
        }
        
        .quick-action-label {
            font-size: 0.6875rem;
        }
    }
    
    @media (max-width: 480px) {
        .quick-actions-grid {
            gap: 0.625rem;
        }
        
        .quick-action-icon {
            width: 48px;
            height: 48px;
            font-size: 1.125rem;
            border-radius: 12px;
        }
        
        .quick-action-label {
            font-size: 0.625rem;
        }
        
        .quick-action-badge {
            font-size: 0.4375rem;
            padding: 1px 3px;
        }
    }
</style>

<script>
    function openChat() {
        // Open chat widget
        const chatButton = document.querySelector('.chat-button');
        if (chatButton) {
            chatButton.click();
        }
    }
</script>
