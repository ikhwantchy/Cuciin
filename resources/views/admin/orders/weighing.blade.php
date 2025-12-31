@extends('layouts.admin')

@section('page-title', 'Input Penimbangan')

@section('content')
<div class="page-wrapper">
    <form action="{{ route('admin.orders.weigh.store', $order) }}" method="POST">
        @csrf
        
        <div class="row g-4">
            {{-- COLUMN 1: Main Content --}}
            <div class="col-lg-8">
                
                {{-- 1. Gradient Header Card --}}
                <div class="invoice-header-card shadow-sm mb-4">
                    <div class="glass-decoration circle-1"></div>
                    <div class="glass-decoration circle-2"></div>
                    
                    <div class="d-flex justify-content-between position-relative z-10">
                        <div class="d-flex align-items-center gap-4">
                            <div class="header-icon-box">
                                <i class="fa-solid fa-scale-balanced"></i>
                            </div>
                            <div>
                                <h6 class="text-white-50 text-uppercase mb-1 tracking-wider" style="font-size: 0.75rem; letter-spacing: 1px;">Order Number</h6>
                                <h2 class="text-white mb-0 fw-bold">{{ $order->order_number }}</h2>
                            </div>
                        </div>
                        <div class="text-end">
                            <h6 class="text-white-50 text-uppercase mb-1 tracking-wider" style="font-size: 0.75rem; letter-spacing: 1px;">Tanggal Order</h6>
                            <h5 class="text-white mb-0 fw-semibold">{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y') }}</h5>
                        </div>
                    </div>
                </div>

                {{-- 2. Item Details & Inputs --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        
                        {{-- Customer Info Section (Moved here) --}}
                        <div class="d-flex align-items-center gap-3 mb-4 pb-4 border-bottom">
                            <div class="avatar-md rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-sm" style="width: 50px; height: 50px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); font-size: 20px;">
                                {{ substr($order->customer->name, 0, 1) }}
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold text-dark mb-0">{{ $order->customer->name }}</h6>
                                <small class="text-muted">{{ $order->customer->phone }}</small>
                            </div>
                            <div class="text-end">
                                <small class="text-muted d-block">Alamat</small>
                                <span class="text-dark fw-medium small">{{ Str::limit($order->customer->address ?? '-', 40) }}</span>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h6 class="fw-bold mb-0 text-dark text-uppercase small ls-1">Item Layanan</h6>
                            <span class="badge bg-light text-primary border px-3 py-1 rounded-pill small">
                                {{ $order->items->first()->service->name }}
                            </span>
                        </div>

                        {{-- Table Header --}}
                        <div class="row g-0 bg-light rounded-3 p-2 mb-3 text-muted fw-bold small text-uppercase" style="letter-spacing: 0.5px; font-size: 0.75rem;">
                            <div class="col-6 ps-2">Item</div>
                            <div class="col-2 text-center">Harga/Kg</div>
                            <div class="col-2 text-center">Berat</div>
                            <div class="col-2 text-end pe-2">Total</div>
                        </div>

                        {{-- Item Row --}}
                        <div class="row g-0 align-items-center p-2 mb-4 border-bottom pb-4">
                            {{-- Item Info --}}
                            <div class="col-6">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center text-primary bg-alice-blue" style="width: 40px; height: 40px;">
                                        <i class="fa-solid fa-shirt"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold text-dark small">{{ $order->items->first()->service->name }}</h6>
                                        <small class="text-muted" style="font-size: 0.75rem;">Reguler</small>
                                    </div>
                                </div>
                            </div>
                            
                            {{-- Price --}}
                            <div class="col-2 text-center px-1">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light border-end-0 px-1 text-muted small">Rp</span>
                                    <input 
                                        type="number" 
                                        name="price_per_kg" 
                                        id="price_per_kg" 
                                        class="form-control form-control-sm border-start-0 text-center fw-bold small bg-light"
                                        value="{{ (isset($freshPrice) && $freshPrice > 0) ? $freshPrice : ($order->items->first()->service->price ?? 0) }}"
                                        required
                                    >
                                </div>
                            </div>
                            
                            {{-- Input Weight --}}
                            <div class="col-2 px-1">
                                <input 
                                    type="number" 
                                    name="actual_weight" 
                                    id="actual_weight" 
                                    class="form-control form-control-sm text-center fw-bold text-primary bg-alice-blue border-primary-subtle" 
                                    step="0.1" 
                                    min="0.1" 
                                    max="999.99"
                                    value="{{ old('actual_weight', $order->actual_weight) }}"
                                    required
                                    placeholder="0"
                                >
                            </div>
                            
                            {{-- Total --}}
                            <div class="col-2 text-end">
                                <span class="fw-bold text-dark small" id="item-total">Rp 0</span>
                            </div>
                        </div>

                        {{-- Calculations & Notes --}}
                        <div class="row g-4">
                            {{-- Fees --}}
                            <div class="col-md-7">
                                <h6 class="text-muted small fw-bold text-uppercase mb-3">Biaya Tambahan</h6>
                                <div class="mb-2 row align-items-center">
                                    <label class="col-sm-4 col-form-label text-muted small">Biaya Admin</label>
                                    <div class="col-sm-8">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-light border-end-0">Rp</span>
                                            <input type="number" name="admin_fee" id="admin_fee" class="form-control border-start-0" value="{{ old('admin_fee', $order->admin_fee ?? 0) }}" placeholder="0">
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-2 row align-items-center">
                                    <label class="col-sm-4 col-form-label text-muted small">Biaya Antar</label>
                                    <div class="col-sm-8">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-light border-end-0">Rp</span>
                                            <input type="number" name="delivery_fee" id="delivery_fee" class="form-control border-start-0" value="{{ old('delivery_fee', $order->delivery_fee ?? 0) }}" placeholder="0">
                                        </div>
                                    </div>
                                </div>
                                <div class="row align-items-center">
                                    <label class="col-sm-4 col-form-label text-success small fw-bold">Diskon (-)</label>
                                    <div class="col-sm-8">
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-light border-end-0 text-success">Rp</span>
                                            <input type="number" name="discount" id="discount" class="form-control border-start-0 text-success fw-bold" value="{{ old('discount', $order->discount ?? 0) }}" placeholder="0">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Notes --}}
                            <div class="col-md-5">
                                <label class="form-label text-muted small fw-bold text-uppercase mb-2">Catatan</label>
                                <textarea name="notes" class="form-control bg-light border-0 p-3 small" rows="4" style="border-radius: 8px; resize: none;" placeholder="Catatan order...">{{ old('notes', $order->notes) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- COLUMN 2: Sidebar --}}
            <div class="col-lg-4">
                {{-- Order Status/Total Card --}}
                <div class="card border-0 shadow-sm rounded-4 mb-3">
                    <div class="card-body p-4">
                        <h6 class="text-muted small fw-bold text-uppercase mb-3">Total Tagihan</h6>
                        <h2 class="fw-bold text-primary mb-3" id="sidebar-total">Rp 0</h2>
                        
                        <div class="d-flex align-items-center justify-content-between p-3 bg-light rounded-3 mb-0">
                            <span class="small text-muted fw-bold">STATUS</span>
                            <span class="badge bg-warning text-dark border border-warning-subtle rounded-pill">
                                Belum Dibayar
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons (Side by Side) --}}
                <div class="row g-2">
                    <div class="col-6">
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-light w-100 py-2 fw-bold text-muted border">
                            Batal
                        </a>
                    </div>
                    <div class="col-6">
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">
                            Simpan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
/* Custom component styles */
.invoice-header-card {
    background: linear-gradient(135deg, #005ceb 0%, #0044bd 100%); 
    border-radius: 20px; 
    padding: 2rem; 
    color: white; 
    position: relative; 
    overflow: hidden;
}

.glass-decoration {
    position: absolute;
    background: rgba(255,255,255,0.08);
    border-radius: 50%;
}
.circle-1 { top: -60px; right: -60px; width: 240px; height: 240px; }
.circle-2 { bottom: -40px; left: 20px; width: 120px; height: 120px; }

.header-icon-box {
    width: 56px; 
    height: 56px; 
    background: rgba(255,255,255,0.2); 
    border-radius: 16px; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    font-size: 24px;
    backdrop-filter: blur(4px);
}

.bg-alice-blue { background-color: #f0f7ff; }

/* Input focus ring custom */
.focus-ring:focus {
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
    border-color: #3b82f6 !important;
}

/* Hover effects */
.hover-scale { transition: transform 0.2s; }
.hover-scale:hover { transform: translateY(-2px); }
.hover-bg-light:hover { background-color: #f8f9fa; }

/* Remove number input arrows */
input[type=number]::-webkit-inner-spin-button, 
input[type=number]::-webkit-outer-spin-button { 
  -webkit-appearance: none; 
  margin: 0; 
}
</style>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Remove static price, use dynamic input
    const weightInput = document.getElementById('actual_weight');
    const priceInput = document.getElementById('price_per_kg');
    const adminFeeInput = document.getElementById('admin_fee');
    const deliveryFeeInput = document.getElementById('delivery_fee');
    const discountInput = document.getElementById('discount');

    function formatRupiah(amount) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
    }

    function calculateTotal() {
        const weight = parseFloat(weightInput.value) || 0;
        const pricePerKg = parseFloat(priceInput.value) || 0; // Get from input
        const adminFee = parseFloat(adminFeeInput.value) || 0;
        const deliveryFee = parseFloat(deliveryFeeInput.value) || 0;
        const discount = parseFloat(discountInput.value) || 0;

        const subtotal = weight * pricePerKg;
        const total = subtotal + adminFee + deliveryFee - discount;

        // Update Item Total and Final Totals
        const formattedTotal = formatRupiah(total);
        if(document.getElementById('item-total')) {
            document.getElementById('item-total').textContent = formatRupiah(subtotal);
        }
        if(document.getElementById('sidebar-total')) {
            document.getElementById('sidebar-total').textContent = formatRupiah(total);
        }
    }

    // Calculate on input change
    weightInput.addEventListener('input', calculateTotal);
    priceInput.addEventListener('input', calculateTotal); // Add listener to price
    adminFeeInput.addEventListener('input', calculateTotal);
    deliveryFeeInput.addEventListener('input', calculateTotal);
    discountInput.addEventListener('input', calculateTotal);

    // Initial calculation
    calculateTotal();
});
</script>
@endpush
@endsection
