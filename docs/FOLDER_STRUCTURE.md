# 📁 Struktur Folder - Siap Deploy

## ✅ Yang Sudah Dilakukan

### 1. **Dokumentasi Dirapihkan**
- ✅ Semua file `.md` (87 files) dipindah ke folder `docs/`
- ✅ `README.md` tetap di root sebagai dokumentasi utama

### 2. **File Temporary Dihapus**
File-file berikut sudah dihapus karena tidak diperlukan di production:
- ❌ `check-last-payments.php`
- ❌ `check-midtrans-config.php`
- ❌ `debug-midtrans.php`
- ❌ `debug_price.php`
- ❌ `quick-pay.php`
- ❌ `reset_admin_password.php`
- ❌ `simulate-payment.php`
- ❌ `update-payment-type.php`
- ❌ `update_customer_codes.php`
- ❌ `run-chat-migration.bat`
- ❌ `laundry-system.tar.gz`
- ❌ `vendor.zip`
- ❌ `admin_temp.css`
- ❌ `cacert.pem`

### 3. **File Deployment Ditambahkan**
- ✅ `.deployignore` - Daftar file yang tidak perlu di-upload
- ✅ `deploy-vps.sh` - Script deployment otomatis untuk VPS
- ✅ `docs/DEPLOY_AWS_VPS.md` - Panduan lengkap deploy ke AWS
- ✅ `docs/DEPLOYMENT_CHECKLIST.md` - Checklist step-by-step

### 4. **`.gitignore` Diupdate**
Ditambahkan ignore untuk:
- Development files (debug scripts, temp files)
- Archives (*.tar.gz, *.zip)
- Database files (*.sqlite)
- IDE/Editor files (.idea, .vscode, dll)

---

## 📂 Struktur Folder Saat Ini

```
laundry-system-test/
├── .agent/                    # ❌ JANGAN UPLOAD (development only)
├── app/                       # ✅ UPLOAD
├── bootstrap/                 # ✅ UPLOAD
├── config/                    # ✅ UPLOAD
├── database/                  # ✅ UPLOAD
│   ├── factories/
│   ├── migrations/
│   ├── seeders/
│   └── database.sqlite        # ❌ JANGAN UPLOAD (gunakan MySQL di server)
├── docs/                      # ⚠️ OPTIONAL (dokumentasi)
│   ├── DEPLOY_AWS_VPS.md
│   ├── DEPLOYMENT_CHECKLIST.md
│   └── ... (87 file dokumentasi lainnya)
├── node_modules/              # ❌ JANGAN UPLOAD (install di server)
├── public/                    # ✅ UPLOAD
│   ├── build/                 # ❌ JANGAN UPLOAD (build di server)
│   └── ... (assets lainnya)
├── resources/                 # ✅ UPLOAD
├── routes/                    # ✅ UPLOAD
├── storage/                   # ✅ UPLOAD (folder kosong, set permission)
├── tests/                     # ⚠️ OPTIONAL (testing)
├── vendor/                    # ❌ JANGAN UPLOAD (install di server)
├── .deployignore              # ✅ UPLOAD (referensi)
├── .editorconfig              # ⚠️ OPTIONAL
├── .env                       # ❌ JANGAN UPLOAD (buat baru di server)
├── .env.example               # ✅ UPLOAD
├── .env.midtrans.example      # ✅ UPLOAD
├── .gitattributes             # ⚠️ OPTIONAL
├── .gitignore                 # ✅ UPLOAD
├── artisan                    # ✅ UPLOAD
├── composer.json              # ✅ UPLOAD
├── composer.lock              # ✅ UPLOAD
├── deploy-vps.sh              # ✅ UPLOAD
├── deploy.sh                  # ✅ UPLOAD (untuk cPanel, optional)
├── package.json               # ✅ UPLOAD
├── package-lock.json          # ✅ UPLOAD
├── phpunit.xml                # ⚠️ OPTIONAL
├── README.md                  # ✅ UPLOAD
└── vite.config.js             # ✅ UPLOAD
```

---

## 📋 File yang WAJIB Di-Upload

### Core Application Files
```
✅ artisan
✅ composer.json
✅ composer.lock
✅ package.json
✅ package-lock.json
✅ vite.config.js
✅ .env.example
✅ .gitignore
✅ deploy-vps.sh
```

### Folders
```
✅ app/
✅ bootstrap/
✅ config/
✅ database/migrations/
✅ database/seeders/
✅ database/factories/
✅ public/ (kecuali build/ dan hot)
✅ resources/
✅ routes/
✅ storage/ (buat folder kosong)
```

---

## ❌ File yang JANGAN Di-Upload

### Folders
```
❌ node_modules/        # Install di server: npm install
❌ vendor/              # Install di server: composer install
❌ .agent/              # Development only
❌ .idea/               # IDE settings
❌ .vscode/             # IDE settings
❌ public/build/        # Build di server: npm run build
❌ public/hot           # Development only
```

### Files
```
❌ .env                 # Buat baru di server dari .env.example
❌ database/database.sqlite  # Gunakan MySQL di server
❌ *.log                # Log files
❌ *.tar.gz, *.zip      # Archives
```

---

## 🚀 Cara Upload ke VPS

### Opsi 1: Git (Recommended) ⭐
```bash
# Di local
git init
git add .
git commit -m "Ready for deployment"
git remote add origin YOUR_GITHUB_REPO
git push -u origin main

# Di server
cd /var/www
git clone YOUR_GITHUB_REPO laundry-system
```

### Opsi 2: SCP (dari Windows)
```powershell
# Upload semua file kecuali yang di .deployignore
scp -r "c:\Users\ikhwa\Documents\Ikhwan\Metodologi Riset\1 compressed\laundry-system-test\*" ubuntu@YOUR_VPS_IP:/var/www/laundry-system/
```

### Opsi 3: WinSCP/FileZilla
1. Buka WinSCP/FileZilla
2. Connect ke VPS (IP, username, password)
3. Upload folder project ke `/var/www/laundry-system/`
4. **JANGAN upload**: `node_modules/`, `vendor/`, `.env`, `database/database.sqlite`

---

## ⚙️ Setelah Upload

### 1. Set Permission
```bash
cd /var/www/laundry-system
sudo chown -R www-data:www-data .
sudo chmod -R 775 storage bootstrap/cache
```

### 2. Jalankan Deployment Script
```bash
chmod +x deploy-vps.sh
./deploy-vps.sh
```

Script ini akan otomatis:
- ✅ Install dependencies (composer & npm)
- ✅ Build frontend assets
- ✅ Generate APP_KEY
- ✅ Run migrations
- ✅ Create storage link
- ✅ Optimize application

### 3. Edit .env
```bash
nano .env
```
Update:
- Database credentials
- Midtrans keys
- APP_URL dengan domain lu

### 4. Konfigurasi Nginx & SSL
Ikuti panduan lengkap di: `docs/DEPLOY_AWS_VPS.md`

---

## 📞 Troubleshooting

Kalau ada masalah saat deployment, cek:

1. **Logs Laravel**: `storage/logs/laravel.log`
2. **Logs Nginx**: `/var/log/nginx/error.log`
3. **Logs PHP-FPM**: `/var/log/php8.3-fpm.log`

Atau baca panduan lengkap di:
- `docs/DEPLOY_AWS_VPS.md` - Panduan step-by-step
- `docs/DEPLOYMENT_CHECKLIST.md` - Checklist lengkap

---

## ✅ Next Steps

1. [ ] Push code ke GitHub (optional tapi recommended)
2. [ ] Setup VPS AWS (install Nginx, PHP, MySQL)
3. [ ] Upload aplikasi ke VPS
4. [ ] Jalankan `deploy-vps.sh`
5. [ ] Konfigurasi Nginx
6. [ ] Setup SSL dengan Certbot
7. [ ] Point domain ke IP VPS
8. [ ] Test aplikasi

**Good luck dengan deployment-nya! 🚀**
