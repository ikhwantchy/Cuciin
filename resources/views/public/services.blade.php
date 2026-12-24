@extends('layouts.public')

@section('title', 'Layanan & Harga - Dosbros')

@section('content')
<section class="section">
    <div class="container">
        <h1 class="section-heading">Layanan & harga</h1>
        <p class="section-intro">Harga "mulai dari" kami pastikan setelah barangnya dicek, sebelum kamu bayar.</p>
        @include('public.partials.price-list')
        <a href="{{ route('order.form') }}" class="btn btn-primary btn-lg mt-4">Pesan Sekarang</a>
    </div>
</section>
@endsection
