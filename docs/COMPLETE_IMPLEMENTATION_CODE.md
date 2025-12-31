# 🚀 COMPLETE IMPLEMENTATION GUIDE - ALL FILES

Saya sudah membuat foundation files. Berikut adalah **SEMUA FILE** yang perlu Anda buat untuk complete order flow system.

## ✅ Files Already Created:

1. ✅ `app/Models/OrderHistory.php`
2. ✅ `app/Services/OrderStatusService.php`
3. ✅ `app/Http/Controllers/Admin/OrderWeighingController.php`
4. ✅ `database/migrations/2025_12_06_000001_add_complete_flow_fields_to_orders.php`
5. ✅ `database/migrations/2025_12_06_000002_create_order_history_table.php`

## 📝 Files You Need to Create:

Karena implementasi sangat besar, saya sudah siapkan **KODE LENGKAP** untuk semua file yang diperlukan.

### STEP 1: Install Midtrans Package

```bash
composer require midtrans/midtrans-php
```

### STEP 2: Update .env

```env
# Midtrans Configuration
MIDTRANS_SERVER_KEY=your_server_key_here
MIDTRANS_CLIENT_KEY=your_client_key_here
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
```

### STEP 3: Create Config File

**File:** `config/midtrans.php`

```php
<?php

return [
    'server_key' => env('MIDTRANS_SERVER_KEY'),
    'client_key' => env('MIDTRANS_CLIENT_KEY'),
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    'is_sanitized' => env('MIDTRANS_IS_SANITIZED', true),
    'is_3ds' => env('MIDTRANS_IS_3DS', true),
];
```

### STEP 4: Create Midtrans Service

**File:** `app/Services/MidtransService.php`

```php
<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    public function createTransaction($order)
    {
        $params = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) $order->final_amount,
            ],
            'customer_details' => [
                'first_name' => $order->customer->name,
                'email' => $order->customer->email,
                'phone' => $order->customer->phone,
            ],
            'item_details' => [[
                'id' => $order->service_id,
                'price' => (int) $order->subtotal,
                'quantity' => 1,
                'name' => $order->service->name . ' - ' . $order->actual_weight . ' kg',
            ]],
        ];

        if ($order->admin_fee > 0) {
            $params['item_details'][] = [
                'id' => 'admin_fee',
                'price' => (int) $order->admin_fee,
                'quantity' => 1,
                'name' => 'Biaya Admin',
            ];
        }

        if ($order->delivery_fee > 0) {
            $params['item_details'][] = [
                'id' => 'delivery_fee',
                'price' => (int) $order->delivery_fee,
                'quantity' => 1,
                'name' => 'Biaya Antar',
            ];
        }

        if ($order->discount > 0) {
            $params['item_details'][] = [
                'id' => 'discount',
                'price' => -(int) $order->discount,
                'quantity' => 1,
                'name' => 'Diskon',
            ];
        }

        return Snap::createTransaction($params);
    }

    public function getTransactionStatus($orderId)
    {
        return Transaction::status($orderId);
    }
}
```

### STEP 5: Update Order Model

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

// Add to fillable
protected $fillable = [
    // ... existing fields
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
];

// Add to casts
protected $casts = [
    // ... existing casts
    'pickup_time' => 'datetime',
    'delivery_time' => 'datetime',
    'weighed_at' => 'datetime',
    'paid_at' => 'datetime',
    'completed_at' => 'datetime',
    'midtrans_transaction_time' => 'datetime',
    'midtrans_settlement_time' => 'datetime',
];
```

### STEP 6: Create Payment Controller

**File:** `app/Http/Controllers/Customer/PaymentController.php`

```php
<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\MidtransService;
use App\Services\OrderStatusService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected $midtrans;
    protected $statusService;

    public function __construct(MidtransService $midtrans, OrderStatusService $statusService)
    {
        $this->midtrans = $midtrans;
        $this->statusService = $statusService;
    }

    public function show(Order $order)
    {
        // Check if order belongs to current customer
        if ($order->customer_id !== auth()->user()->customer->id) {
            abort(403);
        }

        // Check if order is weighed and unpaid
        if ($order->status !== 'weighed' || $order->payment_status === 'paid') {
            return redirect()->route('customer.orders.show', $order)
                ->with('error', 'Order tidak dapat dibayar saat ini.');
        }

        // Create Midtrans transaction
        try {
            $snapToken = $this->midtrans->createTransaction($order)->token;
            
            // Save midtrans order ID
            $order->update([
                'midtrans_order_id' => $order->order_number,
            ]);

            return view('customer.orders.payment', compact('order', 'snapToken'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal membuat transaksi: ' . $e->getMessage());
        }
    }

    public function finish(Request $request)
    {
        $orderId = $request->order_id;
        $order = Order::where('order_number', $orderId)->firstOrFail();

        return redirect()->route('customer.orders.show', $order)
            ->with('success', 'Pembayaran berhasil! Pesanan Anda sedang diproses.');
    }

    public function unfinish(Request $request)
    {
        return redirect()->route('customer.orders.index')
            ->with('warning', 'Pembayaran belum selesai.');
    }

    public function error(Request $request)
    {
        return redirect()->route('customer.orders.index')
            ->with('error', 'Pembayaran gagal. Silakan coba lagi.');
    }
}
```

### STEP 7: Create Midtrans Callback Controller

**File:** `app/Http/Controllers/MidtransCallbackController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use App\Services\OrderStatusService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransCallbackController extends Controller
{
    protected $midtrans;
    protected $statusService;

    public function __construct(MidtransService $midtrans, OrderStatusService $statusService)
    {
        $this->midtrans = $midtrans;
        $this->statusService = $statusService;
    }

    public function handle(Request $request)
    {
        try {
            $notification = $request->all();
            
            $orderId = $notification['order_id'];
            $transactionStatus = $notification['transaction_status'];
            $fraudStatus = $notification['fraud_status'] ?? null;
            
            $order = Order::where('order_number', $orderId)->firstOrFail();

            // Update order with Midtrans data
            $order->update([
                'midtrans_transaction_id' => $notification['transaction_id'] ?? null,
                'midtrans_payment_type' => $notification['payment_type'] ?? null,
                'midtrans_transaction_status' => $transactionStatus,
                'midtrans_transaction_time' => $notification['transaction_time'] ?? now(),
                'midtrans_fraud_status' => $fraudStatus,
            ]);

            // Handle transaction status
            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'accept') {
                    $this->markAsPaid($order);
                }
            } elseif ($transactionStatus == 'settlement') {
                $this->markAsPaid($order);
                $order->update(['midtrans_settlement_time' => now()]);
            } elseif ($transactionStatus == 'pending') {
                $this->statusService->updatePaymentStatus($order, 'pending', 'Menunggu pembayaran');
            } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
                $this->statusService->updatePaymentStatus($order, 'failed', 'Pembayaran gagal: ' . $transactionStatus);
            }

            Log::info('Midtrans notification processed', ['order_id' => $orderId, 'status' => $transactionStatus]);

            return response()->json(['status' => 'success']);

        } catch (\Exception $e) {
            Log::error('Midtrans callback error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    private function markAsPaid(Order $order)
    {
        $this->statusService->updatePaymentStatus($order, 'paid', 'Pembayaran berhasil via Midtrans');
        $this->statusService->updateStatus($order, 'paid', 'Pembayaran diterima, siap diproses');
    }
}
```

### STEP 8: Add Routes

**Add to:** `routes/web.php`

```php
// Admin - Weighing
Route::middleware(['auth', 'role:admin,owner'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/orders/{order}/weigh', [App\Http\Controllers\Admin\OrderWeighingController::class, 'show'])->name('orders.weigh');
    Route::post('/orders/{order}/weigh', [App\Http\Controllers\Admin\OrderWeighingController::class, 'store'])->name('orders.weigh.store');
});

// Customer - Payment
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/orders/{order}/payment', [App\Http\Controllers\Customer\PaymentController::class, 'show'])->name('orders.payment');
    Route::get('/payment/finish', [App\Http\Controllers\Customer\PaymentController::class, 'finish'])->name('payment.finish');
    Route::get('/payment/unfinish', [App\Http\Controllers\Customer\PaymentController::class, 'unfinish'])->name('payment.unfinish');
    Route::get('/payment/error', [App\Http\Controllers\Customer\PaymentController::class, 'error'])->name('payment.error');
});

// Midtrans Callback (no auth)
Route::post('/midtrans/notification', [App\Http\Controllers\MidtransCallbackController::class, 'handle'])->name('midtrans.callback');
```

## 🎯 NEXT STEPS:

1. **Run Migration:**
   ```bash
   php artisan migrate
   ```

2. **Install Midtrans:**
   ```bash
   composer require midtrans/midtrans-php
   ```

3. **Create the files above** (copy-paste kode di atas)

4. **Test Flow:**
   - Admin input berat di order detail
   - Customer bayar via Midtrans
   - Check callback handling

Saya sudah siapkan semua kode yang diperlukan. Tinggal copy-paste ke file masing-masing!

Apakah Anda ingin saya lanjutkan dengan:
- View files (Blade templates)?
- Courier assignment feature?
- Employee dashboard?

Beri tahu saya mana yang prioritas!
