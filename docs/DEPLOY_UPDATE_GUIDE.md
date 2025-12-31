# 🚀 DEPLOY UPDATE KE CUCIIN.MY.ID

## 📋 Checklist Sebelum Deploy

### 1. Build Vite Assets (WAJIB!)
```bash
npm run build
```

**PENTING:** Pastikan build berhasil tanpa error!

---

## 🔧 LANGKAH DEPLOY

### Step 1: Backup Database Production

**Di cPanel → phpMyAdmin:**
1. Pilih database laundry
2. Klik **Export**
3. Download backup (simpan dengan nama: `backup_YYYY-MM-DD.sql`)

### Step 2: Upload Files ke cPanel

**Via File Manager cPanel:**

1. **Upload file-file yang berubah:**
   - `app/Http/Controllers/Admin/OrderWeighingController.php`
   - `app/Http/Controllers/Customer/PaymentController.php`
   - `app/Http/Controllers/MidtransCallbackController.php`
   - `app/Services/MidtransService.php`
   - `app/Services/OrderStatusService.php`
   - `app/Models/OrderHistory.php`
   - `config/midtrans.php`
   - `bootstrap/app.php`
   - `routes/web.php`

2. **Upload Views:**
   - `resources/views/admin/orders/weighing.blade.php`
   - `resources/views/customer/orders/payment.blade.php`
   - `resources/views/customer/orders/payment-manual.blade.php`
   - `resources/views/customer/orders/show.blade.php`
   - `resources/views/employee/tasks/index.blade.php`

3. **Upload Migrations:**
   - `database/migrations/2025_12_06_000001_add_complete_flow_fields_to_orders.php`
   - `database/migrations/2025_12_06_000002_create_order_history_table.php`

4. **Upload Built Assets:**
   - Folder `public/build/` (SELURUH ISI)

### Step 3: Update .env Production

**Di cPanel → File Manager → Edit `.env`:**

Tambahkan konfigurasi Midtrans:

```env
# Midtrans Configuration
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxxxxxxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxxxxxxxxx
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
```

**Ganti dengan Server Key & Client Key dari Midtrans Dashboard Anda!**

### Step 4: Install Midtrans Package

**Via SSH atau Terminal cPanel:**

```bash
cd ~/public_html  # atau path ke folder laundry
composer require midtrans/midtrans-php
```

**Jika tidak ada SSH, upload manual:**
1. Di local, setelah `composer require midtrans/midtrans-php`
2. Upload folder `vendor/midtrans/` ke server

### Step 5: Jalankan Migration

**Via SSH:**

```bash
php artisan migrate
```

**Atau via browser:**
Buat file `migrate.php` di root:

```php
<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->call('migrate');
echo "Migration completed!";
```

Akses: `https://cuciin.my.id/migrate.php`
**HAPUS file ini setelah selesai!**

### Step 6: Clear Cache

**Via SSH:**

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

**Atau via browser:**
Buat file `clear-cache.php`:

```php
<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->call('config:clear');
$kernel->call('cache:clear');
$kernel->call('route:clear');
$kernel->call('view:clear');
echo "Cache cleared!";
```

Akses: `https://cuciin.my.id/clear-cache.php`
**HAPUS file ini setelah selesai!**

### Step 7: Set File Permissions

```bash
chmod -R 755 storage bootstrap/cache
```

---

## 🎯 SETUP MIDTRANS NOTIFICATION URL

### Di Midtrans Dashboard:

1. Login ke https://dashboard.sandbox.midtrans.com/
2. **Settings** → **Configuration**
3. **Payment Notification URL:**
   ```
   https://cuciin.my.id/midtrans/notification
   ```
4. **Save**

**Untuk Production:**
- Ganti ke dashboard production: https://dashboard.midtrans.com/
- Gunakan production keys
- Set notification URL yang sama

---

## ✅ TESTING SETELAH DEPLOY

### 1. Test Weighing Feature
- Login admin
- Buka order yang sudah dijemput
- Klik "Input Timbangan"
- Input berat → Save
- ✅ Status berubah jadi "Menunggu Pembayaran"

### 2. Test Payment Flow
- Login customer
- Buka order yang sudah ditimbang
- Klik "Bayar"
- Pilih metode pembayaran (VA/QRIS)
- ✅ Muncul Midtrans Snap popup

### 3. Test Auto-Update Status
- Bayar via Midtrans (sandbox)
- Simulasi pembayaran di Midtrans dashboard
- Refresh halaman order
- ✅ Status otomatis jadi "Dalam Proses" & "Lunas"

---

## 🔍 TROUBLESHOOTING

### Error "Class not found"
```bash
composer dump-autoload
```

### Assets tidak load
- Pastikan `public/build/` sudah diupload
- Check `.env` → `APP_URL=https://cuciin.my.id`
- Clear browser cache

### Migration error
- Backup database dulu!
- Check apakah migration sudah pernah dijalankan: `php artisan migrate:status`

### Midtrans callback tidak jalan
- Check notification URL di Midtrans dashboard
- Check log: `storage/logs/laravel.log`
- Pastikan route `/midtrans/notification` accessible (no auth, no CSRF)

---

## 📦 QUICK DEPLOY CHECKLIST

- [ ] Build Vite assets (`npm run build`)
- [ ] Backup database production
- [ ] Upload semua file yang berubah
- [ ] Upload `public/build/` folder
- [ ] Update `.env` dengan Midtrans keys
- [ ] Install Midtrans package (`composer require midtrans/midtrans-php`)
- [ ] Jalankan migration (`php artisan migrate`)
- [ ] Clear all cache
- [ ] Set file permissions
- [ ] Setup Midtrans notification URL
- [ ] Test weighing feature
- [ ] Test payment flow
- [ ] Test auto-update status

---

## 🎉 SETELAH DEPLOY BERHASIL

### Update Status Order Lama (Opsional)

Jika ada order lama yang statusnya kosong:

```php
// Via tinker atau buat file PHP
App\Models\Order::whereNotNull('actual_weight')
    ->whereNull('status')
    ->update(['status' => 'dalam_proses', 'payment_status' => 'lunas']);
```

---

## 📞 SUPPORT

Jika ada masalah saat deploy:
1. Check `storage/logs/laravel.log`
2. Check browser console untuk error JS/CSS
3. Test di local dulu sebelum deploy

**Status:** 🚀 Ready to deploy!

---

**PENTING:** 
- Jangan lupa backup database sebelum migration!
- Test di local dulu untuk memastikan semua berfungsi!
- Deploy saat traffic rendah (malam/dini hari)
