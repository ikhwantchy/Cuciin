# Midtrans Invoice (Snap) Integration - Complete Guide

## 📋 Summary of Changes

### 1. Database Migrations

#### Migration 1: `2025_12_04_000000_change_payment_method_to_string.php`
**Purpose**: Fix SQLite CHECK constraint issue by converting `payment_method` from enum to string.

**Changes**:
- Converts `payment_method` column to `VARCHAR(50)` 
- Compatible with both SQLite and MySQL
- Preserves existing data
- Allows new values: `cash`, `transfer`, `virtual_account`, `qris`, `midtrans_invoice`

#### Migration 2: `2025_12_04_000001_add_invoice_columns_to_payments.php`
**Purpose**: Add columns for Midtrans Snap invoice functionality.

**New Columns**:
- `invoice_url` (nullable string) - URL to Midtrans payment page
- `snap_token` (nullable string) - Midtrans Snap token

---

### 2. Model Updates

#### `app/Models/Payment.php`
**Added**:
```php
// Payment Method Constants
const METHOD_CASH = 'cash';
const METHOD_TRANSFER = 'transfer';
const METHOD_VIRTUAL_ACCOUNT = 'virtual_account';
const METHOD_QRIS = 'qris';
const METHOD_MIDTRANS_INVOICE = 'midtrans_invoice';
```

**Updated Fillable**:
- Added `invoice_url`
- Added `snap_token`

---

### 3. Service Layer

#### `app/Services/Payments/MidtransService.php`

**New Method**: `createInvoicePayment(Order $order)`

**Behavior**:
- **Real Mode** (Midtrans credentials configured):
  - Calls `\Midtrans\Snap::getSnapToken($params)`
  - Prepares item details from order items
  - Includes customer details
  - Enables multiple payment methods (CC, VA, QRIS, e-wallet)
  - Returns Payment record with `snap_token` and `invoice_url`

- **Mock Mode** (No credentials):
  - Generates fake `snap_token` and `invoice_url`
  - Creates Payment with `gateway = 'mock_midtrans'`
  - Returns to order detail page with mock indicator

**New Method**: `createMockInvoicePayment(Order $order, string $orderId)`
- Fallback for when Midtrans API fails or not configured
- Generates mock data for testing

---

### 4. Controller Updates

#### `app/Http/Controllers/Customer/PaymentController.php`

**New Method**: `generateInvoice(Order $order)`

**Validations**:
- ✅ Order belongs to authenticated customer
- ✅ Order has been weighed (`payment_status !== 'belum_dihitung'`)
- ✅ Order not already paid (`payment_status !== 'lunas'`)

**Flow**:
1. Call `MidtransService::createInvoicePayment()`
2. Redirect to order detail page
3. Display success message

---

### 5. Routes

#### `routes/web.php`
**Added**:
```php
Route::post('/orders/{order}/pay/invoice', 
    [Customer\PaymentController::class, 'generateInvoice'])
    ->name('customer.orders.pay.invoice');
```

---

### 6. View Updates

#### `resources/views/customer/orders/show.blade.php`

**Added Payment Button**:
- New "Invoice" button alongside QRIS and VA buttons
- Gradient background: `#4facfe` to `#00f2fe`
- Icon: `fa-file-invoice`

**Added Invoice Display Section**:
```php
@if($invoicePayment && $invoicePayment->status === 'pending')
    <div>
        <h4>Invoice Pembayaran Tersedia</h4>
        <a href="{{ $invoicePayment->invoice_url }}" target="_blank">
            Lihat Invoice Midtrans
        </a>
    </div>
@endif
```

**Logic**:
- Shows invoice link only if:
  - Payment method is `midtrans_invoice`
  - `invoice_url` is not null
  - Payment status is `pending`
- Opens in new tab
- Hides after payment is completed

---

### 7. Webhook Compatibility

#### `app/Http/Controllers/Webhook/MidtransWebhookController.php`
**Already Compatible**:
- Handles all payment types: `qris`, `va`, `snap`
- Updates `payments.status` based on `transaction_status`
- Updates `orders.payment_status` automatically
- No changes needed!

---

## 🧪 Testing Guide

### Test Scenario 1: Mock Mode (No Midtrans Credentials)

1. **Setup**: Leave `.env` Midtrans keys empty
   ```env
   MIDTRANS_SERVER_KEY=
   MIDTRANS_CLIENT_KEY=
   ```

2. **Create Order**:
   - Login as customer
   - Create new order
   - Wait for admin to weigh and calculate price

3. **Generate Invoice**:
   - Go to order detail page
   - Click "Invoice" button
   - Should see success message
   - Invoice link should appear

4. **Open Invoice**:
   - Click "Lihat Invoice Midtrans"
   - Should redirect to order detail page with `?mock_payment=true`
   - Check database: `payments` table should have new record with:
     - `payment_method = 'midtrans_invoice'`
     - `gateway = 'mock_midtrans'`
     - `payment_type = 'snap'`
     - `status = 'pending'`
     - `snap_token` = random string
     - `invoice_url` = route to order detail

5. **Simulate Payment** (Manual):
   - POST to webhook endpoint:
   ```bash
   curl -X POST http://127.0.0.1:8000/payment/webhook/midtrans \
     -H "Content-Type: application/json" \
     -d '{
       "transaction_status": "settlement",
       "order_id": "ORDER-{id}-{timestamp}",
       "transaction_id": "MOCK-INVOICE-xxxxx",
       "gross_amount": "45500",
       "signature_key": "any"
     }'
   ```

6. **Verify**:
   - Refresh order detail page
   - Payment status should be `lunas`
   - Invoice link should disappear

---

### Test Scenario 2: Real Midtrans Sandbox

1. **Setup**: Configure `.env` with Midtrans Sandbox credentials
   ```env
   MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxx
   MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxx
   MIDTRANS_IS_PRODUCTION=false
   ```

2. **Create Order** (same as mock mode)

3. **Generate Invoice**:
   - Click "Invoice" button
   - System calls Midtrans Snap API
   - Receives real `snap_token` and `redirect_url`

4. **Open Invoice**:
   - Click "Lihat Invoice Midtrans"
   - Opens Midtrans Snap payment page in new tab
   - Shows multiple payment options:
     - Credit Card
     - BCA/BNI/BRI/Mandiri VA
     - QRIS
     - GoPay, ShopeePay, etc.

5. **Complete Payment**:
   - Choose payment method (e.g., BCA VA)
   - Copy VA number
   - Use Midtrans Simulator to pay:
     - Go to: https://simulator.sandbox.midtrans.com/bca/va/index
     - Enter VA number
     - Click "Pay"

6. **Webhook Notification**:
   - Midtrans sends webhook to your server
   - `MidtransWebhookController` processes it
   - Updates payment status to `paid`
   - Updates order payment status to `lunas`

7. **Verify**:
   - Refresh order detail page
   - Status should be `lunas`
   - Invoice link disappears

---

### Test Scenario 3: Multiple Payment Methods

1. **Create Order** (Rp 100,000)

2. **Partial Payment via VA** (Rp 50,000):
   - Generate VA payment
   - Pay Rp 50,000
   - Order status: `bayar_sebagian`

3. **Complete via Invoice** (Rp 50,000):
   - Generate Invoice
   - Pay remaining Rp 50,000
   - Order status: `lunas`

---

## 📊 Database Schema

### `payments` Table (After Migrations)

| Column | Type | Description |
|--------|------|-------------|
| `id` | bigint | Primary key |
| `order_id` | bigint | Foreign key to orders |
| `amount` | decimal | Payment amount |
| `payment_method` | varchar(50) | cash/transfer/virtual_account/qris/midtrans_invoice |
| `gateway` | varchar | midtrans/mock_midtrans/null |
| `payment_type` | varchar | qris/va/snap/null |
| `external_id` | varchar | Midtrans transaction ID |
| `snap_token` | varchar | Midtrans Snap token (NEW) |
| `invoice_url` | varchar | Midtrans payment page URL (NEW) |
| `proof_path` | varchar | Manual payment proof |
| `raw_callback` | json | Webhook data |
| `status` | varchar | pending/paid/expired |
| `payment_date` | timestamp | Payment date |

---

## 🔧 Configuration

### `config/midtrans.php`
```php
return [
    'server_key' => env('MIDTRANS_SERVER_KEY'),
    'client_key' => env('MIDTRANS_CLIENT_KEY'),
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
];
```

### `.env` Example
```env
# Sandbox (Testing)
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxxxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxxxxxx
MIDTRANS_IS_PRODUCTION=false

# Production
# MIDTRANS_SERVER_KEY=Mid-server-xxxxxxxxxxxxx
# MIDTRANS_CLIENT_KEY=Mid-client-xxxxxxxxxxxxx
# MIDTRANS_IS_PRODUCTION=true
```

---

## 🎯 Key Features

✅ **Multi-Payment Support**: QRIS, VA, Invoice (Snap) in one system
✅ **Mock Mode Fallback**: Works without Midtrans credentials
✅ **Auto Webhook**: Payment status updates automatically
✅ **Partial Payment**: Supports multiple payments for one order
✅ **User-Friendly UI**: Clear buttons and invoice links
✅ **Backward Compatible**: Existing QRIS and VA still work
✅ **SQLite & MySQL**: Database agnostic migrations

---

## 🚨 Important Notes

1. **Webhook URL**: For production, configure webhook URL in Midtrans Dashboard:
   ```
   https://yourdomain.com/payment/webhook/midtrans
   ```

2. **CSRF Exception**: Already configured in `bootstrap/app.php`

3. **SSL Certificate**: For development, SSL verification is disabled. Enable in production!

4. **Testing**: Always test in Sandbox before production

5. **Payment Methods**: Snap enables ALL Midtrans payment methods in one page

---

## 📝 Files Changed Summary

### Created:
- `database/migrations/2025_12_04_000000_change_payment_method_to_string.php`
- `database/migrations/2025_12_04_000001_add_invoice_columns_to_payments.php`

### Modified:
- `app/Models/Payment.php`
- `app/Services/Payments/MidtransService.php`
- `app/Http/Controllers/Customer/PaymentController.php`
- `routes/web.php`
- `resources/views/customer/orders/show.blade.php`

### No Changes Needed:
- `app/Http/Controllers/Webhook/MidtransWebhookController.php` (already compatible)
- `config/midtrans.php` (already exists)

---

## 🎉 Done!

Your Laundry System now supports:
1. ✅ QRIS Dynamic
2. ✅ Virtual Account (5 banks)
3. ✅ **Midtrans Invoice (Snap)** - NEW!

All with automatic webhook updates and mock mode fallback! 🚀
