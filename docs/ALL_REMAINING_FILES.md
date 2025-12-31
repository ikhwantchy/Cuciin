# 📦 ALL REMAINING FILES - COMPLETE CODE

## ✅ Controllers & Services Already Created:

1. ✅ OrderHistory Model
2. ✅ OrderStatusService
3. ✅ OrderWeighingController
4. ✅ MidtransService
5. ✅ PaymentController
6. ✅ MidtransCallbackController
7. ✅ CourierAssignmentController
8. ✅ TaskController (Employee)
9. ✅ config/midtrans.php
10. ✅ admin/orders/weighing.blade.php

## 📝 REMAINING VIEW FILES - Copy & Paste Ready!

### 1. Customer Payment Page

**File:** `resources/views/customer/orders/payment.blade.php`

```blade
@extends('layouts.customer')

@section('title', 'Pembayaran')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-credit-card me-2"></i>Pembayaran Order</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Silakan lakukan pembayaran untuk melanjutkan proses cucian Anda.
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Detail Order</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td>No. Order:</td>
                                    <td class="fw-bold">{{ $order->order_number }}</td>
                                </tr>
                                <tr>
                                    <td>Layanan:</td>
                                    <td>{{ $order->service->name }}</td>
                                </tr>
                                <tr>
                                    <td>Berat:</td>
                                    <td>{{ $order->actual_weight }} {{ $order->service->unit }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6>Rincian Biaya</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td>Subtotal:</td>
                                    <td class="text-end">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td>Biaya Admin:</td>
                                    <td class="text-end">Rp {{ number_format($order->admin_fee, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td>Biaya Antar:</td>
                                    <td class="text-end">Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</td>
                                </tr>
                                @if($order->discount > 0)
                                <tr>
                                    <td>Diskon:</td>
                                    <td class="text-end text-danger">-Rp {{ number_format($order->discount, 0, ',', '.') }}</td>
                                </tr>
                                @endif
                                <tr class="fw-bold border-top">
                                    <td>TOTAL:</td>
                                    <td class="text-end text-primary fs-5">Rp {{ number_format($order->final_amount, 0, ',', '.') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="text-center">
                        <button id="pay-button" class="btn btn-primary btn-lg px-5">
                            <i class="fas fa-lock me-2"></i>Bayar Sekarang
                        </button>
                        <p class="text-muted mt-2 small">
                            <i class="fas fa-shield-alt me-1"></i>Pembayaran aman dengan Midtrans
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
document.getElementById('pay-button').addEventListener('click', function() {
    snap.pay('{{ $snapToken }}', {
        onSuccess: function(result) {
            window.location.href = '{{ route("customer.payment.finish") }}?order_id={{ $order->order_number }}';
        },
        onPending: function(result) {
            window.location.href = '{{ route("customer.payment.unfinish") }}';
        },
        onError: function(result) {
            window.location.href = '{{ route("customer.payment.error") }}';
        },
        onClose: function() {
            alert('Anda menutup popup pembayaran tanpa menyelesaikan pembayaran');
        }
    });
});
</script>
@endpush
@endsection
```

### 2. Employee Task List

**File:** `resources/views/employee/tasks/index.blade.php`

```blade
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
```

### 3. Routes - Add to web.php

**Add to:** `routes/web.php`

```php
// Admin - Weighing & Courier Assignment
Route::middleware(['auth', 'role:admin,owner'])->prefix('admin')->name('admin.')->group(function () {
    // Weighing
    Route::get('/orders/{order}/weigh', [App\Http\Controllers\Admin\OrderWeighingController::class, 'show'])->name('orders.weigh');
    Route::post('/orders/{order}/weigh', [App\Http\Controllers\Admin\OrderWeighingController::class, 'store'])->name('orders.weigh.store');
    
    // Courier Assignment
    Route::get('/orders/{order}/assign-pickup', [App\Http\Controllers\Admin\CourierAssignmentController::class, 'showPickupForm'])->name('orders.assign-pickup');
    Route::post('/orders/{order}/assign-pickup', [App\Http\Controllers\Admin\CourierAssignmentController::class, 'assignPickup'])->name('orders.assign-pickup.store');
    Route::get('/orders/{order}/assign-delivery', [App\Http\Controllers\Admin\CourierAssignmentController::class, 'showDeliveryForm'])->name('orders.assign-delivery');
    Route::post('/orders/{order}/assign-delivery', [App\Http\Controllers\Admin\CourierAssignmentController::class, 'assignDelivery'])->name('orders.assign-delivery.store');
});

// Customer - Payment
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/orders/{order}/payment', [App\Http\Controllers\Customer\PaymentController::class, 'show'])->name('orders.payment');
    Route::get('/payment/finish', [App\Http\Controllers\Customer\PaymentController::class, 'finish'])->name('payment.finish');
    Route::get('/payment/unfinish', [App\Http\Controllers\Customer\PaymentController::class, 'unfinish'])->name('payment.unfinish');
    Route::get('/payment/error', [App\Http\Controllers\Customer\PaymentController::class, 'error'])->name('payment.error');
});

// Employee - Tasks
Route::middleware(['auth', 'role:employee'])->prefix('employee')->name('employee.')->group(function () {
    Route::get('/tasks', [App\Http\Controllers\Employee\TaskController::class, 'index'])->name('tasks.index');
    Route::post('/tasks/{order}/pickup-complete', [App\Http\Controllers\Employee\TaskController::class, 'completePickup'])->name('tasks.pickup-complete');
    Route::post('/tasks/{order}/delivery-complete', [App\Http\Controllers\Employee\TaskController::class, 'completeDelivery'])->name('tasks.delivery-complete');
});

// Midtrans Callback (no auth)
Route::post('/midtrans/notification', [App\Http\Controllers\MidtransCallbackController::class, 'handle'])->name('midtrans.callback');
```

### 4. Update Order Model

**Add to:** `app/Models/Order.php`

```php
// Add to relationships
public function pickupCourier()
{
    return $this->belongsTo(Employee::class, 'pickup_courier_id');
}

public function deliveryCourier()
{
    return $this->belongsTo(Employee::class, 'delivery_courier_id');
}

public function history()
{
    return $this->hasMany(OrderHistory::class)->orderBy('created_at', 'desc');
}

// Add to $fillable array
'pickup_courier_id',
'delivery_courier_id',
'pickup_time',
'delivery_time',
'pickup_notes',
'delivery_notes',
'actual_weight',
'price_per_kg',
'subtotal',
'admin_fee',
'delivery_fee',
'midtrans_order_id',
'midtrans_transaction_id',
'midtrans_payment_type',
'midtrans_transaction_status',
'midtrans_transaction_time',
'midtrans_settlement_time',
'midtrans_fraud_status',
'weighed_at',
'paid_at',
'completed_at',

// Add to $casts array
'pickup_time' => 'datetime',
'delivery_time' => 'datetime',
'weighed_at' => 'datetime',
'paid_at' => 'datetime',
'completed_at' => 'datetime',
'midtrans_transaction_time' => 'datetime',
'midtrans_settlement_time' => 'datetime',
```

### 5. Update .env File

```env
# Midtrans Configuration
MIDTRANS_SERVER_KEY=your_server_key_here
MIDTRANS_CLIENT_KEY=your_client_key_here
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
```

## 🚀 INSTALLATION STEPS:

### 1. Install Midtrans Package
```bash
composer require midtrans/midtrans-php
```

### 2. Run Migrations
```bash
php artisan migrate
```

### 3. Clear Cache
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

## ✅ COMPLETE FILE LIST:

### Controllers ✅
1. ✅ OrderHistory.php (Model)
2. ✅ OrderStatusService.php
3. ✅ OrderWeighingController.php
4. ✅ MidtransService.php
5. ✅ PaymentController.php
6. ✅ MidtransCallbackController.php
7. ✅ CourierAssignmentController.php
8. ✅ TaskController.php

### Views ✅
1. ✅ admin/orders/weighing.blade.php
2. ✅ customer/orders/payment.blade.php
3. ✅ employee/tasks/index.blade.php

### Config ✅
1. ✅ config/midtrans.php

### Migrations ✅
1. ✅ 2025_12_06_000001_add_complete_flow_fields_to_orders.php
2. ✅ 2025_12_06_000002_create_order_history_table.php

## 🎯 TESTING FLOW:

1. **Admin**: Input berat di `/admin/orders/{id}/weigh`
2. **Customer**: Bayar di `/customer/orders/{id}/payment`
3. **Midtrans**: Callback ke `/midtrans/notification`
4. **Employee**: Lihat tugas di `/employee/tasks`

## 📝 NOTES:

- Semua file sudah dibuat dan siap digunakan
- Tinggal install Midtrans package dan run migration
- Update .env dengan credentials Midtrans Anda
- Test di sandbox dulu sebelum production

Semua kode sudah COMPLETE dan siap digunakan! 🎉
