@extends('layouts.admin')

@section('page-title', 'Tambah Pembayaran Baru')

@section('content')
<div class="page-wrapper">
    {{-- Header Card --}}
    <div class="page-header-card">
        <div class="page-header-left">
            <div class="page-title-with-icon">
                <i class="fa-solid fa-plus-circle page-title-icon"></i>
                <div>
                    <h1 class="page-title">Tambah Pembayaran Baru</h1>
                    <p class="page-subtitle">Catat pembayaran untuk memperbarui status tagihan pelanggan</p>
                </div>
            </div>
        </div>
        <div class="page-header-right">
            <a href="{{ route('admin.payments.index') }}" class="btn-secondary-action">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    {{-- Error Messages --}}
    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fa-solid fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- Form Card --}}
    <div class="page-card">
        <form action="{{ route('admin.payments.store') }}" method="POST" class="form-layout">
            @csrf

            <div class="form-section">
                <h3 class="form-section-title">Informasi Pembayaran</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="order_id" class="form-label required">Order</label>
                        <select name="order_id" id="order_id" class="form-select @error('order_id') is-invalid @enderror" required>
                            <option value="">Pilih Order</option>
                            @foreach($orders as $order)
                                <option value="{{ $order->id }}" 
                                        {{ old('order_id') == $order->id ? 'selected' : '' }}
                                        data-total="{{ $order->final_amount }}"
                                        data-paid="{{ $order->payments->sum('amount') }}">
                                    {{ $order->order_number }} - {{ $order->customer->name ?? 'N/A' }} - 
                                    Rp {{ number_format($order->final_amount, 0, ',', '.') }}
                                    @php
                                        $totalPaid = $order->payments->sum('amount');
                                        $remaining = $order->final_amount - $totalPaid;
                                    @endphp
                                    @if($remaining > 0)
                                        (Sisa: Rp {{ number_format($remaining, 0, ',', '.') }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @error('order_id')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                        <small class="form-hint">Pilih order yang akan dibayar</small>
                    </div>

                    <div class="form-group">
                        <label for="amount" class="form-label required">Jumlah Pembayaran (Rp)</label>
                        <input type="number" 
                               name="amount" 
                               id="amount" 
                               value="{{ old('amount') }}" 
                               class="form-input @error('amount') is-invalid @enderror" 
                               placeholder="Contoh: 50000" 
                               min="1" 
                               step="100" 
                               required>
                        @error('amount')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                        <small class="form-hint" id="remainingHint">Masukkan jumlah pembayaran</small>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="payment_method" class="form-label required">Metode Pembayaran</label>
                        <select name="payment_method" id="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                            <option value="">Pilih Metode</option>
                            <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>
                                <i class="fa-solid fa-money-bill"></i> Cash
                            </option>
                            <option value="transfer" {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>
                                <i class="fa-solid fa-building-columns"></i> Transfer Bank
                            </option>
                            <option value="ewallet" {{ old('payment_method') == 'ewallet' ? 'selected' : '' }}>
                                <i class="fa-solid fa-wallet"></i> E-Wallet
                            </option>
                            @foreach(['cod' => 'COD', 'qris' => 'QRIS', 'virtual_account' => 'Virtual Account'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('payment_method') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('payment_method')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="payment_date" class="form-label required">Tanggal Pembayaran</label>
                        <input type="date" 
                               name="payment_date" 
                               id="payment_date" 
                               value="{{ old('payment_date', date('Y-m-d')) }}" 
                               class="form-input @error('payment_date') is-invalid @enderror" 
                               required>
                        @error('payment_date')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3 class="form-section-title">Catatan (Opsional)</h3>
                
                <div class="form-group">
                    <label for="notes" class="form-label">Catatan Pembayaran</label>
                    <textarea name="notes" 
                              id="notes" 
                              rows="4" 
                              class="form-textarea @error('notes') is-invalid @enderror" 
                              placeholder="Contoh: Bayar via BCA, bukti transfer dikirim WA...">{{ old('notes') }}</textarea>
                    @error('notes')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                    <small class="form-hint">Tambahkan catatan jika diperlukan</small>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.payments.index') }}" class="btn-secondary-action">
                    <i class="fa-solid fa-times"></i>
                    <span>Batal</span>
                </a>
                <button type="submit" class="btn-primary-action">
                    <i class="fa-solid fa-save"></i>
                    <span>Simpan Pembayaran</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Update remaining amount hint when order is selected
    document.getElementById('order_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const total = parseFloat(selectedOption.dataset.total || 0);
        const paid = parseFloat(selectedOption.dataset.paid || 0);
        const remaining = total - paid;
        
        const hintElement = document.getElementById('remainingHint');
        if (remaining > 0) {
            hintElement.textContent = 'Sisa tagihan: Rp ' + remaining.toLocaleString('id-ID');
            hintElement.style.color = '#F59E0B';
            hintElement.style.fontWeight = '600';
            
            // Set suggested amount
            document.getElementById('amount').value = remaining;
        } else {
            hintElement.textContent = 'Order sudah lunas';
            hintElement.style.color = '#22C55E';
            hintElement.style.fontWeight = '600';
        }
    });
</script>
@endpush
@endsection
