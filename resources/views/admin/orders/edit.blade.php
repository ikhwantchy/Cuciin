@extends('layouts.admin')

@section('page-title', 'Edit Status Pesanan')

@section('content')
<div class="page-wrapper">
    {{-- Header Card --}}
    <div class="page-header-card">
        <div class="page-header-left">
            <div class="page-title-with-icon">
                <i class="fa-solid fa-pen page-title-icon"></i>
                <div>
                    <h1 class="page-title">Edit Status Pesanan</h1>
                    <p class="page-subtitle">{{ $order->order_number }}</p>
                </div>
            </div>
        </div>
        <div class="page-header-right">
            <a href="{{ route('admin.orders.index') }}" class="btn-secondary-action">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="page-card">
        <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="form-layout">
            @csrf
            @method('PUT')

            {{-- Order Info Summary --}}
            <div class="info-summary">
                <div class="info-item">
                    <span class="info-label">Pelanggan:</span>
                    <span class="info-value">{{ $order->customer->name ?? 'N/A' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Kasir:</span>
                    <span class="info-value">{{ $order->employee->name ?? 'N/A' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Total:</span>
                    <span class="info-value font-semibold">Rp {{ number_format($order->final_amount, 0, ',', '.') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Tanggal:</span>
                    <span class="info-value">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>

            <div class="form-section">
                <h3 class="form-section-title">Update Status</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="status" class="form-label required">Status Pesanan</label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="menunggu_penjemputan" {{ $order->status == 'menunggu_penjemputan' ? 'selected' : '' }}>Menunggu Penjemputan</option>
                            <option value="sedang_dijemput" {{ $order->status == 'sedang_dijemput' ? 'selected' : '' }}>Sedang Dijemput</option>
                            <option value="sedang_ditimbang" {{ $order->status == 'sedang_ditimbang' ? 'selected' : '' }}>Sedang Ditimbang</option>
                            <option value="menunggu_pembayaran" {{ $order->status == 'menunggu_pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                            <option value="dalam_proses" {{ $order->status == 'dalam_proses' ? 'selected' : '' }}>Dalam Proses</option>
                            <option value="siap_diantar" {{ $order->status == 'siap_diantar' ? 'selected' : '' }}>Siap Diantar</option>
                            <option value="dalam_pengantaran" {{ $order->status == 'dalam_pengantaran' ? 'selected' : '' }}>Dalam Pengantaran</option>
                            <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="batal" {{ $order->status == 'batal' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                        @error('status')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="payment_status" class="form-label required">Status Pembayaran</label>
                        <select name="payment_status" id="payment_status" class="form-select @error('payment_status') is-invalid @enderror" required>
                            <option value="belum_dihitung" {{ $order->payment_status == 'belum_dihitung' ? 'selected' : '' }}>Belum Dihitung</option>
                            <option value="belum_dibayar" {{ $order->payment_status == 'belum_dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                            <option value="menunggu_verifikasi" {{ $order->payment_status == 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                            <option value="lunas" {{ $order->payment_status == 'lunas' ? 'selected' : '' }}>Lunas</option>
                            <option value="ditolak" {{ $order->payment_status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                        @error('payment_status')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Payment Method Section --}}
            <div class="form-section">
                <h3 class="form-section-title">Metode Pembayaran</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="payment_method" class="form-label">Pilih Metode Pembayaran</label>
                        <select name="payment_method" id="paymentMethodSelect" class="form-select">
                            <option value="">Belum Dipilih</option>
                            <option value="qris" {{ old('payment_method', $order->midtrans_payment_type) == 'qris' ? 'selected' : '' }}>QRIS</option>
                            <option value="cash" {{ old('payment_method') == 'cash' || ($order->paid_amount && !$order->midtrans_payment_type) ? 'selected' : '' }}>Cash</option>
                        </select>
                        <small class="text-muted d-block mt-1">
                            <i class="fa-solid fa-info-circle"></i> Pilih metode pembayaran jika customer sudah membayar
                        </small>
                    </div>
                </div>

                {{-- Cash Payment Fields --}}
                <div id="cashPaymentFields" style="display: {{ old('payment_method') == 'cash' || ($order->paid_amount && !$order->midtrans_payment_type) ? 'block' : 'none' }};">
                    <div class="alert alert-info mb-3">
                        <i class="fa-solid fa-calculator"></i> <strong>Pembayaran Cash</strong>
                        <p class="mb-0 small mt-1">Masukkan nominal uang yang diterima dari customer untuk menghitung kembalian secara otomatis.</p>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="paid_amount" class="form-label">Nominal Dibayar</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" 
                                       name="paid_amount" 
                                       id="paidAmount" 
                                       class="form-control text-end fw-bold" 
                                       value="{{ old('paid_amount', $order->paid_amount) }}"
                                       placeholder="0"
                                       min="0"
                                       step="1000">
                            </div>
                            <small class="text-muted d-block mt-1">
                                Total tagihan: <strong>Rp {{ number_format($order->final_amount, 0, ',', '.') }}</strong>
                            </small>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Kembalian</label>
                            <div class="p-3 bg-light rounded border">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Kembalian:</span>
                                    <span class="fw-bold text-success fs-5" id="changeAmount">
                                        Rp {{ number_format(max(0, ($order->change_amount ?? 0)), 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                            <div id="changeError" class="text-danger small mt-2" style="display: none;">
                                <i class="fa-solid fa-exclamation-triangle"></i> Nominal dibayar kurang dari total tagihan!
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3 class="form-section-title">Catatan</h3>
                
                <div class="form-group">
                    <label for="notes" class="form-label">Catatan Pesanan</label>
                    <textarea name="notes" id="notes" rows="4" class="form-textarea @error('notes') is-invalid @enderror" placeholder="Tambahkan atau update catatan...">{{ old('notes', $order->notes) }}</textarea>
                    @error('notes')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.orders.show', $order) }}" class="btn-secondary-action">
                    <i class="fa-solid fa-times"></i>
                    <span>Batal</span>
                </a>
                <button type="submit" class="btn-primary-action">
                    <i class="fa-solid fa-save"></i>
                    <span>Update Status</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentMethodSelect = document.getElementById('paymentMethodSelect');
    const cashPaymentFields = document.getElementById('cashPaymentFields');
    const paidAmountInput = document.getElementById('paidAmount');
    const changeAmountDisplay = document.getElementById('changeAmount');
    const changeError = document.getElementById('changeError');
    const totalAmount = {{ $order->final_amount }};

    // Payment Method Handler
    if (paymentMethodSelect) {
        paymentMethodSelect.addEventListener('change', function() {
            if (this.value === 'cash') {
                cashPaymentFields.style.display = 'block';
                if (paidAmountInput) {
                    paidAmountInput.required = true;
                }
            } else {
                cashPaymentFields.style.display = 'none';
                if (paidAmountInput) {
                    paidAmountInput.required = false;
                }
            }
        });
    }

    // Calculate Change
    function calculateChange() {
        if (!paidAmountInput || paymentMethodSelect.value !== 'cash') {
            return;
        }

        const paidAmount = parseFloat(paidAmountInput.value) || 0;
        const change = paidAmount - totalAmount;

        if (changeAmountDisplay) {
            changeAmountDisplay.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.max(0, change));
        }

        if (changeError) {
            if (paidAmount > 0 && paidAmount < totalAmount) {
                changeError.style.display = 'block';
            } else {
                changeError.style.display = 'none';
            }
        }
    }

    // Paid amount input listener
    if (paidAmountInput) {
        paidAmountInput.addEventListener('input', calculateChange);
        // Calculate on page load if value exists
        calculateChange();
    }

    // Form validation
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            if (paymentMethodSelect && paymentMethodSelect.value === 'cash') {
                const paidAmount = parseFloat(paidAmountInput.value) || 0;
                if (paidAmount < totalAmount) {
                    e.preventDefault();
                    alert('Nominal dibayar tidak boleh kurang dari total tagihan!');
                    paidAmountInput.focus();
                    return false;
                }
            }
        });
    }
});
</script>
@endpush
@endsection
