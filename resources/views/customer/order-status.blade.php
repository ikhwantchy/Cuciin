@extends('layouts.customer')

@section('page-title', 'Status Pesanan')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div class="customer-card">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1 class="page-title">Status Pesanan</h1>
            <p class="page-subtitle">Kode: {{ $order->order_number }}</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
            {{-- Status --}}
            <div style="background: #f8fafc; padding: 1.5rem; border-radius: 12px; text-align: center; border: 1px solid #e2e8f0;">
                <h3 style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.5rem;">Status Saat Ini</h3>
                <span class="badge badge-{{ $order->status }}" style="font-size: 1rem; padding: 0.5rem 1rem;">
                    @switch($order->status)
                        @case('pending') Menunggu @break
                        @case('processing') Dikerjakan @break
                        @case('completed') Selesai @break
                        @case('delivered') Diantar @break
                        @case('cancelled') Dibatalkan @break
                        @default {{ ucfirst($order->status) }}
                    @endswitch
                </span>
            </div>

            {{-- Payment --}}
            <div style="background: #f8fafc; padding: 1.5rem; border-radius: 12px; text-align: center; border: 1px solid #e2e8f0;">
                <h3 style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.5rem;">Pembayaran</h3>
                <span class="badge badge-{{ $order->payment_status == 'paid' ? 'completed' : 'pending' }}" style="font-size: 1rem; padding: 0.5rem 1rem;">
                    {{ ucfirst($order->payment_status) }}
                </span>
            </div>
        </div>

        <div style="margin-bottom: 2rem;">
            <h3 class="customer-card-title">Detail Pesanan</h3>
            <div style="overflow-x: auto;">
                <table class="customer-table">
                    <thead>
                        <tr>
                            <th>Layanan</th>
                            <th>Qty</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderItems as $item)
                            <tr>
                                <td>{{ $item->service->name }}</td>
                                <td>{{ $item->quantity }} {{ $item->service->type == 'kg' ? 'Kg' : 'Pcs' }}</td>
                                <td>Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2" style="text-align: right; font-weight: 600; color: #64748b; padding-top: 1rem;">Total Tagihan</td>
                            <td style="font-weight: 700; color: #3b82f6; font-size: 1.125rem; padding-top: 1rem;">Rp {{ number_format($order->final_amount, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div style="text-align: center;">
            <a href="{{ route('check-status') }}" class="btn-secondary">
                <i class="fa-solid fa-search"></i> Cek Pesanan Lain
            </a>
        </div>
    </div>
</div>
@endsection
