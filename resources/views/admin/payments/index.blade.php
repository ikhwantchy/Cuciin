@extends('layouts.admin')

@section('page-title', 'Pembayaran')

@push('styles')
<style>
/* Payment Page Specific Styles */
.filter-form {
    width: 100%;
}

.filter-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.25rem;
    margin-bottom: 1.5rem;
}

.filter-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.filter-group-search {
    grid-column: 1 / -1;
}

.filter-label {
    font-size: 0.875rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: 0.25rem;
}

.filter-select,
.filter-input {
    width: 100%;
    padding: 0.625rem 0.875rem;
    border: 1.5px solid #E5E7EB;
    border-radius: 8px;
    font-size: 0.9375rem;
    color: #111827;
    background: white;
    transition: all 0.2s ease;
}

.filter-select:focus,
.filter-input:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.filter-actions {
    grid-column: 1 / -1;
    display: flex;
    gap: 0.75rem;
    justify-content: flex-start;
    margin-top: 0.5rem;
}

/* KPI Cards Grid */
.kpi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 1.25rem;
    margin-bottom: 1.5rem;
}

.kpi-card {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.5rem;
    background: white;
    border: 1px solid #E5E7EB;
    border-radius: 12px;
    transition: all 0.3s ease;
}

.kpi-card:hover {
    border-color: #D1D5DB;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    transform: translateY(-2px);
}

.kpi-icon {
    width: 56px;
    height: 56px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 1.5rem;
    flex-shrink: 0;
}

.kpi-income .kpi-icon {
    background: linear-gradient(135deg, #22C55E 0%, #16A34A 100%);
    color: white;
}

.kpi-orders-today .kpi-icon {
    background: linear-gradient(135deg, #3B82F6 0%, #2563EB 100%);
    color: white;
}

.kpi-in-progress .kpi-icon {
    background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
    color: white;
}

.kpi-new-customers .kpi-icon {
    background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%);
    color: white;
}

.kpi-content {
    flex: 1;
}

.kpi-label {
    font-size: 0.8125rem;
    font-weight: 500;
    color: #6B7280;
    margin-bottom: 0.375rem;
    text-transform: uppercase;
    letter-spacing: 0.025em;
}

.kpi-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: #111827;
    margin-bottom: 0.25rem;
    line-height: 1.2;
}

.kpi-subtext {
    font-size: 0.75rem;
    color: #9CA3AF;
}

/* Responsive Adjustments */
@media (max-width: 1024px) {
    .filter-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .kpi-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 640px) {
    .filter-grid {
        grid-template-columns: 1fr;
    }
    
    .filter-group-search {
        grid-column: 1;
    }
    
    .filter-actions {
        flex-direction: column;
    }
    
    .filter-actions .btn-primary-action,
    .filter-actions .btn-secondary-action {
        width: 100%;
        justify-content: center;
    }
    
    .kpi-grid {
        grid-template-columns: 1fr;
    }
}

.mb-4 {
    margin-bottom: 1.5rem;
}
</style>
@endpush

@section('content')
<div class="page-wrapper">
    {{-- Header Card --}}
    <div class="page-header-card">
        <div class="page-header-left">
            <div class="page-title-with-icon">
                <i class="fa-solid fa-credit-card page-title-icon"></i>
                <div>
                    <h1 class="page-title">Pembayaran</h1>
                    <p class="page-subtitle">Kelola semua transaksi pembayaran laundry di satu tempat</p>
                </div>
            </div>
        </div>
        <div class="page-header-right">
            <a href="{{ route('admin.payments.create') }}" class="btn-primary-action">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Pembayaran Baru</span>
            </a>
        </div>
    </div>

    {{-- Success/Error Messages --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fa-solid fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- Collapsible Filter Card --}}
    <div class="page-card mb-4" style="background-color: transparent; border: none; box-shadow: none; padding: 0;">
        <button class="btn btn-light w-100 d-flex justify-content-between align-items-center p-3 rounded-4 bg-white shadow-sm border" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="false" aria-controls="filterCollapse" style="border: 1px solid #e5e7eb;">
            <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-filter text-primary"></i>
                <span class="fw-semibold text-dark">Filter Pencarian</span>
            </div>
            <i class="fa-solid fa-chevron-down text-muted"></i>
        </button>
        
        <div class="collapse mt-3" id="filterCollapse">
            <div class="page-card">
                <form action="{{ route('admin.payments.index') }}" method="GET" class="filter-form">
                    <div class="filter-grid">
                        {{-- Date Range --}}
                        <div class="filter-group">
                            <label class="filter-label">Rentang Waktu</label>
                            <select name="date_range" class="filter-select" id="dateRangeSelect">
                                <option value="all" {{ $dateRange == 'all' ? 'selected' : '' }}>Semua Waktu</option>
                                <option value="today" {{ $dateRange == 'today' ? 'selected' : '' }}>Hari ini</option>
                                <option value="this_week" {{ $dateRange == 'this_week' ? 'selected' : '' }}>Minggu ini</option>
                                <option value="this_month" {{ $dateRange == 'this_month' ? 'selected' : '' }}>Bulan ini</option>
                                <option value="custom" {{ $dateRange == 'custom' ? 'selected' : '' }}>Rentang Tanggal</option>
                            </select>
                        </div>

                        {{-- Custom Date From --}}
                        <div class="filter-group" id="dateFromWrapper" style="display: {{ $dateRange == 'custom' ? 'block' : 'none' }};">
                            <label class="filter-label">Dari</label>
                            <input type="date" name="from" class="filter-input" value="{{ $dateFrom }}">
                        </div>

                        {{-- Custom Date To --}}
                        <div class="filter-group" id="dateToWrapper" style="display: {{ $dateRange == 'custom' ? 'block' : 'none' }};">
                            <label class="filter-label">Sampai</label>
                            <input type="date" name="to" class="filter-input" value="{{ $dateTo }}">
                        </div>

                        {{-- Payment Method --}}
                        <div class="filter-group">
                            <label class="filter-label">Metode Pembayaran</label>
                            <select name="payment_method" class="filter-select">
                                <option value="">Semua Metode</option>
                                @foreach($paymentMethods as $method)
                                    <option value="{{ $method }}" {{ $paymentMethod == $method ? 'selected' : '' }}>
                                        {{ ucfirst($method) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Payment Status --}}
                        <div class="filter-group">
                            <label class="filter-label">Status Pembayaran</label>
                            <select name="payment_status" class="filter-select">
                                <option value="">Semua Status</option>
                                @foreach(\App\Models\Order::PAYMENT_STATUSES as $value => $label)
                                    <option value="{{ $value }}" @selected($paymentStatus === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Search --}}
                        <div class="filter-group filter-group-search">
                            <label class="filter-label">Pencarian</label>
                            <div class="search-input-wrapper">
                                <i class="fa-solid fa-search"></i>
                                <input type="text" name="search" class="search-input" 
                                       placeholder="Cari pembayaran, kode order, atau nama pelanggan..." 
                                       value="{{ $search }}">
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="filter-actions">
                            <button type="submit" class="btn-primary-action">
                                <i class="fa-solid fa-filter"></i>
                                <span>Filter</span>
                            </button>
                            <a href="{{ route('admin.payments.index') }}" class="btn-secondary-action">
                                <i class="fa-solid fa-redo"></i>
                                <span>Reset</span>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- KPI Summary Cards --}}
    <div class="kpi-grid mb-4">
        <div class="kpi-card kpi-income">
            <div class="kpi-icon">
                <i class="fa-solid fa-money-bill-wave"></i>
            </div>
            <div class="kpi-content">
                <div class="kpi-label">Total Pembayaran</div>
                <div class="kpi-value">Rp {{ number_format($totalPayments, 0, ',', '.') }}</div>
                <div class="kpi-subtext">Total pembayaran diterima</div>
            </div>
        </div>

        <div class="kpi-card kpi-orders-today">
            <div class="kpi-icon">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <div class="kpi-content">
                <div class="kpi-label">Jumlah Transaksi</div>
                <div class="kpi-value">{{ $totalTransactions }}</div>
                <div class="kpi-subtext">Total transaksi pembayaran</div>
            </div>
        </div>

        <div class="kpi-card kpi-in-progress">
            <div class="kpi-icon">
                <i class="fa-solid fa-exclamation-triangle"></i>
            </div>
            <div class="kpi-content">
                <div class="kpi-label">Total Belum Lunas</div>
                <div class="kpi-value">Rp {{ number_format($totalUnpaid, 0, ',', '.') }}</div>
                <div class="kpi-subtext">Tagihan yang belum dibayar</div>
            </div>
        </div>

        <div class="kpi-card kpi-new-customers">
            <div class="kpi-icon">
                <i class="fa-solid fa-check-circle"></i>
            </div>
            <div class="kpi-content">
                <div class="kpi-label">Order Lunas</div>
                <div class="kpi-value">{{ $paidOrdersCount }}</div>
                <div class="kpi-subtext">Order yang sudah lunas</div>
            </div>
        </div>
    </div>

    {{-- Payments Table --}}
    <div class="page-card">
        @if($payments->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="min-width: 1100px;">
                    <thead class="bg-primary table-header-rounded">
                        <tr>
                            <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 130px;">Tanggal Bayar</th>
                            <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 130px;">Kode Order</th>
                            <th class="text-white fw-bold small text-uppercase py-3 ps-4 text-nowrap" style="width: 200px;">Pelanggan</th>
                            <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 120px;">Metode</th>
                            <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 140px;">Jumlah</th>
                            <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 130px;">Status Order</th>
                            <th class="text-white fw-bold small text-uppercase py-3 text-center text-nowrap" style="width: 100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $payment)
                            <tr>
                                <td>{{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('d/m/Y') : 'N/A' }}</td>
                                <td class="font-semibold">{{ $payment->order->order_number ?? 'N/A' }}</td>
                                <td>{{ $payment->order->customer->name ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge-type">
                                        @if($payment->payment_method == 'cash')
                                            <i class="fa-solid fa-money-bill"></i> Cash
                                        @elseif($payment->payment_method == 'transfer')
                                            <i class="fa-solid fa-building-columns"></i> Transfer
                                        @elseif($payment->payment_method == 'ewallet')
                                            <i class="fa-solid fa-wallet"></i> E-Wallet
                                        @else
                                            {{ ['cod' => 'COD', 'qris' => 'QRIS', 'virtual_account' => 'Virtual Account'][$payment->payment_method] ?? ucfirst($payment->payment_method) }}
                                        @endif
                                    </span>
                                </td>
                                <td class="font-semibold">
                                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                    @if($payment->status !== 'paid')
                                        <div class="small text-muted fw-normal">{{ $payment->status === 'pending' ? 'Belum diterima' : 'Dibatalkan' }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if($payment->order)
                                        @php
                                            $statusClass = match ($payment->order->payment_status) {
                                                'lunas' => 'completed',
                                                'bayar_sebagian', 'menunggu_pembayaran', 'menunggu_verifikasi' => 'processing',
                                                default => 'cancelled',
                                            };
                                            $statusText = $payment->order->payment_status_label;
                                        @endphp
                                        <span class="badge-status badge-status--{{ $statusClass }}">
                                            {{ $statusText }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        @if($payment->order)
                                            <a href="{{ route('admin.orders.show', $payment->order->id) }}" 
                                               class="btn-action btn-action--view" 
                                               title="Detail Order">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('admin.payments.edit', $payment) }}" 
                                           class="btn-action btn-action--edit" 
                                           title="Edit Pembayaran">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <form action="{{ route('admin.payments.destroy', $payment) }}" 
                                              method="POST" 
                                              style="display: inline;"
                                              onsubmit="return confirm('Yakin ingin menghapus pembayaran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn-action btn-action--delete" 
                                                    title="Hapus">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($payments->hasPages())
                <div class="pagination-wrapper">
                    {{ $payments->links() }}
                </div>
            @endif
        @else
            {{-- Empty State --}}
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fa-solid fa-credit-card"></i>
                </div>
                <h3 class="empty-state-title">Belum Ada Data Pembayaran</h3>
                <p class="empty-state-text">
                    @if($search || $paymentMethod || $paymentStatus || $dateRange != 'all')
                        Belum ada data pembayaran untuk filter ini.
                    @else
                        Mulai catat pembayaran dari pelanggan Anda.
                    @endif
                </p>
                @if(!$search && !$paymentMethod && !$paymentStatus && $dateRange == 'all')
                    <a href="{{ route('admin.payments.create') }}" class="btn-primary-action">
                        <i class="fa-solid fa-plus"></i>
                        <span>Tambah Pembayaran Pertama</span>
                    </a>
                @else
                    <a href="{{ route('admin.payments.index') }}" class="btn-secondary-action">
                        <i class="fa-solid fa-arrow-rotate-left"></i>
                        <span>Reset Filter</span>
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    // Date range toggle
    document.getElementById('dateRangeSelect').addEventListener('change', function() {
        const isCustom = this.value === 'custom';
        document.getElementById('dateFromWrapper').style.display = isCustom ? 'block' : 'none';
        document.getElementById('dateToWrapper').style.display = isCustom ? 'block' : 'none';
    });
</script>
@endpush
@endsection
