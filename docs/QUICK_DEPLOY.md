# ⚡ QUICK DEPLOY - Panduan Super Cepat

## 🎯 Yang Harus Dilakukan (3 Langkah Saja!)

### **LANGKAH 1: Upload 6 File** 📤

Login ke cPanel → File Manager → Upload file-file ini:

| # | File | Upload ke Folder |
|---|------|------------------|
| 1 | `register.blade.php` | `resources/views/auth/` |
| 2 | `RegisterController.php` | `app/Http/Controllers/Auth/` |
| 3 | `LoginController.php` | `app/Http/Controllers/Auth/` |
| 4 | `app.php` | `bootstrap/` |
| 5 | `web.php` | `routes/` |
| 6 | `2025_12_07_020439_make_address_nullable_in_customers_table.php` | `database/migrations/` |

**Klik "Overwrite" untuk semua file!**

---

### **LANGKAH 2: Jalankan Migration** 🔄

Login ke cPanel → Terminal → Jalankan:

```bash
cd public_html
php artisan migrate
```

---

### **LANGKAH 3: Clear Cache** 🧹

Masih di Terminal, jalankan:

```bash
php artisan config:clear
php artisan route:clear  
php artisan cache:clear
php artisan view:clear
```

---

## ✅ SELESAI!

**Test sekarang:**
1. Buka: `https://cuciin.my.id/register`
2. Cek: Tidak ada field "Alamat" dan "Daftar Sebagai"
3. Coba register akun baru
4. Coba logout

---

## 🆘 Jika Error

**Error saat migrate?**
```bash
chmod -R 755 storage bootstrap/cache
php artisan migrate
```

**Masih error?**
```bash
php artisan optimize:clear
```

---

## 📞 Need Help?

Cek file lengkap:
- `DEPLOYMENT_GUIDE.md` - Panduan detail
- `FILES_TO_UPLOAD.md` - Daftar file lengkap

---

**Total waktu: ~5 menit** ⚡
