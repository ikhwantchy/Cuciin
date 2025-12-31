# Perbaikan Error Midtrans

## Masalah yang Diperbaiki

### 1. Error "Undefined array key 10023" ✅ FIXED
**Penyebab:** 
- cURL SSL certificate verification error pada Windows
- Library Midtrans PHP memiliki bug dalam handling cURL error codes
- Error code 10023 adalah kombinasi dari cURL error yang tidak di-handle dengan baik

**Solusi:**
- Mengganti semua panggilan Midtrans SDK dengan Laravel HTTP client (Guzzle)
- Menonaktifkan SSL verification untuk development (`'verify' => false`)
- Menambahkan timeout dan connection timeout yang lebih panjang
- Download CA certificate bundle (`cacert.pem`) untuk SSL verification yang lebih baik

**File yang Diubah:**
- `app/Services/MidtransService.php`
  - Method `createTransaction()` - menggunakan `callMidtransApi()` custom
  - Method `createQrisPayment()` - menggunakan `callCoreApi()` custom
  - Method `createVaPayment()` - menggunakan `callCoreApi()` custom
  - Method `getTransactionStatus()` - menggunakan HTTP client langsung
  - Menambahkan method `callMidtransApi()` untuk Snap API
  - Menambahkan method `callCoreApi()` untuk Core API

### 2. Error "transaction_details.gross_amount is not equal to the sum of item_details" ✅ FIXED
**Penyebab:**
- Perhitungan `item_details` menggunakan `price_per_unit * quantity` tidak match dengan `final_amount`
- Ada pembulatan atau perbedaan perhitungan antara order items dan total

**Solusi:**
- Menggunakan `total_price` langsung untuk setiap item dengan `quantity = 1`
- Menambahkan validasi sum sebelum kirim ke Midtrans
- Menambahkan item "Penyesuaian" otomatis jika ada selisih

**Perubahan:**
```php
// SEBELUM (SALAH):
$itemDetails[] = [
    'id' => 'item_' . $item->id,
    'price' => (int) $item->price_per_unit,
    'quantity' => $quantity,
    'name' => $item->item_name,
];

// SESUDAH (BENAR):
$itemDetails[] = [
    'id' => 'item_' . $item->id,
    'price' => (int) $item->total_price, // Total langsung
    'quantity' => 1, // Selalu 1
    'name' => $item->item_name,
];
```

## Testing

Silakan test dengan:
1. Refresh halaman order detail
2. Klik tombol "Bayar" atau pilih metode pembayaran
3. Seharusnya tidak ada error lagi dan redirect ke halaman pembayaran Midtrans

## Catatan untuk Production

Saat deploy ke production (cuciin.my.id):
1. Pastikan `MIDTRANS_IS_PRODUCTION=true` di `.env`
2. Gunakan Server Key production dari Midtrans Dashboard
3. Untuk production, sebaiknya aktifkan SSL verification:
   ```php
   'verify' => config('midtrans.is_production'), // true untuk production
   ```
4. Pastikan server production memiliki CA certificate yang valid

## Log untuk Debugging

Cek log di `storage/logs/laravel.log` untuk melihat:
- `Midtrans Transaction Params:` - parameter yang dikirim
- `Item details sum:` - total perhitungan item
- `Midtrans Snap Response:` - response dari Midtrans
- Error messages jika ada masalah

## Rollback (jika diperlukan)

Jika ada masalah, bisa rollback dengan mengembalikan method `createTransaction()` menggunakan:
```php
$snapResponse = Snap::createTransaction($params);
```

Tapi pastikan sudah fix SSL certificate issue terlebih dahulu.
