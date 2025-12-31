@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
<div class="page-wrapper">
    {{-- Header Card --}}
    <div class="page-header-card">
        <div class="page-header-left">
            <div class="page-title-with-icon">
                <i class="fa-solid fa-home page-title-icon"></i>
                <div>
                    <h1 class="page-title">Ringkasan Usaha</h1>
                    <p class="page-subtitle">Pantau performa bisnis laundry Anda secara real-time</p>
                </div>
            </div>
        </div>
        <div class="page-header-right">
            <select class="filter-select" style="margin-right: 12px;">
                <option>Hari ini</option>
                <option>Minggu ini</option>
                <option>Bulan ini</option>
            </select>
            <a href="{{ route('admin.reports.index') }}" class="btn-primary-action">
                <i class="fa-solid fa-download"></i>
                <span>Unduh Laporan</span>
            </a>
        </div>
    </div>

    {{-- SECTION 2: KPI Cards Row --}}
    <div class="row g-3 dashboard-kpi-row mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="kpi-card kpi-orders-today">
                <div class="kpi-icon">
                    <i class="fa-solid fa-cart-shopping"></i>
                </div>
                <div class="kpi-content">
                    <div class="kpi-label">Pesanan Masuk Hari Ini</div>
                    <div class="kpi-value">{{ $todayOrders ?? 0 }}</div>
                    <div class="kpi-subtext">Total order yang dibuat hari ini</div>
                    <div class="kpi-progress"></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="kpi-card kpi-in-progress">
                <div class="kpi-icon">
                    <i class="fa-solid fa-spinner"></i>
                </div>
                <div class="kpi-content">
                    <div class="kpi-label">Sedang Dikerjakan</div>
                    <div class="kpi-value">{{ $ordersInProgress ?? 0 }}</div>
                    <div class="kpi-subtext">Order yang masih diproses</div>
                    <div class="kpi-progress"></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="kpi-card kpi-cancelled">
                <div class="kpi-icon">
                    <i class="fa-solid fa-ban"></i>
                </div>
                <div class="kpi-content">
                    <div class="kpi-label">Batal</div>
                    <div class="kpi-value">{{ $cancelledOrders ?? 0 }}</div>
                    <div class="kpi-subtext">Order yang dibatalkan</div>
                    <div class="kpi-progress"></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="kpi-card kpi-completed">
                <div class="kpi-icon">
                    <i class="fa-solid fa-check-circle"></i>
                </div>
                <div class="kpi-content">
                    <div class="kpi-label">Selesai</div>
                    <div class="kpi-value">{{ $completedOrders ?? 0 }}</div>
                    <div class="kpi-subtext">Order yang sudah selesai</div>
                    <div class="kpi-progress"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION 3: Recent Orders Table --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm rounded-4 overflow-hidden" style="border: 2px solid #93c5fd;">
                <div class="card-body p-0">
                    <div class="d-flex justify-content-between align-items-center p-4 pb-3">
                        <h3 class="dashboard-card-title mb-0">Pesanan Terbaru</h3>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary">
                            Lihat Semua
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead style="background: #005ceb !important; display: table-header-group !important;">
                                <tr style="display: table-row !important;">
                                    <th class="text-white fw-bold small text-uppercase py-3 text-center" style="width: 140px; background-color: transparent !important; color: white !important; display: table-cell !important; border: none !important;">KODE PESANAN</th>
                                    <th class="text-white fw-bold small text-uppercase py-3 ps-4" style="width: 200px; background-color: transparent !important; color: white !important; display: table-cell !important; border: none !important;">PELANGGAN</th>
                                    <th class="text-white fw-bold small text-uppercase py-3 text-center" style="width: 150px; background-color: transparent !important; color: white !important; display: table-cell !important; border: none !important;">KASIR</th>
                                    <th class="text-white fw-bold small text-uppercase py-3 text-center" style="width: 150px; background-color: transparent !important; color: white !important; display: table-cell !important; border: none !important;">STATUS</th>
                                    <th class="text-white fw-bold small text-uppercase py-3 text-center" style="width: 130px; background-color: transparent !important; color: white !important; display: table-cell !important; border: none !important;">PEMBAYARAN</th>
                                    <th class="text-white fw-bold small text-uppercase py-3 text-center" style="width: 130px; background-color: transparent !important; color: white !important; display: table-cell !important; border: none !important;">TOTAL</th>
                                    <th class="text-white fw-bold small text-uppercase py-3 text-center" style="width: 140px; background-color: transparent !important; color: white !important; display: table-cell !important; border: none !important;">TANGGAL</th>
                                    <th class="text-white fw-bold small text-uppercase py-3 text-center" style="width: 100px; background-color: transparent !important; color: white !important; display: table-cell !important; border: none !important;">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentOrders as $order)
                                <tr class="border-bottom order-row">
                                    <td class="text-center">
                                        <span class="badge bg-primary text-white px-3 py-2 fw-bold" style="font-size: 0.75rem;">
                                            {{ $order->order_number }}
                                        </span>
                                    </td>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark">{{ $order->customer->name ?? 'N/A' }}</div>
                                    </td>
                                    <td class="text-center">
                                        <span class="text-muted small">{{ $order->employee->name ?? 'N/A' }}</span>
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $statusClass = match($order->status) {
                                                'menunggu_penjemputan', 'sedang_dijemput', 'sedang_ditimbang' => 'warning',
                                                'menunggu_pembayaran' => 'info',
                                                'dalam_proses', 'siap_diantar', 'dalam_pengantaran' => 'primary',
                                                'selesai' => 'success',
                                                'batal' => 'danger',
                                                default => 'secondary'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $statusClass }}-subtle text-{{ $statusClass }} border border-{{ $statusClass }}-subtle px-3 py-2 fw-medium">
                                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $paymentClass = match($order->payment_status) {
                                                'lunas' => 'success',
                                                'dibatalkan' => 'danger',
                                                default => 'warning'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $paymentClass }}-subtle text-{{ $paymentClass }} border border-{{ $paymentClass }}-subtle px-3 py-2 fw-medium">
                                            {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="fw-bold text-blue">Rp {{ number_format($order->final_amount, 0, ',', '.') }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="text-muted small">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary" title="Lihat Detail">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fa-solid fa-inbox fa-3x mb-3 opacity-25"></i>
                                            <p class="mb-0">Tidak ada pesanan yang sedang diproses</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION 4: Chart + Status Order --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <h3 class="dashboard-card-title">Ringkasan Mingguan</h3>
                    <select class="form-select form-select-sm" style="width: auto;">
                        <option>Bulan ini</option>
                        <option>Bulan lalu</option>
                        <option>3 Bulan terakhir</option>
                    </select>
                </div>
                <div class="dashboard-card-body">
                    <div class="chart-container">
                        <canvas id="weeklyChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <h3 class="dashboard-card-title">Status Order</h3>
                </div>
                <div class="dashboard-card-body">
                    <div class="status-list">
                        <div class="status-item">
                            <div class="status-label">
                                <span class="status-dot primary"></span>
                                <span>Menunggu</span>
                            </div>
                            <span class="status-badge primary">{{ $pendingOrders }}</span>
                        </div>
                        <div class="status-item">
                            <div class="status-label">
                                <span class="status-dot warning"></span>
                                <span>Sedang Dikerjakan</span>
                            </div>
                            <span class="status-badge warning">{{ $processingOrders }}</span>
                        </div>
                        <div class="status-item">
                            <div class="status-label">
                                <span class="status-dot success"></span>
                                <span>Selesai</span>
                            </div>
                            <span class="status-badge success">{{ $completedOrders }}</span>
                        </div>
                        <div class="status-item">
                            <div class="status-label">
                                <span class="status-dot danger"></span>
                                <span>Dibatalkan</span>
                            </div>
                            <span class="status-badge danger">{{ $cancelledOrders }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION 4: Promo Card --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="promo-card">
                <div class="promo-icon">
                    <i class="fas fa-file-chart-line"></i>
                </div>
                <div class="promo-content">
                    <h4 class="promo-title">Butuh Laporan Lengkap?</h4>
                    <p class="promo-text">Unduh laporan detail untuk analisis mendalam tentang performa usaha Anda</p>
                </div>
                <div class="promo-action">
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-download"></i>
                        Unduh Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION 5: Top Lists --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <h3 class="dashboard-card-title">Layanan Terlaris</h3>
                </div>
                <div class="dashboard-card-body">
                    @forelse($topServices as $service)
                        <div class="list-item">
                            <div class="list-avatar primary">
                                {{ substr($service->name, 0, 1) }}
                            </div>
                            <div class="list-content">
                                <div class="list-title">{{ $service->name }}</div>
                                <div class="list-meta">{{ $service->total_orders ?? 0 }} pesanan</div>
                            </div>
                            <div class="list-value">
                                <span class="badge bg-primary">Rp {{ number_format($service->total_revenue, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center py-4">Belum ada data layanan</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <h3 class="dashboard-card-title">Pelanggan Paling Banyak Belanja</h3>
                </div>
                <div class="dashboard-card-body">
                    @forelse($topCustomers as $customer)
                        <div class="list-item">
                            <div class="list-avatar success">
                                {{ substr($customer->name, 0, 1) }}
                            </div>
                            <div class="list-content">
                                <div class="list-title">{{ $customer->name }}</div>
                                <div class="list-meta">{{ $customer->total_orders ?? 0 }} pesanan</div>
                            </div>
                            <div class="list-value">
                                <span class="badge bg-success">Rp {{ number_format($customer->total_spending, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center py-4">Belum ada data pelanggan</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>



</div>
@endsection

@push('styles')
<style>
/* Recent Orders Table Styling - Match orders index page exactly */
.table thead {
    background: #005ceb !important;
}

.table thead tr {
    background: transparent !important;
}

.table thead th {
    background-color: transparent !important;
    color: white !important;
    border: none !important;
    font-weight: 700 !important;
    font-size: 0.75rem !important;
    letter-spacing: 0.5px !important;
    padding: 1rem 0.75rem !important;
}

.table-header-rounded {
    background: #005ceb;
}

.order-row {
    transition: all 0.2s ease;
    border-bottom: 1px solid #e5e7eb !important;
}

.order-row:hover {
    background-color: #f8f9fa !important;
    transform: translateY(-1px);
}

.order-row td {
    padding: 1rem 0.75rem !important;
    vertical-align: middle !important;
}

.text-blue {
    color: #3b82f6 !important;
}

/* Badge styling */
.bg-primary-subtle {
    background-color: #e7f1ff !important;
}

.bg-warning-subtle {
    background-color: #fff4e6 !important;
}

.bg-info-subtle {
    background-color: #e0f2fe !important;
}

.bg-success-subtle {
    background-color: #d1fae5 !important;
}

.bg-danger-subtle {
    background-color: #fee2e2 !important;
}

.text-primary {
    color: #3b82f6 !important;
}

.text-warning {
    color: #f59e0b !important;
}

.text-info {
    color: #0ea5e9 !important;
}

.text-success {
    color: #10b981 !important;
}

.text-danger {
    color: #ef4444 !important;
}

.border-primary-subtle {
    border-color: #93c5fd !important;
}

.border-warning-subtle {
    border-color: #fcd34d !important;
}

.border-info-subtle {
    border-color: #7dd3fc !important;
}

.border-success-subtle {
    border-color: #a3e4c1 !important;
}

.border-danger-subtle {
    border-color: #fca5a5 !important;
}

/* Remove table borders */
.table {
    border-collapse: collapse !important;
}

.table tbody tr:last-child td {
    border-bottom: none !important;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Weekly Chart
    const ctx = document.getElementById('weeklyChart').getContext('2d');
    const weeklyChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json(array_column($weeklyData, 'date')),
            datasets: [
                {
                    label: 'Pendapatan',
                    data: @json(array_column($weeklyData, 'revenue')),
                    borderColor: '#005ceb',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true,
                    borderWidth: 3,
                    pointBackgroundColor: '#3b82f6',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                },
                {
                    label: 'Jumlah Order',
                    data: @json(array_column($weeklyData, 'orders')),
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4,
                    fill: true,
                    borderWidth: 3,
                    pointBackgroundColor: '#10b981',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: {
                            family: 'Inter',
                            size: 13,
                            weight: '500'
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    cornerRadius: 8,
                    titleFont: {
                        size: 14,
                        weight: '600'
                    },
                    bodyFont: {
                        size: 13
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)',
                        drawBorder: false
                    },
                    ticks: {
                        font: {
                            family: 'Inter',
                            size: 12
                        }
                    }
                },
                x: {
                    grid: {
                        display: false,
                        drawBorder: false
                    },
                    ticks: {
                        font: {
                            family: 'Inter',
                            size: 12
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
