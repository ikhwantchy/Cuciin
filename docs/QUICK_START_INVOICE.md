# 🚀 Quick Start - Midtrans Invoice Integration

## Step 1: Run Migrations
```bash
# Jika menggunakan Laragon, buka terminal di folder project
php artisan migrate
```

## Step 2: Configure .env (Optional)
```env
# Untuk Mock Mode (Testing tanpa Midtrans real)
MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=

# Untuk Sandbox Mode (Testing dengan Midtrans Sandbox)
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxx
MIDTRANS_IS_PRODUCTION=false
```

## Step 3: Test Flow

### A. Customer Side
1. Login sebagai customer
2. Buat order baru
3. Tunggu admin timbang & hitung harga
4. Buka detail order
5. Klik tombol **"Invoice"** (warna biru)
6. Klik **"Lihat Invoice Midtrans"**
7. Bayar di halaman Midtrans (atau mock page)

### B. Admin Side
- Tidak ada perubahan
- Webhook otomatis update status

## Payment Methods Available

| Button | Method | Description |
|--------|--------|-------------|
| 🔵 **QRIS** | QR Code | Scan & pay via any e-wallet |
| 🔴 **Virtual Account** | Bank Transfer | Choose bank, get VA number |
| 🟦 **Invoice** | Snap (All-in-one) | Credit Card, VA, QRIS, E-wallet |

## Webhook Simulator (Mock Mode)

```bash
# Simulate successful payment
curl -X POST http://127.0.0.1:8000/payment/webhook/midtrans \
  -H "Content-Type: application/json" \
  -d '{
    "transaction_status": "settlement",
    "order_id": "ORDER-1-1733294400",
    "transaction_id": "MOCK-INVOICE-abc123",
    "gross_amount": "45500",
    "signature_key": "test"
  }'
```

## Troubleshooting

### Error: "SQLSTATE[23000]: Integrity constraint violation"
**Solution**: Run migration to fix payment_method column
```bash
php artisan migrate
```

### Error: "cURL Error: error setting certificate"
**Solution**: Already fixed with SSL bypass in development mode

### Invoice button not showing
**Check**:
- Order status = `menunggu_pembayaran`
- Payment status = `belum_dibayar` or `bayar_sebagian`
- Order has been weighed (final_amount > 0)

### Invoice link not appearing after clicking button
**Check**:
- Refresh page
- Check `payments` table for new record
- Check Laravel logs: `storage/logs/laravel.log`

## Database Check

```sql
-- Check payment methods
SELECT payment_method, COUNT(*) 
FROM payments 
GROUP BY payment_method;

-- Check invoice payments
SELECT * FROM payments 
WHERE payment_method = 'midtrans_invoice' 
ORDER BY created_at DESC 
LIMIT 5;

-- Check order payment status
SELECT order_number, payment_status, final_amount 
FROM orders 
WHERE payment_status != 'lunas' 
ORDER BY created_at DESC;
```

## Files to Review

1. **Service**: `app/Services/Payments/MidtransService.php`
   - Method: `createInvoicePayment()`
   
2. **Controller**: `app/Http/Controllers/Customer/PaymentController.php`
   - Method: `generateInvoice()`
   
3. **View**: `resources/views/customer/orders/show.blade.php`
   - Look for: "Invoice" button and invoice display section

4. **Routes**: `routes/web.php`
   - Route: `customer.orders.pay.invoice`

5. **Webhook**: `app/Http/Controllers/Webhook/MidtransWebhookController.php`
   - Already handles all payment types

## Success Indicators

✅ Migration runs without errors
✅ Invoice button appears on order detail page
✅ Clicking Invoice creates payment record
✅ Invoice link appears after generation
✅ Clicking invoice link opens new tab
✅ Webhook updates payment status
✅ Order status changes to "lunas" after payment

## Need Help?

Check full documentation: `MIDTRANS_INVOICE_GUIDE.md`
