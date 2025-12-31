# 🔧 QUICK FIX - Payment Flow Error

## ❌ Masalah:
Error "Call to undefined method App\Http\Controllers\Customer\PaymentController" terjadi karena:
1. PaymentController untuk customer belum dibuat
2. Route payment belum didaftarkan
3. Midtrans package belum diinstall

## ✅ SOLUSI CEPAT (Tanpa Midtrans):

### Opsi 1: Gunakan Sistem Pembayaran yang Sudah Ada

Sistem laundry sudah punya fitur pembayaran di admin panel. Untuk sementara:

1. **Customer** melihat total tagihan di dashboard/order detail
2. **Customer** transfer ke rekening laundry
3. **Customer** upload bukti transfer (jika fitur ada)
4. **Admin** verifikasi pembayaran di admin panel
5. **Admin** update status pembayaran jadi "Lunas"

### Opsi 2: Implementasi Midtrans (Recommended untuk Production)

Jika ingin menggunakan Midtrans payment gateway:

#### Step 1: Install Midtrans Package
```bash
composer require midtrans/midtrans-php
```

#### Step 2: Update .env
```env
MIDTRANS_SERVER_KEY=your_server_key
MIDTRANS_CLIENT_KEY=your_client_key
MIDTRANS_IS_PRODUCTION=false
```

#### Step 3: Tambahkan Routes
File: `routes/web.php`

```php
// Customer - Payment (tambahkan di dalam customer middleware group)
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/orders/{order}/payment', [App\Http\Controllers\Customer\PaymentController::class, 'show'])->name('orders.payment');
    Route::get('/payment/finish', [App\Http\Controllers\Customer\PaymentController::class, 'finish'])->name('payment.finish');
    Route::get('/payment/unfinish', [App\Http\Controllers\Customer\PaymentController::class, 'unfinish'])->name('payment.unfinish');
    Route::get('/payment/error', [App\Http\Controllers\Customer\PaymentController::class, 'error'])->name('payment.error');
});

// Midtrans Callback (no auth)
Route::post('/midtrans/notification', [App\Http\Controllers\MidtransCallbackController::class, 'handle'])->name('midtrans.callback');
```

#### Step 4: Files Sudah Dibuat
Semua file controller dan view untuk Midtrans sudah dibuat:
- ✅ `app/Http/Controllers/Customer/PaymentController.php`
- ✅ `app/Http/Controllers/MidtransCallbackController.php`
- ✅ `app/Services/MidtransService.php`
- ✅ `config/midtrans.php`
- ✅ `resources/views/customer/orders/payment.blade.php`

Tinggal:
1. Install package Midtrans
2. Tambahkan routes
3. Update .env dengan credentials Midtrans

## 🎯 REKOMENDASI SEMENTARA:

Untuk menghindari error, **JANGAN** klik tombol/link pembayaran dari customer side dulu sampai:
1. Midtrans package terinstall, ATAU
2. Menggunakan sistem pembayaran manual yang sudah ada

### Cara Bypass Error Sementara:

**Admin** bisa langsung update status pembayaran di admin panel:
1. Buka order detail di admin
2. Update "Status Pembayaran" jadi "Lunas"
3. Update "Status Pesanan" jadi "Dalam Proses"
4. Simpan

Ini akan membuat order bisa dilanjutkan tanpa perlu payment gateway.

## 📝 TODO untuk Production:

- [ ] Install Midtrans package
- [ ] Daftar akun Midtrans (sandbox untuk testing)
- [ ] Get Server Key & Client Key
- [ ] Update .env
- [ ] Tambahkan routes payment
- [ ] Test payment flow end-to-end
- [ ] Switch ke production Midtrans setelah testing

## 🚀 Quick Commands:

```bash
# Install Midtrans
composer require midtrans/midtrans-php

# Clear cache
php artisan config:clear
php artisan route:clear
php artisan cache:clear
```

---

**Status:** ⚠️ Payment gateway belum aktif, gunakan manual payment dulu atau install Midtrans.
