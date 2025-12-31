# 🚀 Panduan Deploy Update ke cPanel (cuciin.my.id)

## 📋 Ringkasan Update yang Akan Di-Deploy

### Perubahan yang Dilakukan:
1. ✅ **Fix UI Mobile** - Form register tidak kepotong lagi
2. ✅ **Fix Logout Error** - Tidak ada error "expired" lagi
3. ✅ **Registrasi Customer-Only** - Hapus opsi employee dari form register
4. ✅ **Hapus Field Alamat** - Alamat diisi nanti saat order
5. ✅ **Database Migration** - Kolom address jadi nullable

---

## 🎯 Cara Deploy (Simple & Cepat)

### **Metode 1: Upload via File Manager cPanel (RECOMMENDED)**

#### **Step 1: Siapkan File yang Diubah**

File yang perlu di-upload:

```
📁 resources/views/auth/
   └── register.blade.php

📁 app/Http/Controllers/Auth/
   └── RegisterController.php
   └── LoginController.php

📁 bootstrap/
   └── app.php

📁 routes/
   └── web.php

📁 database/migrations/
   └── 2025_12_07_020439_make_address_nullable_in_customers_table.php
```

#### **Step 2: Login ke cPanel**

1. Buka: `https://cuciin.my.id/cpanel` atau panel hosting Anda
2. Login dengan username & password hosting

#### **Step 3: Upload File via File Manager**

1. **Buka File Manager** di cPanel
2. Navigate ke folder: `public_html/` (atau folder domain Anda)
3. Upload file-file yang diubah ke lokasi yang sama:

   **Upload file satu per satu:**
   
   - `register.blade.php` → ke `resources/views/auth/`
   - `RegisterController.php` → ke `app/Http/Controllers/Auth/`
   - `LoginController.php` → ke `app/Http/Controllers/Auth/`
   - `app.php` → ke `bootstrap/`
   - `web.php` → ke `routes/`
   - `2025_12_07_020439_make_address_nullable_in_customers_table.php` → ke `database/migrations/`

4. **Overwrite** file yang sudah ada (klik "Overwrite" jika ditanya)

#### **Step 4: Jalankan Migration via Terminal cPanel**

1. **Buka Terminal** di cPanel (cari icon "Terminal")
2. Navigate ke folder project:
   ```bash
   cd public_html
   ```
   atau
   ```bash
   cd domains/cuciin.my.id/public_html
   ```

3. **Jalankan migration:**
   ```bash
   php artisan migrate
   ```

4. **Clear cache:**
   ```bash
   php artisan config:clear
   php artisan route:clear
   php artisan cache:clear
   php artisan view:clear
   ```

#### **Step 5: Test!**

1. Buka: `https://cuciin.my.id/register`
2. Cek apakah:
   - ✅ Tidak ada field "Alamat"
   - ✅ Tidak ada dropdown "Daftar Sebagai"
   - ✅ Form bisa di-scroll di mobile
3. Coba register akun baru
4. Coba logout - seharusnya tidak ada error

---

### **Metode 2: Upload via FTP (Alternative)**

#### **Tools yang Dibutuhkan:**
- FileZilla atau WinSCP

#### **Steps:**

1. **Connect ke FTP:**
   - Host: `ftp.cuciin.my.id` atau IP hosting
   - Username: username cPanel Anda
   - Password: password cPanel Anda
   - Port: 21

2. **Upload file yang sama** seperti Metode 1

3. **Jalankan migration** via Terminal cPanel (Step 4 dari Metode 1)

---

### **Metode 3: Git Push (Jika Pakai Git di cPanel)**

Jika Anda sudah setup Git di cPanel:

```bash
# Di local
git add .
git commit -m "Fix: Mobile UI, logout error, customer-only registration, remove address field"
git push origin main

# Di cPanel Terminal
cd public_html
git pull origin main
php artisan migrate
php artisan config:clear
php artisan route:clear
php artisan cache:clear
php artisan view:clear
```

---

## 🔍 Troubleshooting

### **Jika Migration Gagal:**

```bash
# Cek status migration
php artisan migrate:status

# Rollback jika perlu
php artisan migrate:rollback --step=1

# Migrate lagi
php artisan migrate
```

### **Jika Masih Error 500:**

```bash
# Set permission yang benar
chmod -R 755 storage bootstrap/cache
chmod -R 775 storage/logs

# Clear semua cache
php artisan optimize:clear
```

### **Jika File Tidak Ter-upload:**

- Pastikan path folder benar
- Cek permission folder (harus writable)
- Gunakan File Manager cPanel, lebih reliable

---

## ✅ Checklist Setelah Deploy

- [ ] Migration berhasil dijalankan
- [ ] Cache sudah di-clear
- [ ] Halaman register bisa dibuka
- [ ] Form register tidak ada field alamat
- [ ] Form register tidak ada dropdown "Daftar Sebagai"
- [ ] Bisa register akun baru
- [ ] Bisa login
- [ ] Bisa logout tanpa error
- [ ] UI mobile tidak kepotong

---

## 📞 Jika Ada Masalah

1. **Cek error log:**
   ```bash
   tail -f storage/logs/laravel.log
   ```

2. **Cek PHP error log** di cPanel → Error Log

3. **Pastikan PHP version** minimal 8.1

4. **Pastikan database** sudah ter-update dengan migration

---

## 🎉 Selesai!

Setelah semua step di atas, website Anda di `cuciin.my.id` sudah ter-update dengan semua perbaikan!

**Update yang sudah live:**
- ✅ Mobile UI fixed
- ✅ Logout error fixed  
- ✅ Registration customer-only
- ✅ No address field in registration
- ✅ Address nullable in database
