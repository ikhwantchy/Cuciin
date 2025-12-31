# 🔔 Auto-Update Payment Status - Setup Guide

## Cara Kerja Auto-Update:

Ada 2 cara untuk auto-update payment status:

### ✅ **Cara 1: Manual Check (Sudah Jalan)**
1. User bayar di Midtrans
2. Kembali ke detail order
3. Klik tombol **"Cek Status Pembayaran"** (hijau)
4. Status auto-update dari Midtrans
5. Notifikasi sukses muncul

**Kelebihan:**
- Tidak perlu setup webhook
- Langsung bisa dipakai
- Cocok untuk development

**Kekurangan:**
- User harus klik tombol manual

---

### 🚀 **Cara 2: Webhook Auto-Update (Recommended untuk Production)**

#### A. Development (Local) - Pakai Ngrok

**1. Install Ngrok:**
```bash
# Download dari https://ngrok.com/download
# Atau pakai chocolatey:
choco install ngrok
```

**2. Jalankan Ngrok:**
```bash
ngrok http 8000
```

Output:
```
Forwarding  https://abc123.ngrok.io -> http://localhost:8000
```

**3. Set di Midtrans Dashboard:**
- Login: https://dashboard.sandbox.midtrans.com
- Settings → Configuration
- **Payment Notification URL**: `https://abc123.ngrok.io/midtrans/webhook`
- **Finish Redirect URL**: `https://abc123.ngrok.io/customer/payment/finish`
- Save

**4. Test:**
- Bayar di Midtrans simulator
- Status akan auto-update tanpa perlu klik tombol!

---

#### B. Production (cuciin.my.id)

**Set di Midtrans Dashboard:**
- Login: https://dashboard.midtrans.com (Production)
- Settings → Configuration
- **Payment Notification URL**: `https://cuciin.my.id/midtrans/webhook`
- **Finish Redirect URL**: `https://cuciin.my.id/customer/payment/finish`
- **Unfinish Redirect URL**: `https://cuciin.my.id/customer/payment/unfinish`
- **Error Redirect URL**: `https://cuciin.my.id/customer/payment/error`
- Save

---

## 📱 Notifikasi Pembayaran Berhasil

Notifikasi sudah otomatis muncul saat:
1. **Manual check** → Muncul alert "Pembayaran berhasil! Pesanan Anda sedang diproses."
2. **Webhook** → Status langsung update di database

### Status yang Berubah:

**Customer Side:**
- Payment Status: `menunggu_pembayaran` → `lunas`
- Order Status: `menunggu_pembayaran` → `sedang_dikerjakan`
- Badge berubah jadi hijau "Lunas"

**Admin Side:**
- Dashboard stats auto-update
- Order list menampilkan status "Lunas"
- Bisa mulai proses order

---

## 🧪 Testing Webhook

### Test di Sandbox:
1. Buat order baru
2. Pilih QRIS/VA
3. Bayar di Midtrans simulator
4. Cek log Laravel:
```bash
tail -f storage/logs/laravel.log
```

Kalau webhook jalan, akan ada log:
```
[2025-12-08] local.INFO: Midtrans Notification Received: {...}
[2025-12-08] local.INFO: Order payment status updated: {...}
```

### Manual Trigger Webhook:
1. Login Midtrans Dashboard
2. Transactions → Pilih transaction
3. Klik **"Resend Notification"**
4. Webhook akan di-trigger ulang

---

## 🔧 Troubleshooting

### Webhook tidak jalan?
**Cek:**
1. ✅ URL webhook benar dan accessible
2. ✅ Route `/midtrans/webhook` ada di `web.php`
3. ✅ Firewall tidak block
4. ✅ Ngrok masih running (untuk local)

**Debug:**
```bash
# Cek log
tail -f storage/logs/laravel.log

# Test webhook manual
curl -X POST http://192.168.10.4:8000/midtrans/webhook \
  -H "Content-Type: application/json" \
  -d '{"order_id":"ORD-TEST","transaction_status":"settlement"}'
```

### Status tidak update?
**Cek:**
1. ✅ `order_number` di database sama dengan di Midtrans
2. ✅ Signature verification benar
3. ✅ Status mapping benar (settlement → lunas)

---

## 📊 Status Mapping

| Midtrans Status | Our Payment Status | Our Order Status |
|----------------|-------------------|------------------|
| `pending` | `menunggu_pembayaran` | `menunggu_pembayaran` |
| `settlement` | `lunas` | `sedang_dikerjakan` |
| `capture` (fraud=accept) | `lunas` | `sedang_dikerjakan` |
| `deny` / `expire` / `cancel` | `gagal` | `menunggu_pembayaran` |

---

## ✅ Checklist

**Development:**
- [x] Webhook controller sudah ada
- [x] Manual check status sudah jalan
- [ ] Install Ngrok
- [ ] Set webhook URL di Midtrans
- [ ] Test payment & auto-update

**Production:**
- [ ] Deploy ke cuciin.my.id
- [ ] Set webhook URL production
- [ ] Test dengan Midtrans production
- [ ] Monitor logs

---

## 💡 Tips

1. **Untuk development:** Pakai manual check dulu, webhook nanti saat production
2. **Untuk production:** Wajib setup webhook agar user experience smooth
3. **Monitor logs:** Selalu cek `storage/logs/laravel.log` untuk debug
4. **Test berkala:** Test webhook setiap deploy baru

---

Mau saya install Ngrok dan setup webhook sekarang? Atau pakai manual check dulu untuk development?
