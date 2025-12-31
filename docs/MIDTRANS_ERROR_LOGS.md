# Contoh Log Error Midtrans

## 1. Error 401 - Unauthorized (Server Key Salah)

```
[2025-12-04 12:48:00] local.ERROR: MidtransService: Midtrans API Exception for QRIS 
{
    "order_id": 5,
    "error_message": "Access denied, please check client or server key",
    "http_status": 401,
    "response_body": {
        "status_code": "401",
        "status_message": "Access denied, please check client or server key",
        "id": "xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx"
    },
    "trace": "#0 /path/to/MidtransService.php(78): Midtrans\\CoreApi::charge(Array)\n#1 ..."
}
```

**Penyebab**: Server key tidak valid atau salah
**Solusi**: Periksa `MIDTRANS_SERVER_KEY` di `.env`

---

## 2. Error 403 - Forbidden (IP Tidak Diizinkan)

```
[2025-12-04 12:48:00] local.ERROR: MidtransService: Midtrans API Exception for VA 
{
    "order_id": 7,
    "bank_code": "bca",
    "error_message": "IP address not allowed",
    "http_status": 403,
    "response_body": {
        "status_code": "403",
        "status_message": "IP address not allowed. Please whitelist your IP in Midtrans Dashboard",
        "id": "xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx"
    },
    "trace": "#0 /path/to/MidtransService.php(212): Midtrans\\CoreApi::charge(Array)\n#1 ..."
}
```

**Penyebab**: IP server tidak di-whitelist di Midtrans Dashboard
**Solusi**: Tambahkan IP server di Settings > Access Keys > IP Whitelist

---

## 3. Error 400 - Bad Request (Parameter Salah)

```
[2025-12-04 12:48:00] local.ERROR: MidtransService: Midtrans API Exception for Invoice 
{
    "order_id": 3,
    "error_message": "transaction_details.gross_amount is not equal to the sum of item_details",
    "http_status": 400,
    "response_body": {
        "status_code": "400",
        "status_message": "transaction_details.gross_amount is not equal to the sum of item_details",
        "validation_messages": [
            "transaction_details.gross_amount must equal sum of item_details"
        ]
    },
    "trace": "#0 /path/to/MidtransService.php(335): Midtrans\\Snap::getSnapToken(Array)\n#1 ..."
}
```

**Penyebab**: Total amount tidak sama dengan sum of items
**Solusi**: Periksa perhitungan `final_amount` dan `item_details`

---

## 4. Error Network/Timeout

```
[2025-12-04 12:48:00] local.ERROR: MidtransService: General Exception for QRIS 
{
    "order_id": 2,
    "error_message": "cURL error 28: Operation timed out after 30000 milliseconds",
    "error_class": "Exception",
    "trace": "#0 /path/to/MidtransService.php(78): Midtrans\\CoreApi::charge(Array)\n#1 ..."
}
```

**Penyebab**: Koneksi ke Midtrans timeout
**Solusi**: Periksa koneksi internet server

---

## 5. Success Log (QRIS)

```
[2025-12-04 12:48:00] local.INFO: MidtransService: Calling Midtrans Core API for QRIS 
{
    "order_id": 1,
    "params": {
        "payment_type": "qris",
        "transaction_details": {
            "order_id": "ORDER-1-1733294880",
            "gross_amount": 45500
        },
        "customer_details": {
            "first_name": "John Doe",
            "email": "john@example.com",
            "phone": "08123456789"
        }
    }
}

[2025-12-04 12:48:01] local.INFO: MidtransService: QRIS payment created successfully 
{
    "order_id": 1,
    "transaction_id": "xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx",
    "transaction_status": "pending"
}
```

---

## 6. Success Log (VA)

```
[2025-12-04 12:48:00] local.INFO: MidtransService: Calling Midtrans Core API for VA 
{
    "order_id": 2,
    "bank_code": "bca",
    "params": {
        "payment_type": "bank_transfer",
        "transaction_details": {
            "order_id": "ORDER-2-1733294880",
            "gross_amount": 50000
        },
        "bank_transfer": {
            "bank": "bca"
        }
    }
}

[2025-12-04 12:48:01] local.INFO: MidtransService: VA payment created successfully 
{
    "order_id": 2,
    "bank_code": "bca",
    "transaction_id": "xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx",
    "transaction_status": "pending"
}
```

---

## 7. Mock Mode Log

```
[2025-12-04 12:48:00] local.INFO: MidtransService: Using MOCK mode for QRIS payment 
{
    "order_id": 5,
    "reason": "No Midtrans credentials configured"
}
```

---

## Cara Melihat Log

### Via Artisan:
```bash
php artisan log:tail
```

### Via File:
```bash
# Windows
notepad storage/logs/laravel.log

# Linux/Mac
tail -f storage/logs/laravel.log
```

### Filter Error Saja:
```bash
# Linux/Mac
grep "ERROR" storage/logs/laravel.log | tail -20

# Windows PowerShell
Select-String -Path "storage\logs\laravel.log" -Pattern "ERROR" | Select-Object -Last 20
```

---

## Testing Error Scenarios

### 1. Test dengan Server Key Salah:
```env
MIDTRANS_SERVER_KEY=SB-Mid-server-WRONG_KEY
```
Expected: Error 401

### 2. Test dengan Gross Amount Salah:
Ubah sementara di MidtransService:
```php
'gross_amount' => 999, // Wrong amount
```
Expected: Error 400

### 3. Test Timeout:
Set timeout sangat rendah di config:
```php
\Midtrans\Config::$curlOptions = [
    CURLOPT_TIMEOUT => 1, // 1 second
];
```
Expected: Timeout error
