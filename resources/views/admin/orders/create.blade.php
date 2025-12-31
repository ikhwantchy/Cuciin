@extends('layouts.admin')

@section('page-title', 'Buat Pesanan Baru')

@section('content')
<div class="page-wrapper">
    
    <form action="{{ route('admin.orders.store') }}" method="POST" id="createOrderForm">
        @csrf
        <div class="row g-4">
            {{-- LEFT COLUMN: Invoice & Items --}}
            <div class="col-lg-8">
                
                {{-- 1. Invoice Header Card (Blue Gradient) --}}
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 position-relative">
                    <div class="card-body p-4 text-white" style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);">
                        {{-- Decorators --}}
                        <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
                        <div style="position: absolute; bottom: -30px; left: -30px; width: 150px; height: 150px; background: rgba(255,255,255,0.05); border-radius: 50%;"></div>

                        <div class="position-relative" style="z-index: 2;">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="rounded-pill bg-white text-primary d-flex align-items-center justify-content-center shadow-sm" style="width: 48px; height: 48px; font-size: 1.5rem;">
                                    <i class="fa-solid fa-plus"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">Pesanan Baru</h5>
                                    <p class="mb-0 opacity-75 small">Buat pesanan laundry baru</p>
                                </div>
                            </div>
                            
                            {{-- Customer & Employee Info --}}
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="small text-uppercase opacity-75 fw-bold mb-2" style="font-size: 0.7rem; letter-spacing: 0.5px;">Pelanggan *</label>
                                    <select name="customer_id" id="customerSelect" class="form-select bg-white text-dark" required>
                                        <option value="">-- Pilih Pelanggan --</option>
                                        <option value="new">+ Pelanggan Baru (Walk-in)</option>
                                        @foreach(\App\Models\Customer::orderBy('name')->get() as $customer)
                                            <option value="{{ $customer->id }}" 
                                                    data-phone="{{ $customer->phone }}"
                                                    data-address="{{ $customer->address }}">
                                                {{ $customer->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="small text-uppercase opacity-75 fw-bold mb-2" style="font-size: 0.7rem; letter-spacing: 0.5px;">Kasir *</label>
                                    <select name="employee_id" class="form-select bg-white text-dark" required>
                                        <option value="">-- Pilih Kasir --</option>
                                        @foreach(\App\Models\Employee::where('status', 'active')->get() as $employee)
                                            <option value="{{ $employee->id }}" {{ auth()->user()->employee && auth()->user()->employee->id == $employee->id ? 'selected' : '' }}>
                                                {{ $employee->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- New Customer Fields (Hidden by default) --}}
                            <div id="newCustomerFields" class="mt-3" style="display: none;">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="small text-uppercase opacity-75 fw-bold mb-2" style="font-size: 0.7rem;">Nama Pelanggan *</label>
                                        <input type="text" name="customer_name" class="form-control bg-white text-dark" placeholder="Nama lengkap">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="small text-uppercase opacity-75 fw-bold mb-2" style="font-size: 0.7rem;">No. Telepon *</label>
                                        <input type="text" name="customer_phone" class="form-control bg-white text-dark" placeholder="08xxxxxxxxxx">
                                    </div>
                                    <div class="col-12">
                                        <label class="small text-uppercase opacity-75 fw-bold mb-2" style="font-size: 0.7rem;">Alamat</label>
                                        <textarea name="customer_address" class="form-control bg-white text-dark" rows="2" placeholder="Alamat lengkap"></textarea>
                                    </div>
                                </div>
                            </div>

                            {{-- Dates --}}
                            <div class="row g-3 mt-2">
                                <div class="col-md-6">
                                    <label class="small text-uppercase opacity-75 fw-bold mb-2" style="font-size: 0.7rem;">Tanggal Masuk *</label>
                                    <input type="date" name="pickup_date" class="form-control bg-white text-dark" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="small text-uppercase opacity-75 fw-bold mb-2" style="font-size: 0.7rem;">Estimasi Selesai</label>
                                    <input type="date" name="estimated_completion" class="form-control bg-white text-dark" value="{{ date('Y-m-d', strtotime('+2 days')) }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2. Items Section --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h6 class="fw-bold text-dark mb-0">Item Layanan</h6>
                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" id="addItemBtn">
                                <i class="fa-solid fa-plus me-1"></i> Tambah Item
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table align-middle" id="itemsTable">
                                <thead class="text-muted small text-uppercase fw-bold" style="font-size: 0.75rem;">
                                    <tr>
                                        <th style="min-width: 200px;">Nama Item</th>
                                        <th class="text-center" style="width: 150px;">Tarif</th>
                                        <th class="text-center" style="width: 120px;">Qty/Berat</th>
                                        <th class="text-end" style="width: 120px;">Total</th>
                                        <th style="width: 50px;"></th>
                                    </tr>
                                </thead>
                                <tbody id="itemsContainer">
                                    {{-- Items will be added dynamically --}}
                                </tbody>
                            </table>
                            <div id="emptyState" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-inbox fa-3x mb-3 opacity-25"></i>
                                <p class="mb-0">Belum ada item. Klik "Tambah Item" untuk memulai.</p>
                            </div>
                        </div>

                        {{-- Additional Fees --}}
                        <div class="row mt-4 pt-4 border-top g-3">
                            <div class="col-md-5">
                                <div>
                                    <label class="form-label small fw-bold text-muted mb-1">CATATAN ORDER</label>
                                    <textarea name="notes" class="form-control bg-light border-0 p-3 small" rows="2" style="resize: none; font-size: 0.85rem;" placeholder="Tambahkan catatan..."></textarea>
                                </div>
                            </div>
                            
                            <div class="col-md-6 offset-md-1">
                                <div class="d-flex justify-content-between mb-2 align-items-center">
                                    <span class="small text-muted">Biaya Admin</span>
                                    <div class="input-group input-group-sm" style="width: 140px;">
                                        <span class="input-group-text bg-white border-end-0">Rp</span>
                                        <input type="number" name="admin_fee" id="admin_fee" class="form-control border-start-0 text-end" value="0" placeholder="0">
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between mb-2 align-items-center">
                                    <span class="small text-muted">Biaya Antar</span>
                                    <div class="input-group input-group-sm" style="width: 140px;">
                                        <span class="input-group-text bg-white border-end-0">Rp</span>
                                        <input type="number" name="delivery_fee" id="delivery_fee" class="form-control border-start-0 text-end" value="0" placeholder="0">
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between mb-3 align-items-center">
                                    <span class="small text-success fw-medium">Diskon</span>
                                    <div class="input-group input-group-sm" style="width: 140px;">
                                        <span class="input-group-text bg-white border-end-0 text-success">Rp</span>
                                        <input type="number" name="discount" id="discount" class="form-control border-start-0 text-end text-success fw-bold" value="0" placeholder="0">
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                    <span class="fw-bold text-dark">Total Amount</span>
                                    <span class="fw-bold text-primary fs-5" id="final-total">Rp 0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT COLUMN: Summary & Actions --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        
                        <div class="mb-4">
                            <label class="small text-muted fw-bold mb-1">TOTAL TAGIHAN</label>
                            <h3 class="fw-bold text-dark mb-0" id="sidebar-total">Rp 0</h3>
                        </div>

                        <hr class="border-light my-4">

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.7rem;">Status Pesanan</label>
                            <select name="status" class="form-select border bg-light fw-medium">
                                <option value="menunggu_penjemputan">Menunggu Penjemputan</option>
                                <option value="sedang_dijemput">Sedang Dijemput</option>
                                <option value="sedang_ditimbang" selected>Sedang Ditimbang</option>
                                <option value="menunggu_pembayaran">Menunggu Pembayaran</option>
                                <option value="dalam_proses">Dalam Proses</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.7rem;">Status Pembayaran</label>
                            <select name="payment_status" class="form-select border bg-light fw-medium">
                                <option value="belum_dihitung" selected>Belum Dihitung</option>
                                <option value="belum_dibayar">Belum Dibayar</option>
                                <option value="lunas">Lunas</option>
                            </select>
                        </div>

                        {{-- Payment Method Selection --}}
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.7rem;">Metode Pembayaran</label>
                            <select name="payment_method" id="paymentMethodSelect" class="form-select border bg-light fw-medium">
                                <option value="">Belum Dipilih</option>
                                <option value="qris">QRIS</option>
                                <option value="cash">Cash</option>
                            </select>
                        </div>

                        {{-- Cash Payment Fields (Hidden by default) --}}
                        <div id="cashPaymentFields" style="display: none;">
                            <div class="card bg-light border-0 p-3 mb-3">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-dark mb-2">Nominal Dibayar</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white">Rp</span>
                                        <input type="number" 
                                               name="paid_amount" 
                                               id="paidAmount" 
                                               class="form-control text-end fw-bold" 
                                               placeholder="0"
                                               min="0"
                                               step="1000">
                                    </div>
                                    <small class="text-muted d-block mt-1">
                                        <i class="fa-solid fa-info-circle"></i> Masukkan nominal uang yang diterima
                                    </small>
                                </div>

                                <div class="mb-0">
                                    <label class="form-label small fw-bold text-dark mb-2">Kembalian</label>
                                    <div class="p-3 bg-white rounded-3 border">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="text-muted small">Kembalian:</span>
                                            <span class="fw-bold text-success fs-5" id="changeAmount">Rp 0</span>
                                        </div>
                                    </div>
                                    <div id="changeError" class="text-danger small mt-2" style="display: none;">
                                        <i class="fa-solid fa-exclamation-triangle"></i> Nominal dibayar kurang dari total tagihan!
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-light flex-fill py-2 fw-medium rounded-3 text-muted border">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary flex-fill py-2 fw-bold rounded-3 shadow-sm">
                                Buat Pesanan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- Modal Add Item --}}
<div class="modal fade" id="addItemModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Item Layanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Pilih Layanan</label>
                    <select class="form-select" id="newServiceSelect">
                        <option value="">-- Pilih Layanan --</option>
                        @foreach(\App\Models\Service::where('status', 'active')->get() as $service)
                            <option value="{{ $service->id }}" 
                                    data-name="{{ $service->name }}" 
                                    data-type="{{ $service->type }}"
                                    data-price-kg="{{ $service->price_per_kg }}"
                                    data-price-piece="{{ $service->price_per_piece }}">
                                {{ $service->name }} - {{ ucfirst($service->type) }} (Rp {{ number_format($service->type == 'kg' ? $service->price_per_kg : $service->price_per_piece) }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="confirmAddItem">Tambahkan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let itemIndex = 0;

document.addEventListener('DOMContentLoaded', function() {
    const addItemBtn = document.getElementById('addItemBtn');
    const addItemModal = new bootstrap.Modal(document.getElementById('addItemModal'));
    const confirmAddItemBtn = document.getElementById('confirmAddItem');
    const newServiceSelect = document.getElementById('newServiceSelect');
    const itemsContainer = document.getElementById('itemsContainer');
    const emptyState = document.getElementById('emptyState');
    const customerSelect = document.getElementById('customerSelect');
    const newCustomerFields = document.getElementById('newCustomerFields');

    // Customer Select Handler
    customerSelect.addEventListener('change', function() {
        if (this.value === 'new') {
            newCustomerFields.style.display = 'block';
            // Make new customer fields required
            newCustomerFields.querySelectorAll('input[name="customer_name"], input[name="customer_phone"]').forEach(input => {
                input.required = true;
            });
        } else {
            newCustomerFields.style.display = 'none';
            newCustomerFields.querySelectorAll('input, textarea').forEach(input => {
                input.required = false;
            });
        }
    });

    // Add Item Button
    addItemBtn.addEventListener('click', function() {
        addItemModal.show();
    });

    // Confirm Add Item
    confirmAddItemBtn.addEventListener('click', function() {
        const selectedOption = newServiceSelect.options[newServiceSelect.selectedIndex];
        
        if (!selectedOption.value) {
            alert('Pilih layanan terlebih dahulu');
            return;
        }

        const serviceId = selectedOption.value;
        const serviceName = selectedOption.dataset.name;
        const serviceType = selectedOption.dataset.type;
        const priceKg = selectedOption.dataset.priceKg;
        const pricePiece = selectedOption.dataset.pricePiece;
        const price = serviceType === 'kg' ? priceKg : pricePiece;

        const newRow = `
            <tr class="item-row" data-index="${itemIndex}">
                <td class="py-3">
                    <input type="hidden" name="items[${itemIndex}][service_id]" value="${serviceId}">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center text-primary" style="width: 40px; height: 40px; background-color: #f0f7ff;">
                            <i class="fa-solid fa-jug-detergent"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold text-dark small">${serviceName}</h6>
                            <small class="text-muted service-type" style="font-size: 0.75rem;">${serviceType.charAt(0).toUpperCase() + serviceType.slice(1)} Service</small>
                        </div>
                    </div>
                </td>
                <td class="text-center">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0 text-muted">Rp</span>
                        <input 
                            type="number" 
                            name="items[${itemIndex}][price]" 
                            class="form-control border-start-0 text-center fw-bold bg-light item-price" 
                            value="${price}"
                            readonly
                            required
                        >
                    </div>
                </td>
                <td class="text-center">
                    <input 
                        type="number" 
                        name="items[${itemIndex}][quantity]" 
                        class="form-control form-control-sm text-center fw-bold text-primary bg-alice-blue border-0 item-quantity" 
                        style="background-color: #eff6ff;"
                        step="${serviceType === 'piece' ? '1' : '0.1'}" 
                        min="${serviceType === 'piece' ? '1' : '0.1'}" 
                        value="${serviceType === 'piece' ? '1' : '0.5'}"
                        required
                        placeholder="0"
                    >
                </td>
                <td class="text-end">
                    <span class="fw-bold text-dark item-subtotal">Rp 0</span>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-link text-danger remove-item-btn" title="Hapus">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;

        itemsContainer.insertAdjacentHTML('beforeend', newRow);
        emptyState.style.display = 'none';
        itemIndex++;
        
        // Reset and close modal
        newServiceSelect.value = '';
        addItemModal.hide();
        
        // Recalculate
        calculateTotal();
        attachEventListeners();
    });

    // Remove Item
    function attachEventListeners() {
        document.querySelectorAll('.remove-item-btn').forEach(btn => {
            btn.replaceWith(btn.cloneNode(true));
        });
        
        document.querySelectorAll('.remove-item-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                if (confirm('Hapus item ini?')) {
                    this.closest('tr').remove();
                    if (itemsContainer.children.length === 0) {
                        emptyState.style.display = 'block';
                    }
                    calculateTotal();
                }
            });
        });

        document.querySelectorAll('.item-quantity').forEach(input => {
            input.replaceWith(input.cloneNode(true));
        });

        document.querySelectorAll('.item-quantity').forEach(input => {
            input.addEventListener('input', calculateTotal);
        });
    }

    // Calculate Total
    const adminFeeInput = document.getElementById('admin_fee');
    const deliveryFeeInput = document.getElementById('delivery_fee');
    const discountInput = document.getElementById('discount');

    function formatRupiah(amount) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
    }

    function calculateTotal() {
        let itemsTotal = 0;

        // Calculate each item
        document.querySelectorAll('.item-row').forEach(row => {
            const price = parseFloat(row.querySelector('.item-price').value) || 0;
            const quantity = parseFloat(row.querySelector('.item-quantity').value) || 0;
            const subtotal = price * quantity;
            
            row.querySelector('.item-subtotal').textContent = formatRupiah(subtotal);
            itemsTotal += subtotal;
        });

        const adminFee = parseFloat(adminFeeInput?.value) || 0;
        const deliveryFee = parseFloat(deliveryFeeInput?.value) || 0;
        const discount = parseFloat(discountInput?.value) || 0;

        const total = itemsTotal + adminFee + deliveryFee - discount;

        // Update displays
        if(document.getElementById('final-total')) {
            document.getElementById('final-total').textContent = formatRupiah(total);
        }
        if(document.getElementById('sidebar-total')) {
            document.getElementById('sidebar-total').textContent = formatRupiah(total);
        }
    }

    // Attach listeners
    if(adminFeeInput) {
        adminFeeInput.addEventListener('input', calculateTotal);
        deliveryFeeInput.addEventListener('input', calculateTotal);
        discountInput.addEventListener('input', calculateTotal);
    }
    
    // Payment Method Handler
    const paymentMethodSelect = document.getElementById('paymentMethodSelect');
    const cashPaymentFields = document.getElementById('cashPaymentFields');
    const paidAmountInput = document.getElementById('paidAmount');
    const changeAmountDisplay = document.getElementById('changeAmount');
    const changeError = document.getElementById('changeError');
    let currentTotal = 0;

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
                    paidAmountInput.value = '';
                }
                calculateChange();
            }
        });
    }

    // Calculate Change
    function calculateChange() {
        if (!paidAmountInput || paymentMethodSelect.value !== 'cash') {
            if (changeAmountDisplay) changeAmountDisplay.textContent = 'Rp 0';
            if (changeError) changeError.style.display = 'none';
            return;
        }

        const paidAmount = parseFloat(paidAmountInput.value) || 0;
        const change = paidAmount - currentTotal;

        if (changeAmountDisplay) {
            changeAmountDisplay.textContent = formatRupiah(Math.max(0, change));
        }

        if (changeError) {
            if (paidAmount > 0 && paidAmount < currentTotal) {
                changeError.style.display = 'block';
            } else {
                changeError.style.display = 'none';
            }
        }
    }

    // Update calculateTotal to store current total and trigger change calculation
    const originalCalculateTotal = calculateTotal;
    calculateTotal = function() {
        originalCalculateTotal();
        
        // Get the current total
        const totalText = document.getElementById('sidebar-total')?.textContent || 'Rp 0';
        currentTotal = parseFloat(totalText.replace(/[^0-9]/g, '')) || 0;
        
        // Recalculate change
        calculateChange();
    };

    // Paid amount input listener
    if (paidAmountInput) {
        paidAmountInput.addEventListener('input', calculateChange);
    }
    
    // Form validation
    document.getElementById('createOrderForm').addEventListener('submit', function(e) {
        if (itemsContainer.children.length === 0) {
            e.preventDefault();
            alert('Tambahkan minimal 1 item layanan!');
            return false;
        }

        // Validate cash payment
        if (paymentMethodSelect && paymentMethodSelect.value === 'cash') {
            const paidAmount = parseFloat(paidAmountInput.value) || 0;
            if (paidAmount < currentTotal) {
                e.preventDefault();
                alert('Nominal dibayar tidak boleh kurang dari total tagihan!');
                paidAmountInput.focus();
                return false;
            }
        }
    });
});
</script>
<style>
.bg-alice-blue { background-color: #f0f7ff !important; }
textarea { resize: none; }
</style>
@endpush
