@extends('layouts.customer')

@section('page-title', 'Pilih Pembayaran')

@push('styles')
<style>
    body {
        background: #f8f9fa;
        margin: 0;
        padding: 0;
    }

    .container-fluid {
        padding: 0 !important;
        background: #f8f9fa;
    }

    .payment-container {
        max-width: 600px;
        margin: 0 auto;
        padding: 0;
        min-height: 100vh;
        background: #f8f9fa;
    }

    /* Header */
    .payment-header {
        background: white;
        padding: 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
    }

    .btn-back {
        background: none;
        border: none;
        font-size: 1.25rem;
        color: #1a1a1a;
        cursor: pointer;
        padding: 0;
        display: flex;
        align-items: center;
    }

    .payment-header-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1a1a1a;
        margin: 0;
    }

    /* Order Summary */
    .order-summary {
        background: white;
        padding: 1rem;
        margin-bottom: 0.75rem;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0;
        font-size: 0.875rem;
    }

    .summary-label {
        color: #757575;
    }

    .summary-value {
        font-weight: 600;
        color: #1a1a1a;
    }

    .summary-total {
        border-top: 1px solid #e0e0e0;
        padding-top: 0.75rem;
        margin-top: 0.5rem;
    }

    .summary-total .summary-label {
        font-size: 1rem;
        font-weight: 600;
        color: #1a1a1a;
    }

    .summary-total .summary-value {
        font-size: 1.25rem;
        font-weight: 700;
        color: #047857;
    }

    /* Payment Methods Section */
    .payment-methods-section {
        background: white;
        padding: 1rem;
        margin-bottom: 0.75rem;
    }

    .section-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 1rem;
    }

    /* Payment Method Card */
    .payment-method-card {
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        padding: 1rem;
        margin-bottom: 0.75rem;
        cursor: pointer;
        transition: all 0.2s;
        background: white;
    }

    .payment-method-card:hover {
        border-color: #047857;
        background: #ecfdf5;
    }

    .payment-method-card.selected {
        border-color: #047857;
        background: #d1fae5;
    }

    .payment-method-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .payment-icon {
        width: 48px;
        height: 48px;
        background: #f0f0f0;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .payment-icon.qris {
        background: #d1fae5;
        color: #047857;
    }

    .payment-icon.va {
        background: #e8f5e9;
        color: #00aa13;
    }

    .payment-icon.cod {
        background: #fff3e0;
        color: #f59e0b;
    }

    .payment-info {
        flex: 1;
    }

    .payment-name {
        font-size: 0.9375rem;
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 0.25rem;
    }

    .payment-desc {
        font-size: 0.8125rem;
        color: #757575;
    }

    .payment-radio {
        width: 20px;
        height: 20px;
        accent-color: #047857;
    }

    /* VA Bank Selection */
    .va-banks {
        margin-top: 0.75rem;
        padding-top: 0.75rem;
        border-top: 1px solid #e0e0e0;
        display: none;
    }

    .payment-method-card.selected .va-banks {
        display: block;
    }

    .bank-option {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.2s;
    }

    .bank-option:hover {
        background: #f0f0f0;
    }

    .bank-option input[type="radio"] {
        accent-color: #047857;
    }

    .bank-logo {
        width: 60px;
        height: 30px;
        object-fit: contain;
        background: white;
        padding: 0.25rem;
        border-radius: 4px;
        border: 1px solid #e0e0e0;
    }

    .bank-name {
        font-size: 0.875rem;
        font-weight: 500;
        color: #1a1a1a;
    }

    /* Pay Button */
    .btn-pay {
        background: white;
        padding: 1rem;
        margin-top: 1rem;
    }

    .btn-pay button {
        width: 100%;
        padding: 0.875rem;
        background: #047857;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 0.9375rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-pay button:hover:not(:disabled) {
        background: #064e3b;
    }

    .btn-pay button:disabled {
        background: #cbd5e1;
        cursor: not-allowed;
    }

    /* Bottom padding for content */
    .payment-methods-section {
        padding-bottom: 1rem;
    }
</style>
@endpush

@section('content')
<div class="payment-container">
    <!-- Header -->
    <div class="payment-header">
        <button class="btn-back" onclick="window.history.back()">
            <i class="fas fa-arrow-left"></i>
        </button>
        <h1 class="payment-header-title">Pilih Metode Pembayaran</h1>
    </div>

    <!-- Order Summary -->
    <div class="order-summary">
        <div class="summary-row">
            <span class="summary-label">No. Order</span>
            <span class="summary-value">{{ $order->order_number }}</span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Subtotal</span>
            <span class="summary-value">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
        </div>
        @if($order->admin_fee > 0)
        <div class="summary-row">
            <span class="summary-label">Biaya Admin</span>
            <span class="summary-value">Rp {{ number_format($order->admin_fee, 0, ',', '.') }}</span>
        </div>
        @endif
        @if($order->delivery_fee > 0)
        <div class="summary-row">
            <span class="summary-label">Biaya Antar</span>
            <span class="summary-value">Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</span>
        </div>
        @endif
        @if($order->discount > 0)
        <div class="summary-row">
            <span class="summary-label">Diskon</span>
            <span class="summary-value" style="color: #00aa13;">-Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
        </div>
        @endif
        <div class="summary-row summary-total">
            <span class="summary-label">Total Pembayaran</span>
            <span class="summary-value">Rp {{ number_format($order->final_amount, 0, ',', '.') }}</span>
        </div>
    </div>

    <!-- Payment Methods -->
    <div class="payment-methods-section">
        <h2 class="section-title">Metode Pembayaran</h2>

        <!-- QRIS -->
        <div class="payment-method-card" data-method="qris" onclick="selectPaymentMethod('qris')">
            <div class="payment-method-header">
                <div class="payment-icon qris">
                    <i class="fas fa-qrcode"></i>
                </div>
                <div class="payment-info">
                    <div class="payment-name">QRIS</div>
                    <div class="payment-desc">Scan QR code dengan aplikasi e-wallet</div>
                </div>
                <input type="radio" name="payment_method" value="qris" class="payment-radio">
            </div>
        </div>

        <!-- Virtual Account -->
        <div class="payment-method-card" data-method="va" onclick="selectPaymentMethod('va')">
            <div class="payment-method-header">
                <div class="payment-icon va">
                    <i class="fas fa-university"></i>
                </div>
                <div class="payment-info">
                    <div class="payment-name">Virtual Account</div>
                    <div class="payment-desc">Transfer melalui ATM/Mobile Banking</div>
                </div>
                <input type="radio" name="payment_method" value="va" class="payment-radio">
            </div>
            
            <!-- VA Bank Selection -->
            <div class="va-banks">
                <label class="bank-option">
                    <input type="radio" name="va_bank" value="bca" checked>
                    <span class="bank-name">BCA Virtual Account</span>
                </label>
                <label class="bank-option">
                    <input type="radio" name="va_bank" value="bni">
                    <span class="bank-name">BNI Virtual Account</span>
                </label>
                <label class="bank-option">
                    <input type="radio" name="va_bank" value="bri">
                    <span class="bank-name">BRI Virtual Account</span>
                </label>
                <label class="bank-option">
                    <input type="radio" name="va_bank" value="mandiri">
                    <span class="bank-name">Mandiri Virtual Account</span>
                </label>
                <label class="bank-option">
                    <input type="radio" name="va_bank" value="permata">
                    <span class="bank-name">Permata Virtual Account</span>
                </label>
            </div>
        </div>

        <!-- COD -->
        <div class="payment-method-card" data-method="cod" onclick="selectPaymentMethod('cod')">
            <div class="payment-method-header">
                <div class="payment-icon cod">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="payment-info">
                    <div class="payment-name">{{ $order->isDropoff() ? 'Tunai di Outlet' : 'COD (Bayar di Tempat)' }}</div>
                    <div class="payment-desc">{{ $order->isDropoff() ? 'Bayar saat datang ke outlet' : 'Bayar ke kurir saat pesanan diantar' }}</div>
                </div>
                <input type="radio" name="payment_method" value="cod" class="payment-radio">
            </div>
        </div>

        <!-- Pay Button -->
        <div class="btn-pay">
            <button id="payButton" disabled>Pilih Metode Pembayaran</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
let selectedMethod = null;

function selectPaymentMethod(method) {
    selectedMethod = method;
    
    // Update UI
    document.querySelectorAll('.payment-method-card').forEach(card => {
        card.classList.remove('selected');
        card.querySelector('input[type="radio"]').checked = false;
    });
    
    const selectedCard = document.querySelector(`.payment-method-card[data-method="${method}"]`);
    selectedCard.classList.add('selected');
    selectedCard.querySelector('input[type="radio"]').checked = true;
    
    // Update button
    const payButton = document.getElementById('payButton');
    payButton.disabled = false;
    
    if (method === 'qris') {
        payButton.textContent = 'Lanjut ke QRIS';
    } else if (method === 'va') {
        payButton.textContent = 'Lanjut ke Virtual Account';
    } else if (method === 'cod') {
        payButton.textContent = @json($order->isDropoff() ? 'Bayar di Outlet' : 'Konfirmasi COD');
    }
}

document.getElementById('payButton').addEventListener('click', function() {
    if (!selectedMethod) return;
    
    const orderId = {{ $order->id }};
    
    if (selectedMethod === 'qris') {
        // Generate QRIS payment
        window.location.href = `/customer/orders/${orderId}/payment/qris`;
    } else if (selectedMethod === 'va') {
        // Get selected bank
        const selectedBank = document.querySelector('input[name="va_bank"]:checked').value;
        // Generate VA payment
        window.location.href = `/customer/orders/${orderId}/payment/va?bank=${selectedBank}`;
    } else if (selectedMethod === 'cod') {
        // Select COD
        if (confirm(@json($order->isDropoff() ? 'Bayar tunai saat datang ke outlet?' : 'Bayar tunai ke kurir saat pesanan diantar?'))) {
            window.location.href = `/customer/orders/${orderId}/payment/cod`;
        }
    }
});

// Prevent VA bank selection from triggering card selection
document.querySelectorAll('.bank-option').forEach(option => {
    option.addEventListener('click', function(e) {
        e.stopPropagation();
    });
});
</script>
@endpush
@endsection
