@extends('layouts.customer')

@section('title', 'Kontak Kami')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h1 class="text-center mb-4">Kontak Kami</h1>
            <p class="text-center mb-5">Ada pertanyaan? Kami siap bantu! Hubungi kami melalui salah satu cara di bawah ini.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-map-marker-alt text-primary"></i> Alamat Outlet
                    </h5>
                    <p class="card-text">
                        <strong>Dosbros</strong><br>
                        Jl. Sudirman No. 123<br>
                        Jakarta, Indonesia<br>
                        <small class="text-muted">Dekat halte bus, gampang dijangkau!</small>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-phone text-success"></i> Kontak
                    </h5>
                    <p class="card-text">
                        <strong>WhatsApp:</strong><br>
                        <a href="https://wa.me/6281234567890" class="btn btn-success">
                            <i class="fab fa-whatsapp"></i> 0812-3456-7890
                        </a>
                    </p>
                    <p class="card-text">
                        <strong>Email:</strong><br>
                        <a href="mailto:hello@dosbros.id" class="text-decoration-none">
                            hello@dosbros.id
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-clock text-warning"></i> Jam Operasional
                    </h5>
                    <table class="table table-borderless">
                        <tr>
                            <td>Senin - Jumat</td>
                            <td>08:00 - 20:00</td>
                        </tr>
                        <tr>
                            <td>Sabtu</td>
                            <td>08:00 - 18:00</td>
                        </tr>
                        <tr>
                            <td>Minggu</td>
                            <td>09:00 - 17:00</td>
                        </tr>
                    </table>
                    <p class="text-muted">
                        <small>*Jam bisa berubah sewaktu-waktu, cek Instagram kami ya!</small>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-info-circle text-info"></i> Tips Cepat
                    </h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success"></i> Order via WhatsApp lebih cepat!</li>
                        <li><i class="fas fa-check text-success"></i> Antar-jemput gratis minimal 5kg</li>
                        <li><i class="fas fa-check text-success"></i> Diskon 10% untuk pelanggan baru</li>
                        <li><i class="fas fa-check text-success"></i> Express service tersedia</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12 text-center">
            <a href="{{ route('services') }}" class="btn btn-primary me-2">
                <i class="fas fa-list"></i> Lihat Layanan
            </a>
            <a href="{{ route('customer.check-status') }}" class="btn btn-info">
                <i class="fas fa-search"></i> Cek Status Pesanan
            </a>
        </div>
    </div>
</div>
@endsection
