@extends('layouts.public')

@section('title', 'Lacak Pesanan - Cuciin')

@section('content')
<div style="min-height: 100vh; background: linear-gradient(135deg, #005ceb 0%, #005ceb 100%); padding: 20px 0;">
    <div class="container" style="max-width: 500px;">
        {{-- Header --}}
        <div style="text-align: center; padding: 40px 20px 30px 20px; color: white;">
            <h1 style="font-size: 1.75rem; font-weight: 700; margin-bottom: 8px;">Cek Status Pesanan</h1>
            <p style="font-size: 0.95rem; opacity: 0.9; margin: 0;">Lacak pesanan laundry Anda secara real-time</p>
        </div>

        {{-- Main Card --}}
        <div style="background: white; border-radius: 24px 24px 0 0; padding: 32px 24px; min-height: calc(100vh - 180px);">
            {{-- Search Form --}}
            <form action="{{ route('track-order.search') }}" method="POST">
                @csrf
                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 600; font-size: 1rem; color: #1e293b; margin-bottom: 12px;">
                        Kode Pesanan
                    </label>
                    <div style="position: relative;">
                        <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 1.1rem;"></i>
                        <input 
                            type="text" 
                            name="order_code" 
                            placeholder="Contoh: ORD-20" 
                            value="{{ old('order_code') }}"
                            required
                            autofocus
                            style="width: 100%; padding: 14px 16px 14px 48px; border: 2px solid #e2e8f0; border-radius: 12px; font-size: 1rem; transition: all 0.2s; outline: none;"
                            onfocus="this.style.borderColor='#005ceb'; this.style.boxShadow='0 0 0 4px rgba(102, 126, 234, 0.1)';"
                            onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';"
                        >
                    </div>
                    <div style="display: flex; align-items: start; gap: 8px; margin-top: 12px; padding: 12px; background: #f8fafc; border-radius: 8px;">
                        <i class="fa-solid fa-circle-info" style="color: #005ceb; font-size: 1rem; margin-top: 2px; flex-shrink: 0;"></i>
                        <p style="margin: 0; font-size: 0.875rem; color: #64748b; line-height: 1.5;">
                            Kode pesanan dapat ditemukan di email konfirmasi atau dashboard Anda
                        </p>
                    </div>
                </div>

                <button 
                    type="submit" 
                    style="width: 100%; padding: 16px; background: linear-gradient(135deg, #005ceb 0%, #005ceb 100%); color: white; border: none; border-radius: 12px; font-size: 1.05rem; font-weight: 600; cursor: pointer; transition: all 0.2s; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);"
                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(102, 126, 234, 0.4)';"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(102, 126, 234, 0.3)';"
                >
                    <i class="fa-solid fa-magnifying-glass" style="margin-right: 8px;"></i>
                    Lacak Sekarang
                </button>
            </form>

            {{-- Divider --}}
            <div style="margin: 40px 0; border-top: 1px solid #e2e8f0;"></div>

            {{-- Register CTA --}}
            <div style="text-align: center;">
                <h3 style="font-size: 1.125rem; font-weight: 700; color: #1e293b; margin-bottom: 12px;">
                    Belum punya pesanan?
                </h3>
                <p style="font-size: 0.95rem; color: #64748b; margin-bottom: 20px; line-height: 1.5;">
                    Mulai gunakan layanan laundry kami sekarang!
                </p>
                <a 
                    href="{{ route('register') }}" 
                    style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: white; color: #005ceb; border: 2px solid #005ceb; border-radius: 12px; font-weight: 600; text-decoration: none; transition: all 0.2s;"
                    onmouseover="this.style.background='#005ceb'; this.style.color='white';"
                    onmouseout="this.style.background='white'; this.style.color='#005ceb';"
                >
                    <i class="fa-solid fa-user-plus"></i>
                    Daftar Sekarang
                </a>
            </div>

            {{-- Footer --}}
            <div style="text-align: center; margin-top: 60px; padding-top: 24px; border-top: 1px solid #e2e8f0;">
                <p style="margin: 0; font-size: 0.875rem; color: #94a3b8;">
                    © 2025 Cuciin. All rights reserved.
                </p>
            </div>
        </div>
    </div>
</div>

{{-- Error Modal --}}
@if(session('error'))
<div id="error-modal" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.5); backdrop-filter: blur(4px); z-index: 99999; display: flex; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: white; border-radius: 20px; padding: 32px; max-width: 400px; width: 100%; text-align: center; animation: modalFadeIn 0.3s ease-out;">
        <div style="width: 64px; height: 64px; margin: 0 auto 20px; border-radius: 50%; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 24px rgba(239, 68, 68, 0.3);">
            <i class="fa-solid fa-exclamation" style="color: white; font-size: 2rem;"></i>
        </div>
        <h3 style="margin: 0 0 16px 0; font-size: 1.125rem; font-weight: 700; color: #1e293b;">{{ session('error') }}</h3>
        <button onclick="document.getElementById('error-modal').remove()" style="width: 100%; padding: 12px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 12px; font-weight: 600; cursor: pointer;">
            OK
        </button>
    </div>
</div>

<style>
@keyframes modalFadeIn {
    from {
        opacity: 0;
        transform: scale(0.9) translateY(-20px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}
</style>
@endif
@endsection
