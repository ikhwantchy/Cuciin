@extends('layouts.customer')

@section('page-title', 'Cek Status Pesanan')

@section('content')
<div style="max-width: 600px; margin: 0 auto; padding: 2rem 0;">
    <div class="customer-card" style="text-align: center; padding: 3rem 2rem;">
        <div style="background: #eff6ff; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; color: #3b82f6; font-size: 2rem;">
            <i class="fa-solid fa-search"></i>
        </div>
        
        <h1 class="page-title" style="margin-bottom: 0.5rem;">Cek Status Pesanan</h1>
        <p class="page-subtitle" style="margin-bottom: 2rem;">Masukkan kode pesanan Anda untuk melihat status terkini</p>

        <form method="POST" action="{{ route('customer.check-status.search') }}">
            @csrf
            <div class="form-group" style="text-align: left;">
                <label for="code" class="form-label">Kode Pesanan</label>
                <input type="text" class="form-control" id="code" name="code" placeholder="Contoh: ORD-ABC12345" required style="font-size: 1.1rem; padding: 0.75rem;">
                @error('code')
                    <span style="color: #ef4444; font-size: 0.875rem; margin-top: 0.5rem; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; padding: 0.875rem; font-size: 1rem;">
                Cek Status Sekarang
            </button>
        </form>
    </div>
</div>
@endsection
