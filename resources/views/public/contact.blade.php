@extends('layouts.public')

@section('title', 'Kontak - Dosbros')

@section('content')
<div class="container py-5">
    <h1 class="section-heading mb-4">Kontak</h1>
    @include('public.partials.contact-list')
    <a href="{{ route('guest-chat') }}" class="btn btn-primary">Chat dengan admin</a>
</div>
@endsection
