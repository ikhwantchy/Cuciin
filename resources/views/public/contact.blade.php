@extends('layouts.public')

@section('title', 'Kontak - Dosbros')

@section('content')
<section class="section">
    <div class="container" style="max-width: 820px;">
        <div class="page-card">
            <h1 class="section-heading mb-4">Kontak</h1>
            @include('public.partials.contact-list', ['onLight' => true])
            <a href="{{ route('guest-chat') }}" class="btn btn-primary mt-4">Chat dengan admin</a>
        </div>
    </div>
</section>
@endsection
