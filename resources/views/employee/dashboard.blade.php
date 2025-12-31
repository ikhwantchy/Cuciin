<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard - Laundry Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="#">Laundry Employee</a>
            <div class="navbar-nav ms-auto">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <h1>Employee Dashboard</h1>
        
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Total Orders</h5>
                        <h3>{{ $totalOrders }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Processing Orders</h5>
                        <h3>{{ $processingOrders }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Completed Orders</h5>
                        <h3>{{ $completedOrders }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <h3>Recent Orders</h3>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Order Number</th>
                                <th>Customer</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Total</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                            <tr>
                                <td><strong>{{ $order->order_number }}</strong></td>
                                <td>{{ $order->customer->name }}</td>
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
                                    @php
                                        $codPayment = $order->payments()
                                            ->where('payment_method', 'cod')
                                            ->where('status', 'pending')
                                            ->first();
                                    @endphp
                                    
                                    @if($codPayment)
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-cash"></i> COD - Pending
                                        </span>
                                    @elseif($order->payment_status == 'lunas')
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle"></i> Lunas
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                                        </span>
                                    @endif
                                </td>
                                <td><strong>Rp {{ number_format($order->final_amount, 0, ',', '.') }}</strong></td>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @php
                                        $codPayment = $order->payments()
                                            ->where('payment_method', 'cod')
                                            ->where('status', 'pending')
                                            ->first();
                                    @endphp
                                    
                                    @if($codPayment && in_array($order->status, ['dalam_pengantaran', 'selesai']))
                                        <form action="{{ route('employee.payments.mark-paid', $codPayment) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Konfirmasi pembayaran COD sebesar Rp {{ number_format($codPayment->amount, 0, ',', '.') }}?')">
                                                <i class="bi bi-check-circle"></i> Mark as Paid
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
