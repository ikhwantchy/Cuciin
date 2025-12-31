# Panduan Menjalankan Update Order Flow

## Masalah yang Terjadi
Data lama masih menggunakan status bahasa Inggris (Pending, Paid, dll) sedangkan sistem sudah diupdate ke bahasa Indonesia (menunggu_penjemputan, lunas, dll).

## Solusi: Jalankan Migrasi

### Langkah 1: Buka Terminal/Command Prompt
Buka terminal di folder project:
```
cd "C:\Users\ikhwa\Documents\Ikhwan\Metodologi Riset\laundry-system"
```

### Langkah 2: Jalankan Migrasi
Jalankan perintah berikut SATU PER SATU:

```bash
# 1. Tambah kolom baru (payment_proof_path, additional_charge)
php artisan migrate --path=database/migrations/2025_11_28_000000_update_orders_table_for_new_flow.php

# 2. Update status order yang sudah ada
php artisan migrate --path=database/migrations/2025_11_28_000001_update_existing_order_statuses.php

# 3. Update status payment yang sudah ada
php artisan migrate --path=database/migrations/2025_11_28_000002_update_existing_payment_statuses.php
```

### Langkah 3: Verifikasi
Setelah migrasi selesai, refresh halaman admin. Status seharusnya sudah berubah menjadi:
- ❌ ~~Pending~~ → ✅ Menunggu Penjemputan
- ❌ ~~Paid~~ → ✅ Lunas
- ❌ ~~Processing~~ → ✅ Dalam Proses
- dll.

## Jika PHP Tidak Ditemukan

Jika muncul error "php is not recognized", ada 2 cara:

### Cara 1: Gunakan Full Path PHP
Cari dimana PHP terinstall (biasanya di XAMPP/Laragon), lalu gunakan full path:
```bash
# Contoh untuk XAMPP
C:\xampp\php\php.exe artisan migrate --path=database/migrations/2025_11_28_000000_update_orders_table_for_new_flow.php

# Contoh untuk Laragon
C:\laragon\bin\php\php-8.x\php.exe artisan migrate --path=database/migrations/2025_11_28_000000_update_orders_table_for_new_flow.php
```

### Cara 2: Tambahkan PHP ke PATH
1. Cari folder PHP (contoh: `C:\xampp\php`)
2. Tambahkan ke System Environment Variables
3. Restart terminal
4. Jalankan perintah migrasi seperti biasa

## Mapping Status Lama ke Baru

### Order Status:
- `pending` → `menunggu_penjemputan`
- `processing` → `dalam_proses`
- `completed` → `selesai`
- `delivered` → `selesai`
- `cancelled` → `batal`

### Payment Status:
- `unpaid` → `belum_dibayar`
- `paid` → `lunas`
- `partial` → `menunggu_verifikasi`
- `pending` → `belum_dibayar`

## Troubleshooting

### Error: "Migration already ran"
Jika migrasi sudah pernah dijalankan, gunakan:
```bash
php artisan migrate:rollback --step=1
php artisan migrate
```

### Error: "SQLSTATE[HY000]"
Pastikan database sudah running (MySQL/MariaDB di XAMPP/Laragon)

### Data masih tidak berubah
Coba clear cache:
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## Setelah Migrasi Berhasil

Sistem seharusnya sudah berfungsi normal dengan:
1. ✅ Status dalam bahasa Indonesia
2. ✅ Customer bisa buat order tanpa input berat
3. ✅ Admin bisa input berat dan hitung harga
4. ✅ Customer bisa upload bukti transfer
5. ✅ Admin bisa verifikasi pembayaran

---
**Catatan**: Backup database sebelum menjalankan migrasi untuk berjaga-jaga!
