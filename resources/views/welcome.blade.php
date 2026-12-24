@extends('layouts.public')

@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <h1>{{ $site['hero_title'] }}</h1>
            <p>{{ $site['hero_subtitle'] }}</p>
            <div class="d-flex flex-wrap gap-2 mt-4">
                <a href="{{ route('order.form') }}" class="btn btn-light btn-lg fw-semibold">Pesan Sekarang</a>
                <a href="#layanan" class="btn btn-outline-light btn-lg">Lihat Harga</a>
            </div>
            @if($site['stat_items'] || $site['stat_rating'])
                <div class="hero-stats">
                    @if($site['stat_items'])<div><strong>{{ $site['stat_items'] }}</strong> sepatu dirawat</div>@endif
                    @if($site['stat_rating'])<div><strong>{{ $site['stat_rating'] }}</strong> rating pelanggan</div>@endif
                </div>
            @endif
        </div>
        <img class="hero-photo" src="{{ $site['hero_image'] ? asset('storage/' . $site['hero_image']) : asset('images/hero-sepatu.jpg') }}" alt="Sepasang sepatu, sebelah kanan masih kotor">
    </div>
</section>

<section class="track-strip" id="lacak">
    <div class="container">
        <form action="{{ route('track-order.search') }}" method="POST">
            @csrf
            <label for="order_code">Sudah pesan? Cek statusnya</label>
            <input type="text" id="order_code" name="order_code" class="form-control" placeholder="Kode pesanan, ORD-XXXXXXXX" required>
            <button type="submit" class="btn btn-primary">Lacak</button>
        </form>
    </div>
</section>

<section class="py-5" id="layanan">
    <div class="container py-lg-4">
        <h2 class="section-heading">Layanan & harga</h2>
        <p class="mb-4">{{ $site['pickup_area'] ? $site['pickup_area'] . '. ' : '' }}Harga "mulai dari" kami pastikan setelah barangnya dicek, sebelum kamu bayar.</p>
        @include('public.partials.price-list')
    </div>
</section>

<section class="about py-5" id="tentang">
    <div class="container py-lg-4">
        <div class="row gy-5 gx-lg-5">
            <div class="col-lg-7">
                <h2 class="section-heading mb-3">Tentang Dosbros</h2>
                <p class="about-text">{!! nl2br(e($site['about_text'])) !!}</p>
            </div>
            <div class="col-lg-5">
                @if($site['vision'])
                    <h3 class="h5 fw-bold">Visi</h3>
                    <p>{{ $site['vision'] }}</p>
                @endif
                @if($site['mission'])
                    <h3 class="h5 fw-bold">Misi</h3>
                    <p class="mb-0">{{ $site['mission'] }}</p>
                @endif
            </div>
        </div>
    </div>
</section>

@if($results->isNotEmpty())
<section class="py-5" id="hasil">
    <div class="container py-lg-4">
        <h2 class="section-heading mb-4">Hasil pengerjaan</h2>
        <div class="row g-4">
            @foreach($results as $result)
                <div class="col-md-6">
                    <h3 class="h6 fw-bold">{{ $result->title }}</h3>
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
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($testimonials->isNotEmpty())
<section class="py-5" id="testimoni">
    <div class="container">
        <h2 class="section-heading mb-4">Kata pelanggan</h2>
        <div class="row gx-lg-5">
            @foreach($testimonials as $testimonial)
                <figure class="quote col-md-6">
                    <blockquote>{{ $testimonial->message }}</blockquote>
                    <figcaption><strong>{{ $testimonial->name }}</strong>, {{ $testimonial->rating }} dari 5</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="py-5" id="kontak">
    <div class="container py-lg-4">
        <div class="row gy-5 gx-lg-5">
            <div class="col-lg-5">
                <h2 class="section-heading">Datang atau tanya dulu</h2>
                <p>Bingung memilih layanan? Kirim foto sepatumu lewat WhatsApp, nanti kami sarankan.</p>
                <a href="{{ \App\Models\SiteSetting::whatsappUrl('Halo Dosbros, saya mau tanya soal cuci sepatu.') }}" class="btn btn-primary" target="_blank" rel="noopener"><i class="fab fa-whatsapp me-1"></i> Chat WhatsApp</a>
                <a href="{{ route('guest-chat') }}" class="btn btn-outline-primary">Chat di sini</a>
            </div>
            <div class="col-lg-7">
                @include('public.partials.contact-list')
            </div>
        </div>
    </div>
</section>
@endsection
