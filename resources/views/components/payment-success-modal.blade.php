{{-- Payment Success Modal --}}
<div id="paymentSuccessModal" class="payment-success-modal" style="display: none;">
    <div class="modal-overlay"></div>
    <div class="modal-content">
        <div class="success-card">
            {{-- Success Icon --}}
            <div class="success-icon-badge">
                <svg width="64" height="64" viewBox="0 0 64 64" fill="none">
                    <circle cx="32" cy="32" r="32" fill="#10B981" opacity="0.1"/>
                    <circle cx="32" cy="32" r="24" fill="#10B981" opacity="0.2"/>
                    <path d="M26 32L30 36L38 28" stroke="#10B981" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            
            {{-- Success Message --}}
            <h2 class="success-title">Terima Kasih!</h2>
            <p class="success-subtitle">Pembayaran Anda telah berhasil diproses</p>
            
            {{-- Order Details Card --}}
            <div class="details-card">
                <div class="detail-row">
                    <span class="detail-label">KODE PESANAN</span>
                    <span class="detail-value" id="modal-order-code">ORD-12345</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Metode Pembayaran</span>
                    <span class="detail-value" id="modal-payment-method">Bank Transfer</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Tanggal & Waktu</span>
                    <span class="detail-value" id="modal-datetime">09 Dec 2025 • 16:22</span>
                </div>
                
                <div class="detail-row total-row">
                    <span class="detail-label">Total</span>
                    <span class="detail-value total-amount" id="modal-amount">Rp 13.600</span>
                </div>
            </div>
            
            {{-- Action Button --}}
            <a href="#" id="modal-view-order" class="btn-action">
                Lihat Detail Pesanan
            </a>
            
            {{-- Close Button --}}
            <button type="button" class="btn-close-modal" onclick="closePaymentSuccessModal()">
                Tutup
            </button>
        </div>
    </div>
</div>

<style>
.payment-success-modal {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    animation: fadeIn 0.3s ease;
}

.modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(8px);
}

.modal-content {
    position: relative;
    z-index: 10000;
    width: 100%;
    max-width: 420px;
    animation: slideUp 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}

.success-card {
    background: white;
    border-radius: 24px;
    padding: 40px 32px 32px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    text-align: center;
}

.success-icon-badge {
    margin: 0 auto 24px;
    width: 64px;
    height: 64px;
    animation: scaleIn 0.5s cubic-bezier(0.16, 1, 0.3, 1);
}

.success-title {
    font-size: 24px;
    font-weight: 700;
    color: #1a1a1a;
    margin: 0 0 8px 0;
}

.success-subtitle {
    font-size: 15px;
    color: #6b7280;
    margin: 0 0 32px 0;
    line-height: 1.5;
}

.details-card {
    background: #f9fafb;
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 24px;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
}

.detail-row:not(:last-child) {
    border-bottom: 1px solid #e5e7eb;
}

.detail-row.total-row {
    padding-top: 16px;
    margin-top: 4px;
}

.detail-label {
    font-size: 13px;
    color: #9ca3af;
    font-weight: 500;
}

.detail-value {
    font-size: 15px;
    color: #1a1a1a;
    font-weight: 600;
}

.total-amount {
    font-size: 18px;
    color: #10B981;
}

.btn-action {
    display: block;
    width: 100%;
    padding: 16px;
    background: #1a1a1a;
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    margin-bottom: 12px;
}

.btn-action:hover {
    background: #2d2d2d;
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    color: white;
}

.btn-close-modal {
    display: block;
    width: 100%;
    padding: 14px;
    background: transparent;
    color: #6b7280;
    border: none;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-close-modal:hover {
    background: #f3f4f6;
    color: #1a1a1a;
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(40px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

@keyframes scaleIn {
    0% {
        transform: scale(0);
        opacity: 0;
    }
    50% {
        transform: scale(1.1);
    }
    100% {
        transform: scale(1);
        opacity: 1;
    }
}

/* Responsive */
@media (max-width: 640px) {
    .payment-success-modal {
        padding: 16px;
    }
    
    .success-card {
        padding: 32px 24px 24px;
    }
    
    .success-title {
        font-size: 20px;
    }
    
    .success-subtitle {
        font-size: 14px;
    }
}
</style>

<script>
// Function to show payment success modal
function showPaymentSuccessModal(orderData) {
    const modal = document.getElementById('paymentSuccessModal');
    
    // Update order details
    document.getElementById('modal-order-code').textContent = orderData.orderCode || 'ORD-12345';
    document.getElementById('modal-amount').textContent = orderData.amount || 'Rp 0';
    document.getElementById('modal-datetime').textContent = orderData.datetime || new Date().toLocaleString('id-ID');
    document.getElementById('modal-payment-method').textContent = orderData.paymentName || 'Pembayaran Digital';
    
    // Update view order link
    const viewOrderLink = document.getElementById('modal-view-order');
    if (orderData.orderUrl) {
        viewOrderLink.href = orderData.orderUrl;
    }
    
    // Show modal
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

// Function to close modal
function closePaymentSuccessModal() {
    const modal = document.getElementById('paymentSuccessModal');
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

// Close modal when clicking overlay
document.addEventListener('click', function(e) {
    const modal = document.getElementById('paymentSuccessModal');
    if (e.target.classList.contains('modal-overlay')) {
        closePaymentSuccessModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closePaymentSuccessModal();
    }
});
</script>
