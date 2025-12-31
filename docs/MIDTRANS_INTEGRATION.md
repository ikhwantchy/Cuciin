# Midtrans Integration Documentation

## Files Created/Modified

### Created Files
1. `app/Services/Payments/MidtransService.php` - Service untuk integrasi Midtrans API
2. `app/Http/Controllers/Webhook/MidtransWebhookController.php` - Controller untuk webhook Midtrans
3. `config/midtrans.php` - Konfigurasi Midtrans

### Modified Files
1. `composer.json` - Menambahkan dependency `midtrans/midtrans-php`
2. `app/Models/Payment.php` - Menambahkan field gateway
3. `app/Http/Controllers/Customer/PaymentController.php` - Menambahkan method untuk QRIS dan VA
4. `routes/web.php` - Menambahkan route untuk payment dan webhook
5. `bootstrap/app.php` - Menambahkan CSRF exception untuk webhook
6. `resources/views/customer/orders/show.blade.php` - Menambahkan tombol payment dan display info

## Environment Configuration

Tambahkan ke file `.env`:

```env
# Midtrans Configuration
MIDTRANS_SERVER_KEY=your-server-key-here
MIDTRANS_CLIENT_KEY=your-client-key-here
MIDTRANS_IS_PRODUCTION=false
```

**Catatan**: Jika key kosong, sistem akan fallback ke mock mode.

## Installation Steps

1. Install Midtrans SDK:
```bash
composer require midtrans/midtrans-php
```

2. Run migration (jika belum):
```bash
php artisan migrate
```

3. Configure `.env` dengan Midtrans Sandbox credentials

4. Test webhook URL (untuk development, gunakan ngrok):
```
https://your-domain.com/payment/webhook/midtrans
```

## API Endpoints

### Customer Payment Generation
- **QRIS**: `POST /customer/orders/{order}/pay/qris`
- **Virtual Account**: `POST /customer/orders/{order}/pay/va`
  - Body: `bank` (bca|bni|bri|mandiri|permata)

### Webhook
- **Midtrans Notification**: `POST /payment/webhook/midtrans`
  - No CSRF token required
  - Signature verification included

## Testing Scenarios

### Scenario 1: QRIS Payment (Mock Mode)
1. Login sebagai customer
2. Buat order baru
3. Tunggu admin menimbang dan menghitung harga
4. Klik "Bayar via QRIS"
5. QR Code akan ditampilkan (mock)
6. Untuk simulasi pembayaran, POST ke webhook:
```json
{
  "transaction_status": "settlement",
  "order_id": "ORDER-{id}-{timestamp}",
  "transaction_id": "MOCK-QRIS-xxxxx",
  "signature_key": "any"
}
```

### Scenario 2: Virtual Account Payment (Mock Mode)
1. Login sebagai customer
2. Buat order baru
3. Tunggu admin menimbang
4. Klik "Bayar via Virtual Account"
5. Pilih bank (BCA/BNI/BRI/Mandiri/Permata)
6. Nomor VA akan ditampilkan (mock)
7. Untuk simulasi pembayaran, POST ke webhook dengan data yang sama seperti QRIS

### Scenario 3: Real Midtrans Integration
1. Set `.env` dengan real Midtrans credentials
2. Sistem akan otomatis menggunakan Midtrans API
3. QRIS dan VA akan dibuat melalui Midtrans Core API
4. Webhook akan menerima notifikasi real dari Midtrans

## Payment Flow

```
Customer Creates Order
    ↓
Admin Weighs & Calculates Price
    ↓
Order Status: menunggu_pembayaran
Payment Status: belum_dibayar
    ↓
Customer Chooses Payment Method
    ├─→ QRIS (MidtransService::createQrisPayment)
    └─→ VA (MidtransService::createVaPayment)
    ↓
Payment Record Created (status: pending)
    ↓
Customer Pays via QRIS/VA
    ↓
Midtrans sends Webhook Notification
    ↓
MidtransWebhookController::handle
    ├─→ Verify Signature
    ├─→ Update Payment Status → paid
    └─→ Update Order Payment Status → lunas
```

## Database Changes

Payment table sudah memiliki kolom:
- `gateway` (midtrans/mock_midtrans)
- `payment_type` (qris/va)
- `external_id` (transaction_id dari Midtrans)
- `raw_callback` (JSON data dari Midtrans)
- `proof_path` (untuk manual transfer)

## Security

1. **Webhook Signature Verification**: Setiap webhook dari Midtrans diverifikasi menggunakan SHA512 hash
2. **CSRF Exception**: Route webhook dikecualikan dari CSRF verification
3. **Mock Mode Fallback**: Jika tidak ada credentials, sistem tetap berjalan dalam mock mode

## Troubleshooting

### Issue: Payment tidak terupdate setelah webhook
**Solution**: 
- Cek log di `storage/logs/laravel.log`
- Pastikan webhook URL accessible dari internet (gunakan ngrok untuk development)
- Verify signature key di Midtrans dashboard

### Issue: QR Code tidak muncul
**Solution**:
- Cek apakah `raw_callback['qr_string']` ada di database
- Pastikan QR Server API (qrserver.com) accessible

### Issue: Midtrans API Error
**Solution**:
- Verify Server Key dan Client Key di `.env`
- Pastikan `MIDTRANS_IS_PRODUCTION=false` untuk sandbox
- Cek Midtrans dashboard untuk error details

## Notes

- Manual payment (cash/transfer) tetap berfungsi seperti biasa
- Customer masih bisa upload bukti transfer untuk metode transfer bank
- Midtrans payment hanya tersedia untuk order dengan status `menunggu_pembayaran`
- Partial payment didukung (customer bisa bayar sebagian via QRIS/VA)
