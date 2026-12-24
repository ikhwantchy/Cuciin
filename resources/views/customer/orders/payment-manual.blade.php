@extends('layouts.customer')

@section('title', 'Pembayaran')

@section('content')
<div class="customer-content">
    <div class="page-header-card">
        <div class="page-header-left">
            <h1 class="page-title">Pembayaran Order</h1>
            <p class="page-subtitle">{{ $order->order_number }}</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-money-bill-wave me-2"></i>Informasi Pembayaran</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Pembayaran Manual</strong><br>
                        Silakan lakukan pembayaran melalui transfer bank atau COD (bayar saat terima).
                    </div>

                    <h6 class="fw-bold mb-3">Detail Tagihan</h6>
                    <table class="table table-borderless">
                        <tr>
                            <td>Layanan:</td>
                            <td class="text-end fw-bold">{{ $order->items->first()->service->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Berat:</td>
                            <td class="text-end">{{ $order->actual_weight ?? $order->total_weight }} kg</td>
                        </tr>
                        <tr>
                            <td>Harga per kg:</td>
                            <td class="text-end">Rp {{ number_format($order->price_per_kg ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td>Subtotal:</td>
                            <td class="text-end">Rp {{ number_format($order->subtotal ?? $order->total_amount, 0, ',', '.') }}</td>
                        </tr>
                        @if($order->admin_fee > 0)
                        <tr>
                            <td>Biaya Admin:</td>
                            <td class="text-end">Rp {{ number_format($order->admin_fee, 0, ',', '.') }}</td>
                        </tr>
                        @endif
                        @if($order->delivery_fee > 0)
                        <tr>
                            <td>Biaya Antar:</td>
                            <td class="text-end">Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</td>
                        </tr>
                        @endif
                        @if($order->discount > 0)
                        <tr>
                            <td>Diskon:</td>
                            <td class="text-end text-danger">-Rp {{ number_format($order->discount, 0, ',', '.') }}</td>
                        </tr>
                        @endif
                        <tr class="border-top">
                            <td class="fw-bold fs-5">TOTAL:</td>
                            <td class="text-end fw-bold fs-4 text-primary">Rp {{ number_format($order->final_amount, 0, ',', '.') }}</td>
                        </tr>
                    </table>

                    <hr>

                    <h6 class="fw-bold mb-3">Metode Pembayaran</h6>
                    
                    <div class="accordion" id="paymentAccordion">
                        <!-- Transfer Bank -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#transferBank">
                                    <i class="fas fa-university me-2"></i> Transfer Bank
                                </button>
                            </h2>
                            <div id="transferBank" class="accordion-collapse collapse show" data-bs-parent="#paymentAccordion">
                                <div class="accordion-body">
                                    <p class="mb-2"><strong>Bank BCA</strong></p>
                                    <p class="mb-1">No. Rekening: <strong>1234567890</strong></p>
                                    <p class="mb-3">Atas Nama: <strong>Dosbros</strong></p>
                                    
                                    <div class="alert alert-warning">
                                        <small>
                                            <i class="fas fa-exclamation-triangle me-1"></i>
                                            Setelah transfer, hubungi admin untuk konfirmasi pembayaran atau upload bukti transfer di halaman order.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- COD -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cod">
                                    <i class="fas fa-hand-holding-usd me-2"></i> COD (Cash on Delivery)
                                </button>
                            </h2>
                            <div id="cod" class="accordion-collapse collapse" data-bs-parent="#paymentAccordion">
                                <div class="accordion-body">
                                    <p>Bayar tunai saat pesanan diantar ke alamat Anda.</p>
                                    <form action="{{ route('customer.orders.pay.cod', $order) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-check me-2"></i>Pilih COD
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('customer.orders.show', $order) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Order
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi</h6>
                </div>
                <div class="card-body">
                    <p class="small mb-2"><strong>Status Pesanan:</strong></p>
                    <span class="badge bg-warning mb-3">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
                    
                    <p class="small mb-2"><strong>Status Pembayaran:</strong></p>
                    <span class="badge bg-danger mb-3">{{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}</span>
                    
                    <hr>
                    
                    <p class="small text-muted mb-0">
                        <i class="fas fa-clock me-1"></i>
                        Pesanan dibuat: {{ $order->created_at->format('d M Y H:i') }}
                    </p>
                </div>
            </div>

            <div class="card shadow-sm mt-3">
                <div class="card-header bg-warning text-dark">
                    <h6 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Tips</h6>
                </div>
                <div class="card-body">
                    <ul class="small mb-0 ps-3">
                        <li>Pastikan nominal transfer sesuai dengan total tagihan</li>
                        <li>Simpan bukti transfer untuk konfirmasi</li>
                        <li>Hubungi admin jika ada kendala</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
