# 📦 Daftar File yang Perlu Di-Upload ke cPanel

## File yang Diubah (Upload file-file ini):

### 1. Views (Blade Templates)
```
resources/views/auth/register.blade.php
```
**Lokasi di cPanel:** `public_html/resources/views/auth/register.blade.php`

---

### 2. Controllers
```
app/Http/Controllers/Auth/RegisterController.php
app/Http/Controllers/Auth/LoginController.php
```
**Lokasi di cPanel:** 
- `public_html/app/Http/Controllers/Auth/RegisterController.php`
- `public_html/app/Http/Controllers/Auth/LoginController.php`

---

### 3. Bootstrap
```
bootstrap/app.php
```
**Lokasi di cPanel:** `public_html/bootstrap/app.php`

---

### 4. Routes
```
routes/web.php
```
**Lokasi di cPanel:** `public_html/routes/web.php`

---

### 5. Database Migrations
```
database/migrations/2025_12_07_020439_make_address_nullable_in_customers_table.php
```
**Lokasi di cPanel:** `public_html/database/migrations/2025_12_07_020439_make_address_nullable_in_customers_table.php`

---

### 6. Deployment Script (Optional)
```
deploy.sh
```
**Lokasi di cPanel:** `public_html/deploy.sh`

---

## 📝 Cara Upload via File Manager cPanel

### Step-by-Step:

1. **Login ke cPanel** → Buka File Manager

2. **Navigate ke public_html** (atau folder domain Anda)

3. **Upload file satu per satu:**

   **File 1: register.blade.php**
   - Klik folder: `resources` → `views` → `auth`
   - Klik "Upload"
   - Pilih file: `register.blade.php`
   - Klik "Overwrite" jika file sudah ada

   **File 2: RegisterController.php**
   - Klik folder: `app` → `Http` → `Controllers` → `Auth`
   - Klik "Upload"
   - Pilih file: `RegisterController.php`
   - Klik "Overwrite"

   **File 3: LoginController.php**
   - Di folder yang sama (`app/Http/Controllers/Auth`)
   - Upload: `LoginController.php`
   - Klik "Overwrite"

   **File 4: app.php**
   - Klik folder: `bootstrap`
   - Upload: `app.php`
   - Klik "Overwrite"

   **File 5: web.php**
   - Klik folder: `routes`
   - Upload: `web.php`
   - Klik "Overwrite"

   **File 6: Migration file**
   - Klik folder: `database` → `migrations`
   - Upload: `2025_12_07_020439_make_address_nullable_in_customers_table.php`

   **File 7: deploy.sh (Optional)**
   - Di root folder `public_html`
   - Upload: `deploy.sh`

4. **Set permission untuk deploy.sh:**
   - Right-click `deploy.sh` → Change Permissions
   - Set to: `755` (rwxr-xr-x)

---

## ⚡ Cara Cepat: Upload Semua Sekaligus

### Opsi A: Zip & Extract

1. **Di local computer:**
   - Buat folder baru: `update-files`
   - Copy semua 6 file di atas ke folder ini (dengan struktur folder yang sama)
   - Zip folder: `update-files.zip`

2. **Di cPanel:**
   - Upload `update-files.zip` ke `public_html`
   - Right-click → Extract
   - File akan ter-extract ke lokasi yang benar

### Opsi B: FTP Client (FileZilla)

1. Connect ke FTP
2. Drag & drop semua file sekaligus
3. Overwrite semua

---

## 🔧 Setelah Upload File

### Jalankan di Terminal cPanel:

```bash
# Navigate ke folder project
cd public_html

# Jalankan deployment script
bash deploy.sh
```

**ATAU manual:**

```bash
cd public_html
php artisan migrate
php artisan config:clear
php artisan route:clear
php artisan cache:clear
php artisan view:clear
```

---

## ✅ Verification

Setelah upload & run migration, cek:

1. **Buka:** `https://cuciin.my.id/register`
2. **Pastikan:**
   - ✅ Tidak ada field "Alamat Lengkap"
   - ✅ Tidak ada dropdown "Daftar Sebagai"
   - ✅ Form bisa scroll di mobile
3. **Test register** akun baru
4. **Test logout** - tidak ada error

---

## 🆘 Jika Ada Error

### Error: "Migration not found"
```bash
# Cek apakah file migration sudah ter-upload
ls -la database/migrations/ | grep 2025_12_07
```

### Error: "Permission denied"
```bash
# Set permission
chmod -R 755 storage bootstrap/cache
chmod -R 775 storage/logs
```

### Error: "Class not found"
```bash
# Clear & rebuild autoload
composer dump-autoload
php artisan optimize:clear
```

---

## 📊 Total File: 6 Files

- ✅ 1 Blade view
- ✅ 2 Controllers  
- ✅ 1 Bootstrap config
- ✅ 1 Routes file
- ✅ 1 Migration file
- ✅ 1 Deploy script (optional)

**Estimated upload time:** 2-5 menit
**Estimated deployment time:** 1-2 menit

**Total time:** ~5-10 menit ⚡
