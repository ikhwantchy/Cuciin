@extends('layouts.employee')

@section('title', $order->order_number)

@section('content')
        <h1>{{ $order->order_number }}</h1>
        <p>
            <span class="badge bg-{{ $order->status_color }}">{{ $order->status_label }}</span>
            <span class="badge text-bg-{{ $order->payment_status_color }}">{{ $order->payment_status_label }}</span>
        </p>

        <dl class="row">
            <dt class="col-sm-3">Pelanggan</dt>
            <dd class="col-sm-9">{{ $order->customer->name ?? '-' }}</dd>
            <dt class="col-sm-3">Telepon</dt>
            <dd class="col-sm-9">{{ $order->customer->phone ?? '-' }}</dd>
            <dt class="col-sm-3">Alamat</dt>
            <dd class="col-sm-9">{{ $order->address->full_address ?? $order->customer->address ?? '-' }}</dd>
            <dt class="col-sm-3">Penyerahan</dt>
            <dd class="col-sm-9">{{ $order->handover_label }}</dd>
            @if($order->address?->detail_location)
            <dt class="col-sm-3">Patokan</dt>
            <dd class="col-sm-9">{{ $order->address->detail_location }}</dd>
            @endif
            <dt class="col-sm-3">Jadwal</dt>
            <dd class="col-sm-9">{{ $order->pickup_date ? \Carbon\Carbon::parse($order->pickup_date)->format('d/m/Y') : '-' }} {{ $order->pickup_time }}</dd>
            <dt class="col-sm-3">Metode pembayaran</dt>
            <dd class="col-sm-9">{{ $order->payment_method_label }}</dd>
            <dt class="col-sm-3">Catatan</dt>
            <dd class="col-sm-9">{{ $order->notes ?: '-' }}</dd>
        </dl>

        <ul class="list-group mb-3">
            @foreach($order->items as $item)
                <li class="list-group-item d-flex justify-content-between">
                    <span>{{ $item->item_name }} ({{ $item->amount_label }}{{ $item->material ? ', ' . $item->material : '' }})</span>
                    <span>Rp {{ number_format($item->total_price, 0, ',', '.') }}</span>
                </li>
            @endforeach
            <li class="list-group-item d-flex justify-content-between fw-bold">
                <span>Total</span>
                <span>Rp {{ number_format($order->final_amount, 0, ',', '.') }}</span>
            </li>
        </ul>

        @include('employee.partials.cod-button')
@endsection
