@extends('layouts.admin')

@section('page-title', 'Detail Pesanan')

@section('content')
<div class="page-wrapper">
    
    <form action="{{ route('admin.orders.weigh.store', $order) }}" method="POST" id="weighingForm">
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

                        <div class="d-flex justify-content-between position-relative" style="z-index: 2;">
                            <div>
                                <div class="d-flex align-items-center gap-3 mb-4">
                                    <div class="rounded-pill bg-white text-primary d-flex align-items-center justify-content-center shadow-sm" style="width: 48px; height: 48px; font-size: 1.5rem;">
                                        <i class="fa-solid fa-shirt"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0 fw-bold">Detail Pesanan</h5>
                                        <p class="mb-0 opacity-75 small">{{ $order->order_number }}</p>
                                    </div>
                                </div>
                                
                                <div class="row g-4">
                                    <div class="col-auto">
                                        <small class="text-uppercase opacity-75 fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px;">Tanggal Masuk</small>
                                        <p class="mb-0 fw-medium mt-1">{{ \Carbon\Carbon::parse($order->pickup_date)->format('d M Y') }}</p>
                                    </div>
                                    <div class="col-auto">
                                        <small class="text-uppercase opacity-75 fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px;">Estimasi Selesai</small>
                                        <p class="mb-0 fw-medium mt-1">
                                            @if($order->estimated_completion)
                                                {{ \Carbon\Carbon::parse($order->estimated_completion)->format('d M Y') }}
                                            @elseif($order->calculated_estimation)
                                                {{ $order->calculated_estimation->format('d M Y') }} <span class="opacity-75 small">(Est)</span>
                                            @else
                                                -
                                            @endif
                                        </p>
                                    </div>
                                    <div class="col-auto">
                                        <small class="text-uppercase opacity-75 fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px;">Kasir</small>
                                        <p class="mb-0 fw-medium mt-1">{{ $order->employee->name ?? 'Admin' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end">
                                <small class="text-uppercase opacity-75 fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px;">Billed To</small>
                                <h5 class="fw-bold mt-2 mb-1">{{ $order->customer->name ?? 'Tamu' }}</h5>
                                <p class="mb-0 opacity-75 small">{{ $order->customer->address ?? 'Alamat tidak tersedia' }}</p>
                                <p class="mb-0 opacity-75 small">+62 {{ $order->customer->phone ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2. Items & Weighing Form --}}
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
                                    @foreach($order->items as $index => $item)
                                    <tr class="item-row" data-index="{{ $index }}">
                                        <td class="py-3">
                                            <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item->id }}">
                                            <input type="hidden" name="items[{{ $index }}][service_id]" value="{{ $item->service_id }}">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="rounded-3 d-flex align-items-center justify-content-center text-primary" style="width: 40px; height: 40px; background-color: #f0f7ff;">
                                                    <i class="fa-solid fa-jug-detergent"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0 fw-bold text-dark small">{{ $item->service->name ?? 'Layanan' }}</h6>
                                                    <small class="text-muted service-type" style="font-size: 0.75rem;">{{ ucfirst($item->service->type ?? 'kg') }} Service</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text bg-light border-end-0 text-muted">Rp</span>
                                                <input 
                                                    type="number" 
                                                    name="items[{{ $index }}][price]" 
                                                    class="form-control border-start-0 text-center fw-bold bg-light item-price" 
                                                    value="{{ $item->service->type == 'kg' ? ($item->service->price_per_kg ?? 0) : ($item->service->price_per_piece ?? 0) }}"
                                                    readonly
                                                    required
                                                >
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            @php
                                                // Get the correct value based on service type
                                                $displayQty = ($item->service->type ?? 'kg') == 'piece' 
                                                    ? $item->quantity 
                                                    : ($item->weight > 0 ? $item->weight : $item->quantity);
                                            @endphp
                                            <input 
                                                type="number" 
                                                name="items[{{ $index }}][quantity]" 
                                                class="form-control form-control-sm text-center fw-bold text-primary bg-alice-blue border-0 item-quantity" 
                                                style="background-color: #eff6ff;"
                                                step="{{ $item->service->type == 'piece' ? '1' : '0.1' }}" 
                                                min="{{ $item->service->type == 'piece' ? '1' : '0.1' }}" 
                                                value="{{ old('items.'.$index.'.quantity', $displayQty) }}"
                                                required
                                                placeholder="0"
                                            >
                                        </td>
                                        <td class="text-end">
                                            <span class="fw-bold text-dark item-subtotal">Rp {{ number_format($item->total_price ?? 0, 0, ',', '.') }}</span>
                                        </td>
                                        <td class="text-center">
                                            @if($loop->index > 0)
                                            <button type="button" class="btn btn-sm btn-link text-danger remove-item-btn" title="Hapus">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Additional Fees --}}
                        <div class="row mt-4 pt-4 border-top g-3">
                            <div class="col-md-5">
                                <div>
                                    <label class="form-label small fw-bold text-muted mb-1">CATATAN ORDER</label>
                                    <textarea name="notes" class="form-control bg-light border-0 p-3 small" rows="2" style="resize: none; font-size: 0.85rem;" placeholder="Tambahkan catatan...">{{ old('notes', $order->notes) }}</textarea>
                                </div>
                            </div>
                            
                            <div class="col-md-6 offset-md-1">
                                <div class="d-flex justify-content-between mb-2 align-items-center">
                                    <span class="small text-muted">Biaya Admin</span>
                                    <div class="input-group input-group-sm" style="width: 140px;">
                                        <span class="input-group-text bg-white border-end-0">Rp</span>
                                        <input type="number" name="admin_fee" id="admin_fee" class="form-control border-start-0 text-end" value="{{ old('admin_fee', $order->admin_fee ?? 0) }}" placeholder="0">
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between mb-2 align-items-center">
                                    <span class="small text-muted">Biaya Antar</span>
                                    <div class="input-group input-group-sm" style="width: 140px;">
                                        <span class="input-group-text bg-white border-end-0">Rp</span>
                                        <input type="number" name="delivery_fee" id="delivery_fee" class="form-control border-start-0 text-end" value="{{ old('delivery_fee', $order->delivery_fee ?? 0) }}" placeholder="0">
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between mb-3 align-items-center">
                                    <span class="small text-success fw-medium">Diskon</span>
                                    <div class="input-group input-group-sm" style="width: 140px;">
                                        <span class="input-group-text bg-white border-end-0 text-success">Rp</span>
                                        <input type="number" name="discount" id="discount" class="form-control border-start-0 text-end text-success fw-bold" value="{{ old('discount', $order->discount ?? 0) }}" placeholder="0">
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                    <span class="fw-bold text-dark">Total Amount</span>
                                    <span class="fw-bold text-primary fs-5" id="final-total">Rp {{ number_format($order->final_amount ?? 0, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                 {{-- Payment Verification Section --}}
                @if($order->payment_status == 'menunggu_verifikasi' && $order->payment_proof_path)
                    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-primary-subtle border-primary border-start border-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold text-dark mb-3">Verifikasi Pembayaran</h6>
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <a href="{{ asset('storage/' . $order->payment_proof_path) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $order->payment_proof_path) }}" alt="Bukti Transfer" class="img-fluid rounded shadow-sm border">
                                    </a>
                                </div>
                                <div class="col-md-8">
                                    <p class="mb-3 text-muted small">Pelanggan telah mengupload bukti pembayaran. Silakan cek bukti transfer.</p>
                                    <div class="alert alert-info py-2 small">
                                        <i class="fa-solid fa-info-circle me-1"></i>
                                        Untuk memverifikasi, ubah Status Pembayaran menjadi <strong>Lunas</strong> dan klik Simpan.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- RIGHT COLUMN: Status & Actions --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        
                        <div class="d-flex align-items-center justify-content-between mb-4">
                             <div>
                                <label class="small text-muted fw-bold mb-1">TOTAL TAGIHAN</label>
                                <h3 class="fw-bold text-dark mb-0" id="sidebar-total">Rp {{ number_format($order->final_amount ?? 0, 0, ',', '.') }}</h3>
                             </div>
                             <div class="text-end">
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3">
                                    {{ ucfirst($order->status) }}
                                </span>
                             </div>
                        </div>

                        <hr class="border-light my-4">

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.7rem;">Update Status Pesanan</label>
                            <select name="status" class="form-select border bg-light fw-medium">
                                <option value="diterima" {{ $order->status == 'diterima' ? 'selected' : '' }}>Diterima</option>
                                <option value="dalam_pengerjaan" {{ $order->status == 'dalam_pengerjaan' ? 'selected' : '' }}>Dalam Pengerjaan</option>
                                <option value="siap_diambil_diantar" {{ $order->status == 'siap_diambil_diantar' ? 'selected' : '' }}>Siap Diambil/Diantar</option>
                                <option value="dalam_pengantaran" {{ $order->status == 'dalam_pengantaran' ? 'selected' : '' }}>Dalam Pengantaran</option>
                                <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="batal" {{ $order->status == 'batal' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.7rem;">Update Status Pembayaran</label>
                            <select name="payment_status" class="form-select border bg-light fw-medium">
                                <option value="belum_dihitung" {{ $order->payment_status == 'belum_dihitung' ? 'selected' : '' }}>Belum Dihitung</option>
                                <option value="belum_dibayar" {{ $order->payment_status == 'belum_dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                                <option value="menunggu_verifikasi" {{ $order->payment_status == 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                                <option value="lunas" {{ $order->payment_status == 'lunas' ? 'selected' : '' }}>Lunas</option>
                                <option value="ditolak" {{ $order->payment_status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>

                        {{-- Payment Method --}}
                        {{-- Payment Method - Only for OFFLINE orders (created by admin) --}}
                        @php
                            // Detect if order is ONLINE (created by customer) or OFFLINE (created by admin)
                            // Online orders: customer creates via their dashboard, payment via Midtrans
                            // Offline orders: admin creates, payment can be cash/manual
                            $isOnlineOrder = $order->customer && !$order->employee_id; // Customer order without employee
                        @endphp
                        
                        @if(!$isOnlineOrder)
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.7rem;">Metode Pembayaran (Offline)</label>
                            <select name="payment_method" id="paymentMethodSelect" class="form-select border bg-light fw-medium">
                                <option value="">Belum Dipilih</option>
                                <option value="qris" {{ $order->midtrans_payment_type == 'qris' ? 'selected' : '' }}>QRIS</option>
                                <option value="cash" {{ ($order->paid_amount && !$order->midtrans_payment_type) ? 'selected' : '' }}>Cash</option>
                            </select>
                        </div>
                        @else
                        <div class="mb-3">
                            <div class="alert alert-info" style="font-size: 0.875rem; padding: 0.75rem;">
                                <i class="fa-solid fa-info-circle"></i> 
                                <strong>Order Online:</strong> Customer akan memilih metode pembayaran sendiri melalui aplikasi.
                            </div>
                        </div>
                        @endif

                        {{-- QRIS Payment Fields --}}
                        <div id="qrisPaymentFields" style="display: {{ $order->midtrans_payment_type == 'qris' ? 'block' : 'none' }};">
                            <div class="card bg-light border-0 p-3 mb-3">
                                <div id="qrisLoading" class="text-center py-3" style="display: none;">
                                    <div class="spinner-border spinner-border-sm text-primary" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <p class="small text-muted mt-2 mb-0">Generating QR Code...</p>
                                </div>

                                <div id="qrisDisplay" style="display: {{ $order->midtrans_transaction_id ? 'block' : 'none' }};">
                                    <div class="text-center mb-2">
                                        <div id="qrCodeContainer" class="bg-white p-3 rounded border d-inline-block">
                                            <!-- QR Code will be inserted here -->
                                        </div>
                                    </div>
                                    <div class="alert alert-info py-2 small mb-2">
                                        <i class="fa-solid fa-qrcode"></i> Scan QR Code dengan aplikasi pembayaran
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="small text-muted">Status:</span>
                                        <span id="qrisStatus" class="badge bg-warning">Menunggu Pembayaran</span>
                                    </div>
                                    <button type="button" id="checkQrisBtn" class="btn btn-sm btn-outline-primary w-100 mt-2">
                                        <i class="fa-solid fa-sync"></i> Cek Status
                                    </button>
                                </div>

                                <div id="qrisError" class="alert alert-danger py-2 small" style="display: none;">
                                    <i class="fa-solid fa-exclamation-triangle"></i> <span id="qrisErrorMessage"></span>
                                </div>
                            </div>
                        </div>

                        {{-- Cash Payment Fields --}}
                        <div id="cashPaymentFields" style="display: {{ ($order->paid_amount && !$order->midtrans_payment_type) ? 'block' : 'none' }};">
                            <div class="card bg-light border-0 p-3 mb-3">
                                <div class="mb-2">
                                    <label class="form-label small fw-bold mb-1">Nominal Dibayar</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" 
                                               name="paid_amount" 
                                               id="paidAmount" 
                                               class="form-control text-end fw-bold" 
                                               value="{{ $order->paid_amount }}"
                                               placeholder="0"
                                               min="0"
                                               step="1000">
                                    </div>
                                </div>
                                <div class="mb-0">
                                    <label class="form-label small fw-bold mb-1">Kembalian</label>
                                    <div class="p-2 bg-white rounded border text-center">
                                        <span class="fw-bold text-success" id="changeAmount">Rp {{ number_format(max(0, ($order->change_amount ?? 0)), 0, ',', '.') }}</span>
                                    </div>
                                    <div id="changeError" class="text-danger small mt-1" style="display: none;">
                                        <i class="fa-solid fa-exclamation-triangle"></i> Nominal kurang!
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2">
                             <a href="{{ route('admin.orders.index') }}" class="btn btn-light flex-fill py-2 fw-medium rounded-3 text-muted border">
                                Kembali
                            </a>
                            <button type="submit" class="btn btn-primary flex-fill py-2 fw-bold rounded-3 shadow-sm">
                                Simpan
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
                                {{ $service->name }} - {{ ucfirst($service->type) }}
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

{{-- QRIS Payment Modal - Inline for guaranteed rendering --}}
<div class="modal fade" id="qrisModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" style="position: fixed; z-index: 9999;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            {{-- Header --}}
            <div class="modal-header border-0 pb-0" style="background: linear-gradient(135deg, #005ceb 0%, #0047b3 100%);">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" id="closeQrisModal"></button>
            </div>
            
            {{-- Body --}}
            <div class="modal-body text-center px-4 pb-4" style="background: linear-gradient(135deg, #005ceb 0%, #0047b3 100%);">
                {{-- Loading State --}}
                <div id="qrisModalLoading" style="display: none;">
                    <div class="spinner-border text-white mb-3" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="text-white mb-0">Generating QR Code...</p>
                </div>

                {{-- QR Code Display --}}
                <div id="qrisModalDisplay" style="display: none;">
                    {{-- Success Icon --}}
                    <div class="mb-3">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-white shadow-sm" style="width: 80px; height: 80px;">
                            <i class="fa-solid fa-qrcode" style="font-size: 2.5rem; color: #005ceb;"></i>
                        </div>
                    </div>

                    <h4 class="text-white fw-bold mb-2">Scan QR Code</h4>
                    <p class="text-white opacity-75 mb-4">Scan dengan aplikasi e-wallet Anda</p>

                    {{-- QR Code Container --}}
                    <div class="bg-white rounded-4 p-4 mb-4 shadow-lg mx-auto" style="max-width: 280px; overflow: hidden; border-radius: 20px;">
                        <div id="qrCodeModalContainer" class="d-flex justify-content-center"></div>
                    </div>

                    {{-- Order Details Card --}}
                    <div class="card border-0 shadow-sm mx-auto" style="max-width: 350px; border-radius: 16px;">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                <span class="text-muted small">Order ID</span>
                                <span class="fw-bold">{{ $order->order_number }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                <span class="text-muted small">Payment Method</span>
                                <span class="fw-bold">QRIS</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                <span class="text-muted small">Date & Time</span>
                                <span class="fw-bold small">{{ now()->format('d/m/y H:i') }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted">Total</span>
                                <span class="fw-bold fs-5" style="color: #005ceb;">Rp {{ number_format($order->final_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Status Badge --}}
                    <div class="mt-3">
                        <span id="qrisModalStatus" class="badge bg-warning px-4 py-2 rounded-pill">
                            <i class="fa-solid fa-clock me-1"></i> Menunggu Pembayaran
                        </span>
                    </div>

                    {{-- Check Status Button --}}
                    <button type="button" id="checkQrisModalBtn" class="btn btn-light btn-sm mt-3 rounded-pill px-4">
                        <i class="fa-solid fa-sync me-1"></i> Cek Status
                    </button>
                </div>

                {{-- Error State --}}
                <div id="qrisModalError" class="alert alert-danger" style="display: none;">
                    <i class="fa-solid fa-exclamation-triangle me-2"></i>
                    <span id="qrisModalErrorMessage"></span>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
let itemIndex = {{ $order->items->count() }};

document.addEventListener('DOMContentLoaded', function() {
    const addItemBtn = document.getElementById('addItemBtn');
    const addItemModal = new bootstrap.Modal(document.getElementById('addItemModal'));
    const confirmAddItemBtn = document.getElementById('confirmAddItem');
    const newServiceSelect = document.getElementById('newServiceSelect');
    const itemsContainer = document.getElementById('itemsContainer');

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
                    <input type="hidden" name="items[${itemIndex}][is_new]" value="1">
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
                        value="0"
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
    attachEventListeners();
    
    if(adminFeeInput) {
        adminFeeInput.addEventListener('input', calculateTotal);
        deliveryFeeInput.addEventListener('input', calculateTotal);
        discountInput.addEventListener('input', calculateTotal);
    }
    
    // QRIS Payment Handling - Define variables first
    const qrisPaymentFields = document.getElementById('qrisPaymentFields');
    const qrisLoading = document.getElementById('qrisLoading');
    const qrisDisplay = document.getElementById('qrisDisplay');
    const qrisError = document.getElementById('qrisError');
    const qrCodeContainer = document.getElementById('qrCodeContainer');
    const checkQrisBtn = document.getElementById('checkQrisBtn');
    let qrisCheckInterval;

    // Debug: Check if elements are found
    console.log('QRIS Elements Check:');
    console.log('- qrisPaymentFields:', qrisPaymentFields);
    console.log('- qrisLoading:', qrisLoading);
    console.log('- qrisDisplay:', qrisDisplay);
    console.log('- qrisError:', qrisError);
    console.log('- qrCodeContainer:', qrCodeContainer);
    console.log('- checkQrisBtn:', checkQrisBtn);

    // Payment Method Handler
    const paymentMethodSelect = document.getElementById('paymentMethodSelect');
    const cashPaymentFields = document.getElementById('cashPaymentFields');
    const paidAmountInput = document.getElementById('paidAmount');
    const changeAmountDisplay = document.getElementById('changeAmount');
    const changeError = document.getElementById('changeError');

    if (paymentMethodSelect) {
        paymentMethodSelect.addEventListener('change', function() {
            console.log('Payment method changed to:', this.value); // Debug
            
            if (this.value === 'cash') {
                if (cashPaymentFields) cashPaymentFields.style.display = 'block';
                if (qrisPaymentFields) qrisPaymentFields.style.display = 'none';
            } else if (this.value === 'qris') {
                if (cashPaymentFields) cashPaymentFields.style.display = 'none';
                if (qrisPaymentFields) qrisPaymentFields.style.display = 'block';
                
                // Always generate QRIS when selected
                console.log('QRIS selected, generating...'); // Debug
                generateQRIS();
            } else {
                if (cashPaymentFields) cashPaymentFields.style.display = 'none';
                if (qrisPaymentFields) qrisPaymentFields.style.display = 'none';
            }
        });
    }

    function generateQRIS() {
        console.log('generateQRIS called');
        
        // Check if modal exists
        const qrisModalElement = document.getElementById('qrisModal');
        if (!qrisModalElement) {
            console.error('qrisModal element not found in DOM');
            return;
        }

        console.log('Modal element found:', qrisModalElement);

        // Show modal
        const qrisModal = new bootstrap.Modal(qrisModalElement);
        qrisModal.show();

        // Get modal elements
        const modalLoading = document.getElementById('qrisModalLoading');
        const modalDisplay = document.getElementById('qrisModalDisplay');
        const modalError = document.getElementById('qrisModalError');
        const modalQrContainer = document.getElementById('qrCodeModalContainer');

        console.log('Modal elements:', {
            modalLoading,
            modalDisplay,
            modalError,
            modalQrContainer
        });

        if (!modalLoading || !modalDisplay || !modalError || !modalQrContainer) {
            console.error('Missing modal elements');
            // Show error in modal body
            const modalBody = qrisModalElement.querySelector('.modal-body');
            if (modalBody) {
                modalBody.innerHTML = '<div class="alert alert-danger">Error: Modal elements not found. Please refresh the page.</div>';
            }
            return;
        }

        console.log('Starting QRIS generation...');
        modalLoading.style.display = 'block';
        modalDisplay.style.display = 'none';
        modalError.style.display = 'none';

        const url = '{{ route("admin.orders.generate-qris", $order) }}';
        console.log('Fetching:', url);

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('QRIS Response:', data);
            modalLoading.style.display = 'none';
            
            if (data.success) {
                console.log('QR String:', data.qr_string);
                
                // Check if QRCode library is loaded
                if (typeof QRCode === 'undefined') {
                    modalError.style.display = 'block';
                    document.getElementById('qrisModalErrorMessage').textContent = 'QRCode library not loaded';
                    return;
                }
                
                // Display QR Code in modal
                modalQrContainer.innerHTML = '';
                new QRCode(modalQrContainer, {
                    text: data.qr_string,
                    width: 220,
                    height: 220,
                    colorDark: "#000000",
                    colorLight: "#ffffff",
                    correctLevel: QRCode.CorrectLevel.H
                });
                
                modalDisplay.style.display = 'block';
                
                // Start auto-checking status
                startQrisModalStatusCheck();
            } else {
                modalError.style.display = 'block';
                document.getElementById('qrisModalErrorMessage').textContent = data.message;
            }
        })
        .catch(error => {
            console.error('QRIS Error:', error);
            modalLoading.style.display = 'none';
            modalError.style.display = 'block';
            document.getElementById('qrisModalErrorMessage').textContent = 'Error: ' + error.message;
        });
    }

    function checkQrisModalPaymentStatus() {
        fetch('{{ route("admin.orders.check-qris-status", $order) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            console.log('Status check:', data);
            if (data.success) {
                const statusBadge = document.getElementById('qrisModalStatus');
                
                if (data.status === 'paid') {
                    statusBadge.className = 'badge bg-success px-4 py-2 rounded-pill';
                    statusBadge.innerHTML = '<i class="fa-solid fa-check-circle me-1"></i> Pembayaran Berhasil!';
                    stopQrisModalStatusCheck();
                    
                    // Close modal and reload after 2 seconds
                    setTimeout(() => {
                        bootstrap.Modal.getInstance(document.getElementById('qrisModal')).hide();
                        location.reload();
                    }, 2000);
                } else {
                    statusBadge.className = 'badge bg-warning px-4 py-2 rounded-pill';
                    statusBadge.innerHTML = '<i class="fa-solid fa-clock me-1"></i> Menunggu Pembayaran';
                }
            }
        })
        .catch(error => {
            console.error('Error checking status:', error);
        });
    }

    function startQrisModalStatusCheck() {
        checkQrisModalPaymentStatus();
        qrisCheckInterval = setInterval(checkQrisModalPaymentStatus, 3000);
    }

    function stopQrisModalStatusCheck() {
        if (qrisCheckInterval) {
            clearInterval(qrisCheckInterval);
        }
    }

    // Manual check button in modal
    const checkQrisModalBtn = document.getElementById('checkQrisModalBtn');
    if (checkQrisModalBtn) {
        checkQrisModalBtn.addEventListener('click', checkQrisModalPaymentStatus);
    }

    // Close modal button - stop checking
    const closeQrisModal = document.getElementById('closeQrisModal');
    if (closeQrisModal) {
        closeQrisModal.addEventListener('click', function() {
            stopQrisModalStatusCheck();
        });
    }

    // Calculate Change
    function calculateChange() {
        if (!paidAmountInput || !changeAmountDisplay) return;

        const totalAmount = parseFloat(document.getElementById('sidebar-total')?.textContent.replace(/[^0-9]/g, '')) || 0;
        const paidAmount = parseFloat(paidAmountInput.value) || 0;
        const change = paidAmount - totalAmount;

        changeAmountDisplay.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.max(0, change));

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
        calculateChange(); // Initial calculation
    }

    // Override calculateTotal to also update change
    const originalCalculateTotal = calculateTotal;
    calculateTotal = function() {
        originalCalculateTotal();
        if (paidAmountInput && paymentMethodSelect?.value === 'cash') {
            calculateChange();
        }
    };
    
    // Initial calculation
    calculateTotal();
});
</script>
<style>
.bg-alice-blue { background-color: #f0f7ff !important; }
textarea { resize: none; }
</style>
@endpush
