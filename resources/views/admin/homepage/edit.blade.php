@extends('layouts.admin')

@section('page-title', 'Isi Beranda')

@section('content')
<div class="page-wrapper">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Isi Beranda</h1>
            <p class="text-muted mb-0">Teks, foto, dan kontak yang dilihat pengunjung. Harga diatur di menu Layanan.</p>
        </div>
        <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-primary">Lihat beranda</a>
    </div>

    <form action="{{ route('admin.homepage.update') }}" method="POST" enctype="multipart/form-data" class="card border-0 shadow-sm mb-4">
        @csrf
        @method('PUT')
        <div class="card-body p-4">
            @php
                $fields = [
                    'Bagian atas' => [
                        ['hero_title', 'Judul', 'text', true], ['hero_subtitle', 'Kalimat pendukung', 'textarea', true],
                        ['pickup_area', 'Area antar-jemput', 'text', false],
                    ],
                    'Tentang' => [
                        ['about_text', 'Tentang Dosbros', 'textarea', true], ['vision', 'Visi', 'textarea', false], ['mission', 'Misi', 'textarea', false],
                    ],
                    'Kontak' => [
                        ['address', 'Alamat outlet', 'text', true], ['hours', 'Jam buka', 'text', true],
                        ['whatsapp', 'Nomor WhatsApp', 'tel', true], ['email', 'Email', 'email', true],
                    ],
                    'Angka pencapaian (kosongkan kalau belum ada data asli)' => [
                        ['stat_items', 'Jumlah sepatu dirawat', 'text', false], ['stat_rating', 'Rating pelanggan', 'text', false],
                    ],
                ];
            @endphp
            @foreach($fields as $heading => $group)
                <h2 class="h6 fw-bold {{ $loop->first ? '' : 'mt-4' }}">{{ $heading }}</h2>
                <div class="row g-3">
                    @foreach($group as [$key, $label, $type, $required])
                        <div class="{{ $type === 'textarea' ? 'col-12' : 'col-md-6' }}">
                            <label class="form-label" for="{{ $key }}">{{ $label }}</label>
                            @if($type === 'textarea')
                                <textarea class="form-control @error($key) is-invalid @enderror" id="{{ $key }}" name="{{ $key }}" rows="{{ $key === 'about_text' ? 5 : 2 }}" @required($required)>{{ old($key, $site[$key]) }}</textarea>
                            @else
                                <input type="{{ $type }}" class="form-control @error($key) is-invalid @enderror" id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $site[$key]) }}" @required($required)>
                            @endif
                            @error($key)<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    @endforeach
                    @if($loop->first)
                        <div class="col-md-6">
                            <label class="form-label" for="hero_photo">Ganti foto utama</label>
                            <input type="file" class="form-control @error('hero_photo') is-invalid @enderror" id="hero_photo" name="hero_photo" accept="image/jpeg,image/png,image/webp">
                            <div class="form-text">JPG, PNG, atau WebP, maksimal 4 MB.</div>
                            @error('hero_photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    @endif
                </div>
            @endforeach
            <button type="submit" class="btn btn-primary mt-4">Simpan</button>
        </div>
    </form>

    <div class="row g-4">
        <div class="col-xl-6">
            <div class="card border-0 shadow-sm h-100"><div class="card-body p-4">
                <h2 class="h6 fw-bold">Foto sebelum/sesudah</h2>
                <p class="text-muted small">Pakai foto pengerjaan asli dari sepatu yang sama. Bagian ini tersembunyi selama belum ada foto.</p>
                <form action="{{ route('admin.homepage.results.store') }}" method="POST" enctype="multipart/form-data" class="row g-3 mb-4">
                    @csrf
                    <div class="col-12">
                        <label class="form-label" for="result_title">Judul</label>
                        <input class="form-control" id="result_title" name="title" maxlength="100" placeholder="Deepclean sneakers canvas" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="before">Foto sebelum</label>
                        <input type="file" class="form-control" id="before" name="before" accept="image/jpeg,image/png,image/webp" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="after">Foto sesudah</label>
                        <input type="file" class="form-control" id="after" name="after" accept="image/jpeg,image/png,image/webp" required>
                    </div>
                    <div class="col-12"><button class="btn btn-outline-primary">Tambah foto</button></div>
                </form>
                @foreach($results as $result)
                    <div class="d-flex align-items-center gap-2 border-top py-2">
                        <img src="{{ asset('storage/' . $result->before_path) }}" alt="Sebelum" width="48" height="48" style="object-fit: cover;">
                        <img src="{{ asset('storage/' . $result->after_path) }}" alt="Sesudah" width="48" height="48" style="object-fit: cover;">
                        <span class="flex-fill">{{ $result->title }}</span>
                        @include('admin.homepage.row-actions', ['name' => 'results', 'model' => $result])
                    </div>
                @endforeach
            </div></div>
        </div>
        <div class="col-xl-6">
            <div class="card border-0 shadow-sm h-100"><div class="card-body p-4">
                <h2 class="h6 fw-bold">Testimoni</h2>
                <p class="text-muted small">Isi dengan ulasan pelanggan asli dan atas izin mereka. Bagian ini tersembunyi selama kosong.</p>
                <form action="{{ route('admin.homepage.testimonials.store') }}" method="POST" class="row g-3 mb-4">
                    @csrf
                    <div class="col-sm-8">
                        <label class="form-label" for="testimonial_name">Nama pelanggan</label>
                        <input class="form-control" id="testimonial_name" name="name" maxlength="100" required>
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label" for="rating">Rating</label>
                        <select class="form-select" id="rating" name="rating">@foreach([5, 4, 3, 2, 1] as $rating)<option>{{ $rating }}</option>@endforeach</select>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="testimonial_message">Ulasan</label>
                        <textarea class="form-control" id="testimonial_message" name="message" rows="3" maxlength="500" required></textarea>
                    </div>
                    <div class="col-12"><button class="btn btn-outline-primary">Tambah testimoni</button></div>
                </form>
                @foreach($testimonials as $testimonial)
                    <div class="d-flex align-items-center gap-2 border-top py-2">
                        <span class="flex-fill"><strong>{{ $testimonial->name }}</strong> ({{ $testimonial->rating }}/5)<br><small>{{ Str::limit($testimonial->message, 90) }}</small></span>
                        @include('admin.homepage.row-actions', ['name' => 'testimonials', 'model' => $testimonial])
                    </div>
                @endforeach
            </div></div>
        </div>
    </div>
</div>
@endsection
