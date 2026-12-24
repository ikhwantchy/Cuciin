@extends('layouts.public')

@section('title', 'Layanan & Harga - Dosbros')

@section('content')
<div class="container py-5">
    <h1 class="section-heading">Layanan & harga</h1>
    <p class="mb-4">Harga "mulai dari" kami pastikan setelah barangnya dicek, sebelum kamu bayar.</p>
    @include('public.partials.price-list')
    <a href="{{ route('order.form') }}" class="btn btn-primary btn-lg">Pesan Sekarang</a>
</div>
@endsection
