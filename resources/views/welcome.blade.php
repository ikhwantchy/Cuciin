@extends('layouts.public')

@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div>
            <h1>{{ $site['hero_title'] }}</h1>
            <p>{{ $site['hero_subtitle'] }}</p>
            <div class="d-flex flex-wrap gap-2 mt-4">
                <a href="{{ route('order.form') }}" class="btn btn-light btn-lg">Pesan Sekarang</a>
                <a href="#layanan" class="btn btn-outline-light btn-lg">Lihat Harga</a>
            </div>
            @if($site['stat_items'] || $site['stat_rating'])
                <div class="hero-stats">
                    @if($site['stat_items'])<div><strong>{{ $site['stat_items'] }}</strong><span>sepatu dirawat</span></div>@endif
                    @if($site['stat_rating'])<div><strong>{{ $site['stat_rating'] }}</strong><span>rating pelanggan</span></div>@endif
                </div>
            @endif
        </div>
        <img class="hero-photo" src="{{ $site['hero_image'] ? asset('storage/' . $site['hero_image']) : asset('images/hero-sepatu.jpg') }}" alt="Sepasang sepatu, sebelah kanan masih kotor">
    </div>
</section>

<div class="container" id="lacak">
    <div class="track-card">
        <form action="{{ route('track-order.search') }}" method="POST">
            @csrf
            <label for="order_code">Sudah pesan? Cek statusnya</label>
            <input type="text" id="order_code" name="order_code" class="form-control" placeholder="Kode pesanan, ORD-XXXXXXXX" required>
            <button type="submit" class="btn btn-primary">Lacak</button>
        </form>
    </div>
</div>

<section class="section" id="layanan">
    <div class="container">
        <h2 class="section-heading">Layanan & harga</h2>
        <p class="section-intro">{{ $site['pickup_area'] ? $site['pickup_area'] . '. ' : '' }}Harga "mulai dari" kami pastikan setelah barangnya dicek, sebelum kamu bayar.</p>
        @include('public.partials.price-list')
    </div>
</section>

<section class="section about" id="tentang">
    <div class="container">
        <div class="row gy-4 gx-lg-5 align-items-start">
            <div class="col-lg-7">
                <h2 class="section-heading">Tentang Dosbros</h2>
                <p class="about-text mb-0">{!! nl2br(e($site['about_text'])) !!}</p>
            </div>
            <div class="col-lg-5">
                <div class="about-list">
                    @if($site['vision'])
                        <div><h3>Visi</h3><p>{{ $site['vision'] }}</p></div>
                    @endif
                    @if($site['mission'])
                        <div><h3>Misi</h3><p>{{ $site['mission'] }}</p></div>
                    @endif
                    <div><h3>Jam buka</h3><p>{{ $site['hours'] }}</p></div>
                </div>
            </div>
        </div>
    </div>
</section>

@if($results->isNotEmpty())
<section class="section" id="hasil">
    <div class="container">
        <h2 class="section-heading">Hasil pengerjaan</h2>
        <p class="section-intro">Foto sebelum dan sesudah dari sepatu yang sama.</p>
        <div class="row g-4">
            @foreach($results as $result)
                <div class="col-md-6 col-lg-4">
                    <div class="result-card">
                        <div class="result-pair">
                            <figure class="m-0">
                                <img src="{{ asset('storage/' . $result->before_path) }}" alt="{{ $result->title }}, sebelum" loading="lazy">
                                <figcaption>Sebelum</figcaption>
                            </figure>
                            <figure class="m-0">
                                <img src="{{ asset('storage/' . $result->after_path) }}" alt="{{ $result->title }}, sesudah" loading="lazy">
                                <figcaption>Sesudah</figcaption>
                            </figure>
                        </div>
                        <h3>{{ $result->title }}</h3>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($testimonials->isNotEmpty())
<section class="section about" id="testimoni">
    <div class="container">
        <h2 class="section-heading mb-4">Kata pelanggan</h2>
        <div class="row g-4">
            @foreach($testimonials as $testimonial)
                <div class="col-md-6 col-lg-4">
                    <figure class="quote">
                        <blockquote>{{ $testimonial->message }}</blockquote>
                        <figcaption><strong>{{ $testimonial->name }}</strong>, {{ $testimonial->rating }} dari 5</figcaption>
                    </figure>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="section" id="kontak">
    <div class="container">
        <div class="contact-panel">
            <div class="row gy-4 gx-lg-5 align-items-center">
                <div class="col-lg-5">
                    <h2 class="section-heading">Datang atau tanya dulu</h2>
                    <p>Bingung memilih layanan? Kirim foto sepatumu lewat WhatsApp, nanti kami sarankan.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ \App\Models\SiteSetting::whatsappUrl('Halo Dosbros, saya mau tanya soal cuci sepatu.') }}" class="btn btn-light" target="_blank" rel="noopener"><i class="fab fa-whatsapp me-1"></i> Chat WhatsApp</a>
                        <a href="{{ route('guest-chat') }}" class="btn btn-outline-light">Chat di sini</a>
                    </div>
                </div>
                <div class="col-lg-7">
                    @include('public.partials.contact-list')
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
