# Quick Fix - Undefined Array Key Error

## Kemungkinan Penyebab

Error "Undefined array key '0023'" biasanya terjadi karena:

1. **Response dari Midtrans tidak sesuai format yang diharapkan**
2. **Ada kode yang mencoba akses array dengan numeric key**
3. **JSON parsing issue**

## Solusi Cepat

### 1. Cek apakah Midtrans credentials sudah benar

Buka `.env` dan pastikan:
```env
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxxxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxxxxxx
MIDTRANS_IS_PRODUCTION=false
```

### 2. Gunakan Mock Mode untuk testing

Kosongkan credentials untuk gunakan mock mode:
```env
MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
```

Refresh halaman dan coba lagi. Mock mode tidak akan call Midtrans API.

### 3. Check Laravel Logs

Buka `storage/logs/laravel.log` dan cari error detail:
```bash
# Cari error terbaru
tail -50 storage/logs/laravel.log
```

Cari baris yang mengandung:
- "MidtransService: Midtrans API Exception"
- "Payment Gateway Error"
- Stack trace yang menunjukkan line number

### 4. Temporary Workaround

Jika ingin langsung test tanpa Midtrans real:

1. Buka `.env`
2. Kosongkan Midtrans keys:
   ```env
   MIDTRANS_SERVER_KEY=
   MIDTRANS_CLIENT_KEY=
   ```
3. Refresh browser
4. Klik tombol payment lagi
5. Sistem akan gunakan mock mode

## Debug Steps

1. **Cek log error**:
   ```bash
   tail -100 storage/logs/laravel.log | grep "ERROR"
   ```

2. **Cek apakus ada response dari Midtrans**:
   ```bash
   tail -100 storage/logs/laravel.log | grep "MidtransService"
   ```

3. **Cek payment records di database**:
   ```sql
   SELECT * FROM payments ORDER BY created_at DESC LIMIT 5;
   ```

## Expected Behavior

### Jika Mock Mode:
- Log: "Using MOCK mode for VA payment"
- Payment created dengan `gateway = 'mock_midtrans'`
- VA number: `8888xxxxxxxxxx`

### Jika Real Mode:
- Log: "Calling Midtrans Core API for VA"
- Log: "VA payment created successfully"
- Payment created dengan `gateway = 'midtrans'`
- VA number dari Midtrans response

## Jika Masih Error

Kirimkan:
1. Isi file `.env` (bagian Midtrans saja, hide sensitive data)
2. Last 50 lines dari `storage/logs/laravel.log`
3. Screenshot error lengkap

Saya akan bantu debug lebih lanjut.
