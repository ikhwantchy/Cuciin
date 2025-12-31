# 🚀 IMPLEMENTATION PLAN - Full Webhook + COD

## Files to Modify/Create

### 1. DELETE (Cleanup)
- ❌ `app/Services/Payments/PaymentGatewayService.php`
- ❌ `app/Http/Controllers/Webhook/PaymentWebhookController.php`
- ❌ `Customer\OrderController::uploadProof()` method
- ❌ Route `orders.upload-proof`

### 2. CREATE (New Features)
- ✅ `Customer\PaymentController::selectCod()` - Create COD payment
- ✅ `Employee\PaymentController::markAsPaid()` - Employee mark COD as paid
- ✅ Route `orders.pay.cod` - Customer select COD
- ✅ Route `employee.payments.mark-paid` - Employee confirm payment

### 3. UPDATE (Modifications)
- ✅ `resources/views/customer/orders/show.blade.php` - Add COD button
- ✅ `resources/views/employee/orders/show.blade.php` - Add "Mark as Paid" button
- ✅ `Payment` model - Add METHOD_COD constant

---

## Payment Methods Summary

| Method | Type | Verification | Status Update |
|--------|------|--------------|---------------|
| QRIS | Midtrans | Auto (Webhook) | Auto |
| Virtual Account | Midtrans | Auto (Webhook) | Auto |
| Invoice/Snap | Midtrans | Auto (Webhook) | Auto |
| **COD/Cash** | Manual | Employee | Manual |

---

## User Journey

### Customer Side:
1. Create order
2. Admin timbang & hitung harga
3. Customer pilih payment:
   - **Online**: QRIS/VA/Invoice → Bayar → Auto lunas
   - **COD**: Pilih COD → Tunggu pengantaran → Bayar cash

### Employee Side:
1. Lihat order dengan payment COD
2. Antar barang ke customer
3. Terima cash dari customer
4. Klik "Mark as Paid" di app
5. Order status → lunas

---

## Benefits

✅ **No Double Work**: Midtrans auto-update via webhook
✅ **Flexible**: Customer bisa pilih online atau COD
✅ **Simple**: Hanya 2 flow (Auto vs Manual)
✅ **Clean**: No upload proof, no admin verification
✅ **Employee-friendly**: Employee bisa confirm payment di lapangan

---

## Next Steps

1. Approve plan
2. Execute cleanup (delete old files)
3. Implement COD feature
4. Test all flows
5. Deploy

