@extends('layouts.customer')

@section('page-title', 'Pembayaran Virtual Account')

@push('styles')
<style>
    body {
        background: #f8f9fa;
        margin: 0;
        padding: 0;
    }

    .payment-va-container {
        max-width: 600px;
        margin: 0 auto;
        padding: 0;
        min-height: 100vh;
        background: #f8f9fa;
        padding-bottom: 2rem;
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

    .va-content {
        background: white;
        padding: 2rem 1rem;
        margin-bottom: 0.75rem;
    }

    .va-bank-header {
        text-align: center;
        margin-bottom: 1.5rem;
    }

    .va-bank-icon {
        width: 80px;
        height: 80px;
        background: #e8f5e9;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
    }

    .va-bank-icon i {
        font-size: 2.5rem;
        color: #00aa13;
    }

    .va-bank-name {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 0.25rem;
    }

    .va-bank-subtitle {
        font-size: 0.875rem;
        color: #757575;
    }

    .va-number-card {
        background: #e3f2fd;
        padding: 1.5rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        text-align: center;
    }

    .va-number-label {
        font-size: 0.875rem;
        color: #005ceb;
        margin-bottom: 0.75rem;
        font-weight: 600;
    }

    .va-number {
        font-size: 1.75rem;
        font-weight: 700;
        color: #005ceb;
        font-family: 'Courier New', monospace;
        letter-spacing: 2px;
        margin-bottom: 1rem;
        word-break: break-all;
    }

    .btn-copy {
        background: white;
        color: #005ceb;
        border: 2px solid #005ceb;
        padding: 0.5rem 1.5rem;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-copy:hover {
        background: #005ceb;
        color: white;
    }

    .payment-info {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1rem;
    }

    .payment-row {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0;
        font-size: 0.875rem;
    }

    .payment-label {
        color: #757575;
    }

    .payment-value {
        font-weight: 700;
        color: #1a1a1a;
    }

    .payment-value.total {
        font-size: 1.125rem;
        color: #005ceb;
    }

    .instructions {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1rem;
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

    .timer-warning {
        background: #fff3e0;
        padding: 0.75rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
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

    .btn-back-order {
        width: 100%;
        padding: 0.875rem;
        background: white;
        color: #005ceb;
        border: 2px solid #005ceb;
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
        background: #005ceb;
        color: white;
        text-decoration: none;
    }

    .btn-check-status {
        width: 100%;
        padding: 0.875rem;
        background: #005ceb;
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
        background: #0047b3;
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
<div class="payment-va-container">
    <!-- Header -->
    <div class="payment-header">
        <button class="btn-back" onclick="window.history.back()">
            <i class="fas fa-arrow-left"></i>
        </button>
        <h1 class="payment-header-title">Pembayaran Virtual Account</h1>
    </div>

    <!-- VA Content -->
    <div class="va-content">
        <div class="va-bank-header">
            <div class="va-bank-icon">
                <i class="fas fa-university"></i>
            </div>
            <div class="va-bank-name">{{ strtoupper($bank) }} Virtual Account</div>
            <div class="va-bank-subtitle">Transfer melalui ATM/Mobile Banking</div>
        </div>

        @php
            $vaNumbers = is_object($response) && isset($response->va_numbers) 
                ? $response->va_numbers 
                : (isset($response['va_numbers']) ? $response['va_numbers'] : []);
        @endphp

        @if(!empty($vaNumbers) && count($vaNumbers) > 0)
            @php
                $vaNumber = is_object($vaNumbers[0]) 
                    ? $vaNumbers[0]->va_number 
                    : $vaNumbers[0]['va_number'];
            @endphp
            <div class="va-number-card">
                <div class="va-number-label">Nomor Virtual Account</div>
                <div class="va-number" id="vaNumber">{{ $vaNumber }}</div>
                <button class="btn-copy" onclick="copyVA()">
                    <i class="fas fa-copy me-1"></i>Salin Nomor
                </button>
            </div>
        @endif

        <div class="payment-info">
            <div class="payment-row">
                <span class="payment-label">Total Pembayaran</span>
                <span class="payment-value total">Rp {{ number_format($order->final_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="timer-warning">
            <i class="fas fa-clock"></i>
            <p class="timer-text">VA berlaku selama 24 jam</p>
        </div>

        <div class="instructions">
            <div class="instructions-title">Cara Pembayaran:</div>
            <ol>
                <li>Buka aplikasi mobile banking atau ATM</li>
                <li>Pilih menu Transfer / Bayar</li>
                <li>Pilih Virtual Account {{ strtoupper($bank) }}</li>
                <li>Masukkan nomor VA di atas</li>
                <li>Masukkan nominal: Rp {{ number_format($order->final_amount, 0, ',', '.') }}</li>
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
            Status akan otomatis dicek setiap 10 detik
        </p>
    </div>
</div>

@push('scripts')
<script>
let isChecking = false;

function copyVA() {
    const vaNumberElement = document.getElementById('vaNumber');
    const vaNumber = vaNumberElement.textContent.trim();
    const btn = event.target.closest('.btn-copy');
    const originalText = btn.innerHTML;
    
    // Try modern clipboard API first
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(vaNumber).then(() => {
            showCopySuccess(btn, originalText);
        }).catch(err => {
            // Fallback to old method
            fallbackCopy(vaNumber, btn, originalText);
        });
    } else {
        // Use fallback method directly
        fallbackCopy(vaNumber, btn, originalText);
    }
}

function fallbackCopy(text, btn, originalText) {
    const textArea = document.createElement('textarea');
    textArea.value = text;
    textArea.style.position = 'fixed';
    textArea.style.left = '-999999px';
    textArea.style.top = '-999999px';
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    
    try {
        const successful = document.execCommand('copy');
        document.body.removeChild(textArea);
        
        if (successful) {
            showCopySuccess(btn, originalText);
        } else {
            alert('Gagal menyalin nomor VA. Silakan salin manual: ' + text);
        }
    } catch (err) {
        document.body.removeChild(textArea);
        alert('Gagal menyalin nomor VA. Silakan salin manual: ' + text);
    }
}

function showCopySuccess(btn, originalText) {
    btn.innerHTML = '<i class="fas fa-check me-1"></i>Tersalin!';
    btn.style.background = '#00aa13';
    btn.style.borderColor = '#00aa13';
    btn.style.color = 'white';
    
    setTimeout(() => {
        btn.innerHTML = originalText;
        btn.style.background = 'white';
        btn.style.borderColor = '#005ceb';
        btn.style.color = '#005ceb';
    }, 2000);
}

function checkPaymentStatus() {
    if (isChecking) return;
    
    isChecking = true;
    const btn = document.getElementById('checkStatusBtn');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Mengecek...';
    btn.disabled = true;
    
    fetch('{{ route("customer.orders.check-payment-status", $order) }}')
        .then(response => {
            if (response.redirected) {
                window.location.href = response.url;
            } else {
                return response.json();
            }
        })
        .then(data => {
            if (data && data.status === 'pending') {
                btn.innerHTML = '<i class="fas fa-check me-2"></i>Belum Dibayar';
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                    isChecking = false;
                }, 2000);
            }
        })
        .catch(error => {
            console.log('Check status error:', error);
            btn.innerHTML = originalText;
            btn.disabled = false;
            isChecking = false;
        });
}

// Auto check payment status every 10 seconds
const checkInterval = setInterval(function() {
    if (!isChecking) {
        fetch('{{ route("customer.orders.check-payment-status", $order) }}')
            .then(response => {
                if (response.redirected) {
                    clearInterval(checkInterval);
                    window.location.href = response.url;
                }
            })
            .catch(error => {
                console.log('Auto check error:', error);
            });
    }
}, 10000);

// Clear interval when page is hidden
document.addEventListener('visibilitychange', function() {
    if (document.hidden) {
        clearInterval(checkInterval);
    }
});
</script>
@endpush
@endsection
