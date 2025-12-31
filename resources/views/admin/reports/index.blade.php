@extends('layouts.admin')

@section('title', 'Laporan - Laundry Management System')

@section('content')
<div class="page-wrapper">
    {{-- Header Card --}}
    <div class="page-header-card">
        <div class="page-header-left">
            <div class="page-title-with-icon">
                <i class="fa-solid fa-chart-line page-title-icon"></i>
                <div>
                    <h1 class="page-title">Laporan</h1>
                    <p class="page-subtitle">Ringkasan performa usaha Anda dalam satu halaman</p>
                </div>
            </div>
        </div>
        <div class="page-header-right">
            <form action="{{ route('admin.reports.index') }}" method="GET" class="d-inline">
                <input type="hidden" name="date_range" value="{{ $dateRange }}">
                @if($dateRange == 'custom')
                    <input type="hidden" name="from" value="{{ $dateFrom }}">
                    <input type="hidden" name="to" value="{{ $dateTo }}">
                @endif
                <input type="hidden" name="status" value="{{ $status }}">
                <input type="hidden" name="payment_status" value="{{ $paymentStatus }}">
                <input type="hidden" name="service_id" value="{{ $serviceId }}">
                <input type="hidden" name="employee_id" value="{{ $employeeId }}">
                <input type="hidden" name="keyword" value="{{ $keyword }}">
                <button type="submit" formaction="{{ route('admin.reports.export') }}" formmethod="POST" class="btn-primary-action">
                    @csrf
                    <i class="fa-solid fa-download"></i>
                    <span>Unduh Laporan</span>
                </button>
            </form>
        </div>
    </div>

    {{-- SECTION B: Filter Bar (Collapsible) --}}
    <div class="page-card mb-4" style="background-color: transparent; border: none; box-shadow: none; padding: 0;">
        <button class="btn btn-light w-100 d-flex justify-content-between align-items-center p-3 rounded-4 bg-white shadow-sm border" type="button" data-bs-toggle="collapse" data-bs-target="#reportFilterCollapse" aria-expanded="false" aria-controls="reportFilterCollapse" style="border: 1px solid #e5e7eb;">
            <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-filter text-primary"></i>
                <span class="fw-semibold text-dark">Filter Laporan</span>
            </div>
            <i class="fa-solid fa-chevron-down text-muted"></i>
        </button>
        
        <div class="collapse mt-3" id="reportFilterCollapse">
            <div class="page-card">
                <form action="{{ route('admin.reports.index') }}" method="GET" id="filterForm">
                    <div class="row g-3">
                        {{-- Date Range Preset --}}
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-muted text-uppercase">Rentang Waktu</label>
                            <select name="date_range" class="form-select bg-light border-0" id="dateRangeSelect">
                                <option value="today" {{ $dateRange == 'today' ? 'selected' : '' }}>Hari ini</option>
                                <option value="yesterday" {{ $dateRange == 'yesterday' ? 'selected' : '' }}>Kemarin</option>
                                <option value="this_week" {{ $dateRange == 'this_week' ? 'selected' : '' }}>Minggu ini</option>
                                <option value="this_month" {{ $dateRange == 'this_month' ? 'selected' : '' }}>Bulan ini</option>
                                <option value="custom" {{ $dateRange == 'custom' ? 'selected' : '' }}>Rentang Tanggal</option>
                            </select>
                        </div>

                        {{-- Custom Date From --}}
                        <div class="col-md-2" id="dateFromWrapper" style="display: {{ $dateRange == 'custom' ? 'block' : 'none' }};">
                            <label class="form-label small fw-semibold text-muted text-uppercase">Dari</label>
                            <input type="date" name="from" class="form-control bg-light border-0" value="{{ $dateFrom }}">
                        </div>

                        {{-- Custom Date To --}}
                        <div class="col-md-2" id="dateToWrapper" style="display: {{ $dateRange == 'custom' ? 'block' : 'none' }};">
                            <label class="form-label small fw-semibold text-muted text-uppercase">Sampai</label>
                            <input type="date" name="to" class="form-control bg-light border-0" value="{{ $dateTo }}">
                        </div>

                        {{-- Status Order --}}
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold text-muted text-uppercase">Status Order</label>
                            <select name="status" class="form-select bg-light border-0">
                                <option value="">Semua Status</option>
                                <option value="menunggu_penjemputan" {{ $status == 'menunggu_penjemputan' ? 'selected' : '' }}>Menunggu Penjemputan</option>
                                <option value="sedang_dijemput" {{ $status == 'sedang_dijemput' ? 'selected' : '' }}>Sedang Dijemput</option>
                                <option value="sedang_ditimbang" {{ $status == 'sedang_ditimbang' ? 'selected' : '' }}>Sedang Ditimbang</option>
                                <option value="menunggu_pembayaran" {{ $status == 'menunggu_pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                                <option value="dalam_proses" {{ $status == 'dalam_proses' ? 'selected' : '' }}>Dalam Proses</option>
                                <option value="siap_diantar" {{ $status == 'siap_diantar' ? 'selected' : '' }}>Siap Diantar</option>
                                <option value="dalam_pengantaran" {{ $status == 'dalam_pengantaran' ? 'selected' : '' }}>Dalam Pengantaran</option>
                                <option value="selesai" {{ $status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="batal" {{ $status == 'batal' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>

                        {{-- Payment Status --}}
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-muted text-uppercase">Status Pembayaran</label>
                            <select name="payment_status" class="form-select bg-light border-0">
                                <option value="">Semua Status</option>
                                <option value="belum_dibayar" {{ $paymentStatus == 'belum_dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                                <option value="menunggu_verifikasi" {{ $paymentStatus == 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                                <option value="lunas" {{ $paymentStatus == 'lunas' ? 'selected' : '' }}>Lunas</option>
                                <option value="ditolak" {{ $paymentStatus == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>

                        {{-- Service Filter --}}
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-muted text-uppercase">Layanan</label>
                            <select name="service_id" class="form-select bg-light border-0">
                                <option value="">Semua Layanan</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" {{ $serviceId == $service->id ? 'selected' : '' }}>
                                        {{ $service->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Employee Filter --}}
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-muted text-uppercase">Karyawan</label>
                            <select name="employee_id" class="form-select bg-light border-0">
                                <option value="">Semua Karyawan</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}" {{ $employeeId == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Keyword Search --}}
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-muted text-uppercase">Pencarian</label>
                            <input type="text" name="keyword" class="form-control bg-light border-0" 
                                   placeholder="Cari kode, pelanggan..." 
                                   value="{{ $keyword }}">
                        </div>

                        {{-- Action Buttons --}}
                        <div class="col-md-3 d-flex align-items-end gap-2">
                            <button type="submit" class="btn btn-primary flex-fill py-2 fw-semibold shadow-sm text-uppercase" style="letter-spacing: 0.5px;">
                                <i class="fas fa-filter me-2"></i>
                                Terapkan Filter
                            </button>
                            <a href="{{ route('admin.reports.index') }}" class="btn btn-light py-2 px-3 border shadow-sm" title="Reset">
                                <i class="fas fa-redo"></i>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- SECTION C: KPI Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="kpi-card kpi-income">
                <div class="kpi-icon">
                    <i class="fa-solid fa-coins"></i>
                </div>
                <div class="kpi-content">
                    <div class="kpi-label">Total Pendapatan</div>
                    <div class="kpi-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                    <div class="kpi-subtext">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</div>
                    <div class="kpi-progress"></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="kpi-card kpi-orders-today">
                <div class="kpi-icon">
                    <i class="fa-solid fa-cart-shopping"></i>
                </div>
                <div class="kpi-content">
                    <div class="kpi-label">Total Order</div>
                    <div class="kpi-value">{{ $totalOrdersCount }}</div>
                    <div class="kpi-subtext">Jumlah order pada periode ini</div>
                    <div class="kpi-progress"></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="kpi-card kpi-in-progress">
                <div class="kpi-icon">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
                <div class="kpi-content">
                    <div class="kpi-label">Rata-rata Nilai Order</div>
                    <div class="kpi-value">Rp {{ number_format($avgOrderValue, 0, ',', '.') }}</div>
                    <div class="kpi-subtext">Average order value</div>
                    <div class="kpi-progress"></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="kpi-card kpi-new-customers">
                <div class="kpi-icon">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <div class="kpi-content">
                    <div class="kpi-label">Pelanggan Baru</div>
                    <div class="kpi-value">{{ $newCustomers }}</div>
                    <div class="kpi-subtext">Pelanggan baru pada periode ini</div>
                    <div class="kpi-progress"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION D: Chart & Status Summary --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <h3 class="dashboard-card-title">Grafik Order & Pendapatan</h3>
                </div>
                <div class="dashboard-card-body">
                    <div class="chart-container">
                        <canvas id="reportsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <h3 class="dashboard-card-title">Ringkasan Status Order</h3>
                </div>
                <div class="dashboard-card-body">
                    <div class="status-list">
                        <div class="status-item">
                            <div class="status-label">
                                <span class="status-dot warning"></span>
                                <span>Menunggu</span>
                            </div>
                            <span class="status-badge warning">
                                {{ ($statusBreakdown['menunggu_penjemputan'] ?? 0) + ($statusBreakdown['sedang_dijemput'] ?? 0) + ($statusBreakdown['sedang_ditimbang'] ?? 0) + ($statusBreakdown['menunggu_pembayaran'] ?? 0) }}
                            </span>
                        </div>
                        <div class="status-item">
                            <div class="status-label">
                                <span class="status-dot primary"></span>
                                <span>Proses</span>
                            </div>
                            <span class="status-badge primary">{{ $statusBreakdown['dalam_proses'] ?? 0 }}</span>
                        </div>
                        <div class="status-item">
                            <div class="status-label">
                                <span class="status-dot info"></span>
                                <span>Siap/Antar</span>
                            </div>
                            <span class="status-badge info">{{ ($statusBreakdown['siap_diantar'] ?? 0) + ($statusBreakdown['dalam_pengantaran'] ?? 0) }}</span>
                        </div>
                        <div class="status-item">
                            <div class="status-label">
                                <span class="status-dot success"></span>
                                <span>Selesai</span>
                            </div>
                            <span class="status-badge success">{{ $statusBreakdown['selesai'] ?? 0 }}</span>
                        </div>
                        <div class="status-item">
                            <div class="status-label">
                                <span class="status-dot danger"></span>
                                <span>Batal</span>
                            </div>
                            <span class="status-badge danger">{{ $statusBreakdown['batal'] ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION E: Detailed Table --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <h3 class="dashboard-card-title">Detail Laporan Order</h3>
                    <div class="d-flex align-items-center gap-3">
                        <span class="text-muted" style="font-size: 0.875rem;">
                            Total data: <strong>{{ $orders->total() }}</strong>
                        </span>
                    </div>
                </div>
                <div class="dashboard-card-body">
                    <div class="table-responsive">
                        <table class="dashboard-table">
                            <thead>
                                <tr>
                                    <th>Kode Order</th>
                                    <th>Tanggal Order</th>
                                    <th>Pelanggan</th>
                                    <th>Layanan Utama</th>
                                    <th>Kasir/Karyawan</th>
                                    <th>Status Order</th>
                                    <th>Status Pembayaran</th>
                                    <th>Total</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $order)
                                    @php
                                        $serviceNames = $order->items->pluck('service.name')->filter()->unique();
                                        $mainService = $serviceNames->count() > 1 
                                            ? 'Multi Layanan' 
                                            : ($serviceNames->first() ?? 'N/A');
                                    @endphp
                                    <tr>
                                        <td class="fw-bold">{{ $order->order_number }}</td>
                                        <td>{{ $order->order_date ? \Carbon\Carbon::parse($order->order_date)->format('d/m/Y') : 'N/A' }}</td>
                                        <td>{{ $order->customer->name ?? 'N/A' }}</td>
                                        <td>{{ $mainService }}</td>
                                        <td>{{ $order->employee->name ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-{{ 
                                                $order->status == 'selesai' ? 'success' : 
                                                (in_array($order->status, ['dalam_proses', 'siap_diantar', 'dalam_pengantaran']) ? 'primary' : 
                                                (in_array($order->status, ['menunggu_penjemputan', 'sedang_dijemput', 'sedang_ditimbang', 'menunggu_pembayaran']) ? 'warning' : 'danger')) 
                                            }}">
                                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{
                                                $order->payment_status == 'lunas' ? 'success' :
                                                ($order->payment_status == 'menunggu_verifikasi' ? 'info' : 
                                                ($order->payment_status == 'ditolak' ? 'danger' : 'warning'))
                                            }}">
                                                {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                                            </span>
                                        </td>
                                        <td class="fw-bold">Rp {{ number_format($order->final_amount, 0, ',', '.') }}</td>
                                        <td>
                                            <a href="{{ route('admin.orders.show', $order->id) }}" 
                                               class="btn btn-sm btn-outline-primary">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-5">
                                            <div class="empty-state">
                                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                                <p class="text-muted mb-0">Belum ada order pada periode ini.</p>
                                                <p class="text-muted">Coba ubah filter tanggal atau status.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    @if($orders->hasPages())
                        <div class="mt-4">
                            {{ $orders->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    /* Fix pagination icon size - Force override inline styles */
    .pagination svg,
    .pagination svg path {
        width: 16px !important;
        height: 16px !important;
        max-width: 16px !important;
        max-height: 16px !important;
    }
    
    .pagination .page-link {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        min-width: 36px !important;
        height: 36px !important;
        padding: 0.5rem !important;
    }
    
    .pagination .page-link svg {
        display: block !important;
        width: 16px !important;
        height: 16px !important;
    }
    
    .pagination .page-item {
        margin: 0 2px;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Date range toggle
    document.getElementById('dateRangeSelect').addEventListener('change', function() {
        const isCustom = this.value === 'custom';
        document.getElementById('dateFromWrapper').style.display = isCustom ? 'block' : 'none';
        document.getElementById('dateToWrapper').style.display = isCustom ? 'block' : 'none';
    });

    // Reports Chart
    const ctx = document.getElementById('reportsChart').getContext('2d');
    const reportsChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartData['labels']),
            datasets: [
                {
                    label: 'Jumlah Order',
                    data: @json($chartData['ordersCount']),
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
                },
                {
                    label: 'Pendapatan (Rp)',
                    data: @json($chartData['revenuePerDay']),
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true,
                    borderWidth: 3,
                    pointBackgroundColor: '#3b82f6',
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
                    },
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.dataset.label === 'Pendapatan (Rp)') {
                                label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                            } else {
                                label += context.parsed.y;
                            }
                            return label;
                        }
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
                        },
                        callback: function(value) {
                            return value.toLocaleString('id-ID');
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
