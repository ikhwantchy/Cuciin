# 🎯 MIDTRANS VA PAYMENT - TESTING GUIDE

## ✅ Setup Completed:
1. ✅ Midtrans package installed (v2.6)
2. ✅ MidtransService updated to load service from order items
3. ✅ PaymentController updated with better error handling
4. ✅ Logging added for debugging
5. ✅ Cache cleared

## 🔍 Debugging Steps:

### Step 1: Test Payment Flow

1. **Buka order** yang sudah ditimbang (status: menunggu_pembayaran)
2. **Klik tombol "Bayar"** atau pilih metode pembayaran
3. **Lihat hasilnya:**
   - ✅ **Berhasil:** Muncul Midtrans Snap popup
   - ❌ **Gagal:** Muncul error message atau redirect ke manual payment

### Step 2: Check Laravel Logs

Jika masih muncul manual payment, cek log di:
```
storage/logs/laravel.log
```

Cari log entries:
- `Creating Midtrans transaction for order: ORD-XXXXX`
- `Midtrans snap token created successfully: ...`
- `Midtrans transaction creation failed: ...`

### Step 3: Common Issues & Solutions

#### Issue 1: "Midtrans package not installed"
**Solution:**
```bash
composer require midtrans/midtrans-php
php artisan config:clear
```

#### Issue 2: "Config midtrans.server_key not found"
**Solution:** Check `.env` file has:
```env
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxx
MIDTRANS_IS_PRODUCTION=false
```

Then run:
```bash
php artisan config:clear
```

#### Issue 3: "Order items not found" or "Service not found"
**Solution:** Order harus punya order items dengan service. Check database:
```sql
SELECT * FROM order_items WHERE order_id = [order_id];
```

#### Issue 4: "Customer email/phone required"
**Solution:** Sudah di-handle dengan fallback values:
- Email: `customer@laundry.com`
- Phone: `08123456789`

## 📋 Checklist Before Testing:

- [ ] Midtrans package installed
- [ ] `.env` has MIDTRANS_SERVER_KEY and MIDTRANS_CLIENT_KEY
- [ ] Config cache cleared
- [ ] Order status = menunggu_pembayaran
- [ ] Order has actual_weight and final_amount
- [ ] Order has order_items with service

## 🧪 Testing Commands:

```bash
# Check if Midtrans is installed
composer show midtrans/midtrans-php

# Check config
php artisan tinker
>>> config('midtrans.server_key')
>>> config('midtrans.client_key')

# Clear all cache
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Check logs
tail -f storage/logs/laravel.log
```

## 🎯 Expected Behavior:

### When Payment Button Clicked:

1. **PaymentController::show()** is called
2. **Check:** Midtrans class exists? → Yes
3. **Load:** Order items with service
4. **Create:** Midtrans transaction with Snap API
5. **Return:** View with $snapToken
6. **Display:** Midtrans Snap popup with VA options

### Midtrans Snap Popup Should Show:

- ✅ Virtual Account (BCA, BNI, Mandiri, BRI, Permata)
- ✅ QRIS
- ✅ GoPay (if enabled)
- ✅ ShopeePay (if enabled)
- ✅ Credit Card (if enabled)

## 🔧 Quick Fix if Still Manual Payment:

If you still see manual payment page, check:

1. **Laravel Log:** `storage/logs/laravel.log`
2. **Error Message:** What does it say?
3. **Midtrans Dashboard:** Any errors in sandbox dashboard?

## 📞 Next Steps:

1. **Test payment flow** - Click bayar button
2. **Check logs** - See what error appears
3. **Share error** - Send me the error from log
4. **Fix together** - We'll fix based on the actual error

---

**Status:** ✅ Ready for testing!

Silakan test sekarang dan lihat apakah Midtrans Snap popup muncul. Jika masih manual payment, check `storage/logs/laravel.log` untuk error message!
