@extends('layouts.customer')

@section('title', 'Layanan Laundry')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h1 class="text-center mb-5">Layanan Laundry Kami</h1>
            <p class="text-center mb-5">Pilih layanan yang sesuai dengan kebutuhan kamu. Semua layanan kami dilakukan dengan penuh cinta dan perhatian!</p>
        </div>
    </div>

    <div class="row">
        @forelse($services as $service)
            <div class="col-md-4 mb-4">
                <div class="card shadow h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-tshirt fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">{{ $service->name }}</h5>
                        <p class="card-text">{{ $service->description ?? 'Layanan berkualitas untuk kebutuhan laundry kamu' }}</p>
                        <p class="text-primary fw-bold">
                            Rp {{ number_format($service->price_per_kg ?? $service->price_per_piece, 0, ',', '.') }} 
                            / {{ $service->type }}
                        </p>
                        <p class="text-muted">
                            <small>
                                @if($service->is_express)
                                    <i class="fas fa-clock"></i> Express Service
                                @else
                                    <i class="fas fa-clock"></i> Estimasi {{ $service->estimated_hours }} jam
                                @endif
                            </small>
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center">
                    <i class="fas fa-info-circle fa-3x text-muted mb-3"></i>
                    <h5>Belum ada layanan tersedia</h5>
                    <p>Silakan cek kembali nanti ya!</p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="row mt-5">
        <div class="col-12 text-center">
            <a href="{{ route('customer.check-status') }}" class="btn btn-primary">
                <i class="fas fa-search"></i> Cek Status Pesanan
            </a>
            <a href="{{ route('contact') }}" class="btn btn-success">
                <i class="fas fa-phone"></i> Hubungi Kami
            </a>
        </div>
    </div>
</div>
@endsection
