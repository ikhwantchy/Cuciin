@extends('layouts.employee')

@section('title', 'Dashboard Karyawan')

@section('content')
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

        <h3 class="mt-4">Order Terbaru</h3>
        @include('employee.partials.orders-table', ['orders' => $recentOrders])
@endsection
