# ✅ DEPLOYMENT CHECKLIST

## 📦 PERSIAPAN LOKAL (Sebelum Upload)

### 1. Clean Up Project
- [x] Semua file `.md` sudah dipindah ke folder `docs/`
- [ ] Hapus file debug: `check-*.php`, `debug-*.php`, `quick-*.php`, dll
- [ ] Hapus archive: `*.tar.gz`, `*.zip`, `vendor.zip`
- [ ] Hapus file temporary: `admin_temp.css`, `cacert.pem`
- [ ] Hapus folder: `node_modules/`, `vendor/`, `.idea/`, `.agent/`

### 2. Verifikasi File Penting
- [ ] `composer.json` & `composer.lock` ada
- [ ] `package.json` & `package-lock.json` ada
- [ ] `.env.example` sudah diupdate dengan konfigurasi lengkap
- [ ] `deploy-vps.sh` ada dan executable

### 3. Test Lokal Terakhir
- [ ] `composer install` berhasil
- [ ] `npm install` berhasil
- [ ] `npm run build` berhasil
- [ ] Database migration jalan
- [ ] Aplikasi bisa diakses di localhost

---

## 🖥️ SETUP SERVER AWS

### 1. Server Basics
- [ ] Instance EC2 sudah dibuat (Ubuntu 22.04/24.04)
- [ ] Security Group allow port: 22 (SSH), 80 (HTTP), 443 (HTTPS)
- [ ] Elastic IP sudah di-assign (IP tidak berubah)
- [ ] Bisa SSH ke server: `ssh ubuntu@YOUR_IP`

### 2. Install Software
- [ ] Nginx installed & running
- [ ] PHP 8.3 + extensions installed
- [ ] MySQL/MariaDB installed
- [ ] Composer installed (global)
- [ ] Node.js 20.x installed
- [ ] Certbot installed (untuk SSL)

### 3. Database Setup
- [ ] Database `laundry_db` sudah dibuat
- [ ] User database sudah dibuat dengan password kuat
- [ ] User punya akses penuh ke database
- [ ] Test koneksi: `mysql -u laundry_user -p laundry_db`

---

## 📤 UPLOAD APLIKASI

### Pilih Salah Satu Metode:

#### Opsi A: Git (Recommended)
- [ ] Push code ke GitHub/GitLab
- [ ] Clone di server: `git clone REPO_URL /var/www/laundry-system`

#### Opsi B: SCP/SFTP
- [ ] Upload via WinSCP/FileZilla
- [ ] Pastikan TIDAK upload: `node_modules/`, `vendor/`, `.env`, file debug

#### Opsi C: Rsync (Advanced)
```bash
rsync -avz --exclude-from='.deployignore' \
  ./ ubuntu@YOUR_IP:/var/www/laundry-system/
```

---

## ⚙️ KONFIGURASI APLIKASI

### 1. File Permissions
```bash
cd /var/www/laundry-system
sudo chown -R www-data:www-data .
sudo chmod -R 775 storage bootstrap/cache
```
- [ ] Permission sudah di-set

### 2. Environment File
```bash
cp .env.example .env
nano .env
```
- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false`
- [ ] `APP_URL=https://yourdomain.com`
- [ ] Database credentials sudah diisi
- [ ] Midtrans keys sudah diisi
- [ ] `SESSION_DRIVER=database`
- [ ] `QUEUE_CONNECTION=database`

### 3. Run Deployment Script
```bash
chmod +x deploy-vps.sh
./deploy-vps.sh
```
- [ ] Script jalan tanpa error
- [ ] Dependencies terinstall
- [ ] Database migrasi berhasil
- [ ] Storage link dibuat

### 4. Manual Steps (jika script gagal)
```bash
composer install --no-dev --optimize-autoloader
npm install
npm run build
php artisan key:generate
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 🌐 KONFIGURASI NGINX

### 1. Buat Config File
```bash
sudo nano /etc/nginx/sites-available/laundry-system
```
- [ ] Config file dibuat (lihat `docs/DEPLOY_AWS_VPS.md`)
- [ ] `server_name` sudah diganti dengan domain lu
- [ ] `root` path sudah benar: `/var/www/laundry-system/public`

### 2. Enable Site
```bash
sudo ln -s /etc/nginx/sites-available/laundry-system /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```
- [ ] Nginx test passed
- [ ] Nginx reloaded tanpa error

---

## 🔒 SETUP SSL (HTTPS)

### 1. Install Certbot
```bash
sudo apt install certbot python3-certbot-nginx -y
```
- [ ] Certbot installed

### 2. Generate Certificate
```bash
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
```
- [ ] SSL certificate berhasil dibuat
- [ ] Auto-redirect HTTP ke HTTPS aktif

### 3. Test Auto-Renewal
```bash
sudo certbot renew --dry-run
```
- [ ] Dry run berhasil

---

## 🌍 SETUP DOMAIN

### 1. DNS Configuration
Login ke panel domain (dari Shopee), tambahkan:

| Type | Host | Value | TTL |
|------|------|-------|-----|
| A | @ | YOUR_VPS_IP | 3600 |
| A | www | YOUR_VPS_IP | 3600 |

- [ ] A Record untuk `@` sudah ditambahkan
- [ ] A Record untuk `www` sudah ditambahkan
- [ ] Tunggu propagasi (5-60 menit)

### 2. Test DNS
```bash
# Di local
nslookup yourdomain.com
ping yourdomain.com
```
- [ ] Domain sudah pointing ke IP VPS

---

## 🔄 SETUP QUEUE WORKER (Optional)

Kalau pakai Queue untuk payment/email:

```bash
sudo nano /etc/systemd/system/laundry-queue.service
```
- [ ] Service file dibuat (lihat `docs/DEPLOY_AWS_VPS.md`)
- [ ] Service enabled: `sudo systemctl enable laundry-queue`
- [ ] Service started: `sudo systemctl start laundry-queue`
- [ ] Service running: `sudo systemctl status laundry-queue`

---

## ✅ TESTING

### 1. Basic Tests
- [ ] Akses `https://yourdomain.com` - homepage muncul
- [ ] Akses `https://yourdomain.com/login` - login page muncul
- [ ] Akses `https://yourdomain.com/register` - register page muncul
- [ ] CSS/JS loaded dengan benar (no 404)
- [ ] Images loaded dengan benar

### 2. Functionality Tests
- [ ] Register akun baru berhasil
- [ ] Login berhasil
- [ ] Buat order baru berhasil
- [ ] Upload gambar berhasil
- [ ] Payment Midtrans berhasil (test mode)

### 3. Performance Tests
- [ ] Page load < 3 detik
- [ ] No PHP errors di logs
- [ ] No Nginx errors di logs

### 4. Security Tests
- [ ] HTTPS aktif (gembok hijau di browser)
- [ ] `.env` tidak bisa diakses via browser
- [ ] `/storage` tidak bisa diakses langsung
- [ ] Error pages tidak expose sensitive info

---

## 📊 MONITORING

### 1. Check Logs
```bash
# Laravel logs
tail -f /var/www/laundry-system/storage/logs/laravel.log

# Nginx error logs
sudo tail -f /var/log/nginx/error.log

# PHP-FPM logs
sudo tail -f /var/log/php8.3-fpm.log
```

### 2. Check Services
```bash
sudo systemctl status nginx
sudo systemctl status php8.3-fpm
sudo systemctl status mysql
sudo systemctl status laundry-queue  # jika pakai queue
```

---

## 🐛 TROUBLESHOOTING

### Error 500
```bash
# Check permissions
sudo chown -R www-data:www-data /var/www/laundry-system
sudo chmod -R 775 storage bootstrap/cache

# Clear cache
cd /var/www/laundry-system
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Check logs
tail -f storage/logs/laravel.log
```

### Error 502 Bad Gateway
```bash
# Restart PHP-FPM
sudo systemctl restart php8.3-fpm

# Check PHP-FPM status
sudo systemctl status php8.3-fpm
```

### Database Connection Error
```bash
# Test MySQL connection
mysql -u laundry_user -p laundry_db

# Check .env database credentials
cat .env | grep DB_
```

### Midtrans Callback Gagal
```bash
# Check firewall
sudo ufw status
sudo ufw allow 80
sudo ufw allow 443

# Check Nginx logs
sudo tail -f /var/log/nginx/access.log
```

---

## 🔄 UPDATE APLIKASI (Setelah Deploy)

```bash
cd /var/www/laundry-system

# Pull latest changes
git pull origin main

# Update dependencies
composer install --no-dev --optimize-autoloader
npm install
npm run build

# Run migrations
php artisan migrate --force

# Clear & cache
php artisan config:clear
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Restart services
sudo systemctl restart php8.3-fpm
sudo systemctl restart laundry-queue  # jika ada
```

---

## 📝 NOTES

### Credentials to Save
- [ ] VPS IP Address: `_______________`
- [ ] SSH Username: `_______________`
- [ ] SSH Password/Key Path: `_______________`
- [ ] Database Name: `laundry_db`
- [ ] Database User: `laundry_user`
- [ ] Database Password: `_______________`
- [ ] Domain: `_______________`
- [ ] Midtrans Server Key: `_______________`
- [ ] Midtrans Client Key: `_______________`

### Important Files Location
- Application: `/var/www/laundry-system`
- Nginx Config: `/etc/nginx/sites-available/laundry-system`
- SSL Certificates: `/etc/letsencrypt/live/yourdomain.com/`
- Logs: `/var/www/laundry-system/storage/logs/`

---

**🎉 Deployment Complete! Your application is now LIVE!**
