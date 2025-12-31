@extends('layouts.employee')

@section('title', 'Tugas Saya')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4">Tugas Kurir</h1>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-box-open me-2"></i>Tugas Penjemputan ({{ $pickupTasks->count() }})</h5>
                </div>
                <div class="card-body">
                    @forelse($pickupTasks as $task)
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="mb-1">{{ $task->order_number }}</h6>
                                    <p class="text-muted mb-0 small">{{ $task->customer->name }}</p>
                                </div>
                                <span class="badge bg-warning">Pending</span>
                            </div>
                            <p class="mb-2 small">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                {{ $task->pickup_address ?? $task->customer->address }}
                            </p>
                            <p class="mb-2 small">
                                <i class="fas fa-clock me-1"></i>
                                {{ $task->pickup_time ? $task->pickup_time->format('d M Y H:i') : 'Belum dijadwalkan' }}
                            </p>
                            @if($task->pickup_notes)
                            <p class="mb-2 small text-muted">
                                <i class="fas fa-sticky-note me-1"></i>{{ $task->pickup_notes }}
                            </p>
                            @endif
                            <form action="{{ route('employee.tasks.pickup-complete', $task) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm w-100">
                                    <i class="fas fa-check me-1"></i>Konfirmasi Pickup Selesai
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <p class="text-center text-muted py-4">Tidak ada tugas penjemputan</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-truck me-2"></i>Tugas Pengiriman ({{ $deliveryTasks->count() }})</h5>
                </div>
                <div class="card-body">
                    @forelse($deliveryTasks as $task)
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="mb-1">{{ $task->order_number }}</h6>
                                    <p class="text-muted mb-0 small">{{ $task->customer->name }}</p>
                                </div>
                                <span class="badge bg-{{ $task->status === 'ready' ? 'success' : 'primary' }}">
                                    {{ ucfirst($task->status) }}
                                </span>
                            </div>
                            <p class="mb-2 small">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                {{ $task->delivery_address ?? $task->customer->address }}
                            </p>
                            <p class="mb-2 small">
                                <i class="fas fa-clock me-1"></i>
                                {{ $task->delivery_time ? $task->delivery_time->format('d M Y H:i') : 'Belum dijadwalkan' }}
                            </p>
                            @if($task->delivery_notes)
                            <p class="mb-2 small text-muted">
                                <i class="fas fa-sticky-note me-1"></i>{{ $task->delivery_notes }}
                            </p>
                            @endif
                            <form action="{{ route('employee.tasks.delivery-complete', $task) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm w-100">
                                    <i class="fas fa-check me-1"></i>Konfirmasi Delivery Selesai
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <p class="text-center text-muted py-4">Tidak ada tugas pengiriman</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
