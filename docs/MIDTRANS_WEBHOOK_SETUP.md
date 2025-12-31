# 🔔 Setup Midtrans Auto Update Payment Status

## ✅ **Yang Sudah Dibuat:**

1. ✅ **MidtransWebhookController** - Controller untuk handle notifikasi dari Midtrans
2. ✅ **Route webhook** - `/midtrans/notification`
3. ✅ **CSRF exception** - Webhook bisa diakses tanpa CSRF token

---

## 📋 **Cara Setup:**

### **Step 1: Upload File Baru ke Server**

Upload file ini ke server:

**File:** `app/Http/Controllers/MidtransWebhookController.php`
- **Path di server:** `laravel/app/Http/Controllers/MidtransWebhookController.php`

**File:** `routes/web.php` (sudah di-update)
- **Path di server:** `laravel/routes/web.php`

### **Step 2: Clear Cache di Server**

```bash
cd ~/laravel
php artisan route:clear
php artisan cache:clear
php artisan config:clear
```

### **Step 3: Setup Webhook URL di Midtrans Dashboard**

1. **Login ke Midtrans Dashboard:**
   - Sandbox: https://dashboard.sandbox.midtrans.com
   - Production: https://dashboard.midtrans.com

2. **Navigate ke Settings → Configuration:**
   - Klik menu **Settings**
   - Pilih **Configuration**

3. **Set Payment Notification URL:**
   ```
   https://cuciin.my.id/midtrans/notification
   ```

4. **Set Finish Redirect URL (Optional):**
   ```
   https://cuciin.my.id/customer/orders
   ```

5. **Set Unfinish Redirect URL (Optional):**
   ```
   https://cuciin.my.id/customer/orders
   ```

6. **Set Error Redirect URL (Optional):**
   ```
   https://cuciin.my.id/customer/orders
   ```

7. **Klik "Update"** untuk save

---

## 🔐 **Pastikan Server Key Sudah Benar:**

Cek file `.env` di server:

```bash
nano ~/laravel/.env
```

Pastikan ada:

```env
# Midtrans Configuration
MIDTRANS_SERVER_KEY=your-server-key-here
MIDTRANS_CLIENT_KEY=your-client-key-here
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
```

**Cara dapat Server Key:**
1. Login Midtrans Dashboard
2. Settings → Access Keys
3. Copy **Server Key**

---

## 🧪 **Test Webhook:**

### **Test di Local (Development):**

Gunakan **ngrok** untuk expose local ke internet:

```bash
ngrok http 8000
```

Lalu set webhook URL di Midtrans:
```
https://your-ngrok-url.ngrok.io/midtrans/notification
```

### **Test di Production:**

1. **Buat order baru** di customer dashboard
2. **Pilih payment method** (e.g., GoPay, Bank Transfer)
3. **Lakukan pembayaran** di Midtrans
4. **Cek status payment** - seharusnya auto update jadi "Paid"

---

## 📊 **Monitoring Webhook:**

### **Cek Log di Server:**

```bash
# Lihat log Laravel
tail -f ~/laravel/storage/logs/laravel.log

# Atau cek log terbaru
tail -100 ~/laravel/storage/logs/laravel.log | grep "Midtrans"
```

### **Log yang Akan Muncul:**

**Saat webhook diterima:**
```
[timestamp] local.INFO: Midtrans Notification Received: {...}
```

**Saat payment status di-update:**
```
[timestamp] local.INFO: Payment status updated: {"payment_id":1,"order_id":"ORD-123","status":"paid"}
```

---

## 🔄 **Flow Auto Update:**

```
1. Customer bayar via Midtrans
   ↓
2. Midtrans kirim notifikasi ke webhook
   ↓
3. Webhook verify signature
   ↓
4. Update payment status di database
   ↓
5. Update order status (jika payment berhasil)
   ↓
6. Customer lihat status "Paid" di dashboard
```

---

## ⚠️ **Troubleshooting:**

### **Webhook tidak jalan:**

1. **Cek route:**
   ```bash
   cd ~/laravel
   php artisan route:list | grep midtrans
   ```
   
   Seharusnya ada:
   ```
   POST  midtrans/notification
   ```

2. **Cek CSRF exception:**
   - Pastikan `midtrans/notification` ada di `bootstrap/app.php`

3. **Cek Midtrans Dashboard:**
   - Settings → Configuration
   - Pastikan Payment Notification URL sudah benar

4. **Cek log error:**
   ```bash
   tail -100 ~/laravel/storage/logs/laravel.log
   ```

### **Payment status tidak update:**

1. **Cek apakah webhook diterima:**
   ```bash
   tail -100 ~/laravel/storage/logs/laravel.log | grep "Midtrans Notification"
   ```

2. **Cek signature key:**
   - Pastikan `MIDTRANS_SERVER_KEY` di `.env` benar

3. **Cek payment record:**
   ```bash
   # Di database, cek apakah transaction_id sesuai
   ```

---

## 🎯 **Status Mapping:**

| Midtrans Status | App Status | Order Status |
|----------------|-----------|--------------|
| `settlement` | `paid` | `confirmed` |
| `capture` (fraud=accept) | `paid` | `confirmed` |
| `pending` | `pending` | `pending` |
| `deny` | `failed` | `pending` |
| `expire` | `failed` | `pending` |
| `cancel` | `failed` | `pending` |

---

## ✅ **Checklist Setup:**

- [ ] Upload `MidtransWebhookController.php` ke server
- [ ] Upload `routes/web.php` yang sudah di-update
- [ ] Clear cache di server
- [ ] Set webhook URL di Midtrans Dashboard
- [ ] Verify Server Key di `.env`
- [ ] Test payment & cek auto update
- [ ] Monitor log untuk debugging

---

## 📞 **Support:**

Jika ada masalah, cek:
1. Laravel log: `storage/logs/laravel.log`
2. Midtrans Dashboard: Settings → Notification History
3. Server error log: cPanel → Error Log

---

**Setelah setup, payment status akan auto update tanpa perlu manual!** 🎉
