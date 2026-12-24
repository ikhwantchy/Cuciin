@extends('layouts.customer')

@section('page-title', 'Pembayaran QRIS')

@push('styles')
<style>
    body {
        background: #f8f9fa;
        margin: 0;
        padding: 0;
    }

    .payment-qris-container {
        max-width: 600px;
        margin: 0 auto;
        padding: 0;
        min-height: 100vh;
        background: #f8f9fa;
    }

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

    .qris-content {
        background: white;
        padding: 2rem 1rem;
        margin-bottom: 0.75rem;
        text-align: center;
    }

    .qris-icon {
        width: 80px;
        height: 80px;
        background: #d1fae5;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
    }

    .qris-icon i {
        font-size: 2.5rem;
        color: #047857;
    }

    .qris-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 0.5rem;
    }

    .qris-subtitle {
        font-size: 0.875rem;
        color: #757575;
        margin-bottom: 1.5rem;
    }

    .qr-code-container {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        border: 2px solid #e0e0e0;
        margin-bottom: 1.5rem;
        display: inline-block;
    }

    .qr-code-container img {
        max-width: 280px;
        width: 100%;
        height: auto;
        display: block;
    }

    .payment-info {
        background: #d1fae5;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1rem;
    }

    .payment-amount {
        font-size: 0.875rem;
        color: #047857;
        margin-bottom: 0.25rem;
    }

    .payment-total {
        font-size: 1.5rem;
        font-weight: 700;
        color: #047857;
    }

    .timer-warning {
        background: #fff3e0;
        padding: 0.75rem;
        border-radius: 8px;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .timer-warning i {
        color: #f59e0b;
    }

    .timer-text {
        font-size: 0.875rem;
        color: #f59e0b;
        font-weight: 600;
        margin: 0;
    }

    .instructions {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        text-align: left;
    }

    .instructions-title {
        font-size: 0.9375rem;
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 0.75rem;
    }

    .instructions ol {
        margin: 0;
        padding-left: 1.25rem;
        font-size: 0.875rem;
        color: #757575;
    }

    .instructions li {
        margin-bottom: 0.5rem;
    }

    .btn-back-order {
        width: 100%;
        padding: 0.875rem;
        background: white;
        color: #047857;
        border: 2px solid #047857;
        border-radius: 8px;
        font-size: 0.9375rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-block;
        text-align: center;
        margin-bottom: 0.75rem;
    }

    .btn-back-order:hover {
        background: #047857;
        color: white;
        text-decoration: none;
    }

    .btn-check-status {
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
        margin-bottom: 0.75rem;
    }

    .btn-check-status:hover:not(:disabled) {
        background: #064e3b;
    }

    .btn-check-status:disabled {
        background: #cbd5e1;
        cursor: not-allowed;
    }

    .status-check {
        font-size: 0.8125rem;
        color: #757575;
        margin-top: 0;
        text-align: center;
    }
</style>
@endpush

@section('content')
<div class="payment-qris-container">
    <!-- Header -->
    <div class="payment-header">
        <button class="btn-back" onclick="window.history.back()">
            <i class="fas fa-arrow-left"></i>
        </button>
        <h1 class="payment-header-title">Pembayaran QRIS</h1>
    </div>

    <!-- QRIS Content -->
    <div class="qris-content">
        <div class="qris-icon">
            <i class="fas fa-qrcode"></i>
        </div>
        
        <h2 class="qris-title">Scan QR Code untuk Membayar</h2>
        <p class="qris-subtitle">Gunakan aplikasi e-wallet favorit Anda</p>

        @if($payment['simulation'] ?? false)
            <div style="background: #fff3cd; color: #664d03; border: 1px solid #ffda6a; border-radius: 8px; padding: 0.875rem; margin-bottom: 1rem; font-size: 0.875rem; font-weight: 600;">
                SIMULASI: pembayaran online belum aktif. Jangan transfer ke kode ini. Pilih COD atau bayar di outlet.
            </div>
        @endif

        <div class="qr-code-container">
            @if($payment['qr_url'] ?? null)
                <img src="{{ $payment['qr_url'] }}" alt="Kode QRIS">
            @else
                <div id="qrCode" style="display: flex; justify-content: center;"></div>
            @endif
        </div>

        <div class="payment-info">
            <div class="payment-amount">Total Pembayaran</div>
            <div class="payment-total">Rp {{ number_format($order->final_amount, 0, ',', '.') }}</div>
        </div>

        <div class="timer-warning">
            <i class="fas fa-clock"></i>
            <p class="timer-text">QR Code berlaku selama 15 menit</p>
        </div>

        <div class="instructions">
            <div class="instructions-title">Cara Pembayaran:</div>
            <ol>
                <li>Buka aplikasi e-wallet (GoPay, OVO, DANA, dll)</li>
                <li>Pilih menu Scan QR atau Bayar</li>
                <li>Scan QR Code di atas</li>
                <li>Periksa detail pembayaran</li>
                <li>Konfirmasi pembayaran</li>
            </ol>
        </div>

        <a href="{{ route('customer.orders.show', $order) }}" class="btn-back-order">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Detail Pesanan
        </a>

        <button id="checkStatusBtn" class="btn-check-status" onclick="checkPaymentStatus()">
            <i class="fas fa-sync-alt me-2"></i>Cek Status Pembayaran
        </button>

        <p class="status-check">
            <i class="fas fa-info-circle me-1"></i>
            Status akan otomatis dicek setiap 5 detik
        </p>
    </div>
</div>

@push('scripts')
@unless($payment['qr_url'] ?? null)
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
new QRCode(document.getElementById('qrCode'), { text: @json($payment['qr_string'] ?? ''), width: 220, height: 220 });
</script>
@endunless
<script>
let isChecking = false;

function fetchPaymentStatus() {
    return fetch(@json(route('customer.orders.check-payment-status', $order)), { headers: { Accept: 'application/json' } })
        .then(response => response.json())
        .then(data => {
            if (data.redirect) {
                window.location.href = data.redirect;
            }
            return data;
        });
}

function checkPaymentStatus() {
    if (isChecking) return;

    isChecking = true;
    const btn = document.getElementById('checkStatusBtn');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Mengecek...';
    btn.disabled = true;

    fetchPaymentStatus()
        .then(data => { btn.textContent = data.status === 'pending' ? 'Belum Dibayar' : data.message; })
        .catch(() => { btn.textContent = 'Gagal mengecek, coba lagi'; })
        .finally(() => setTimeout(() => {
            btn.innerHTML = originalText;
            btn.disabled = false;
            isChecking = false;
        }, 2000));
}

const checkInterval = setInterval(function() {
    if (!isChecking) {
        fetchPaymentStatus().catch(() => {});
    }
}, 5000);

// Clear interval when page is hidden
document.addEventListener('visibilitychange', function() {
    if (document.hidden) {
        clearInterval(checkInterval);
    }
});
</script>
@endpush
@endsection
