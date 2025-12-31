# 🚀 Panduan Deploy ke VPS AWS

## 📋 Prerequisites

### 1. Server Requirements
- **OS**: Ubuntu 22.04/24.04 LTS
- **RAM**: Minimal 1GB (Recommended 2GB)
- **Storage**: Minimal 10GB
- **PHP**: 8.2 atau 8.3
- **Database**: MySQL 8.0 atau MariaDB 10.6+
- **Web Server**: Nginx
- **Node.js**: 18.x atau 20.x LTS

### 2. Yang Harus Disiapkan
- ✅ Akses SSH ke VPS (IP, Username, Password/Key)
- ✅ Domain sudah pointing ke IP VPS (A Record)
- ✅ Akun Midtrans (Server Key & Client Key)

---

## 🔧 STEP 1: Setup Server

### 1.1 Login ke VPS via SSH
```bash
ssh root@YOUR_VPS_IP
# atau
ssh ubuntu@YOUR_VPS_IP
```

### 1.2 Update System
```bash
sudo apt update && sudo apt upgrade -y
```

### 1.3 Install Nginx
```bash
sudo apt install nginx -y
sudo systemctl enable nginx
sudo systemctl start nginx
```

### 1.4 Install PHP 8.3 & Extensions
```bash
sudo apt install software-properties-common -y
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update

sudo apt install php8.3-fpm php8.3-cli php8.3-common php8.3-mysql \
php8.3-zip php8.3-gd php8.3-mbstring php8.3-curl php8.3-xml \
php8.3-bcmath php8.3-intl php8.3-sqlite3 -y
```

### 1.5 Install MySQL
```bash
sudo apt install mysql-server -y
sudo mysql_secure_installation
```

**Setup Database:**
```bash
sudo mysql -u root -p
```

```sql
CREATE DATABASE laundry_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'laundry_user'@'localhost' IDENTIFIED BY 'PASSWORD_KUAT_DISINI';
GRANT ALL PRIVILEGES ON laundry_db.* TO 'laundry_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 1.6 Install Composer
```bash
cd ~
curl -sS https://getcomposer.org/installer -o composer-setup.php
sudo php composer-setup.php --install-dir=/usr/local/bin --filename=composer
composer --version
```

### 1.7 Install Node.js 20.x LTS
```bash
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install nodejs -y
node --version
npm --version
```

---

## 📦 STEP 2: Upload Aplikasi

### 2.1 Buat Folder Project
```bash
sudo mkdir -p /var/www/laundry-system
sudo chown -R $USER:$USER /var/www/laundry-system
cd /var/www/laundry-system
```

### 2.2 Upload File

**Opsi A: Via Git (Recommended)**
```bash
# Di local, push ke GitHub/GitLab dulu
git init
git add .
git commit -m "Initial commit"
git remote add origin YOUR_REPO_URL
git push -u origin main

# Di server, clone repo
cd /var/www/laundry-system
git clone YOUR_REPO_URL .
```

**Opsi B: Via SCP (dari Windows)**
```powershell
# Di local (PowerShell)
scp -r "c:\Users\ikhwa\Documents\Ikhwan\Metodologi Riset\1 compressed\laundry-system-test\*" ubuntu@YOUR_VPS_IP:/var/www/laundry-system/
```

**Opsi C: Via WinSCP/FileZilla**
- Upload semua file KECUALI yang ada di `.deployignore`

### 2.3 Set Permission
```bash
cd /var/www/laundry-system
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

---

## ⚙️ STEP 3: Konfigurasi Aplikasi

### 3.1 Install Dependencies
```bash
cd /var/www/laundry-system

# Install PHP dependencies
composer install --no-dev --optimize-autoloader

# Install Node dependencies
npm install

# Build assets
npm run build
```

### 3.2 Setup Environment
```bash
cp .env.example .env
nano .env
```

**Edit `.env`:**
```env
APP_NAME="Laundry System"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laundry_db
DB_USERNAME=laundry_user
DB_PASSWORD=PASSWORD_KUAT_DISINI

SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database

# Midtrans Configuration
MIDTRANS_SERVER_KEY=your_server_key
MIDTRANS_CLIENT_KEY=your_client_key
MIDTRANS_IS_PRODUCTION=true
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
```

### 3.3 Generate Key & Migrate
```bash
php artisan key:generate
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 3.4 Seed Data (Optional)
```bash
php artisan db:seed
```

---

## 🌐 STEP 4: Konfigurasi Nginx

### 4.1 Buat Nginx Config
```bash
sudo nano /etc/nginx/sites-available/laundry-system
```

**Paste konfigurasi ini:**
```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/laundry-system/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    # Increase upload size for Midtrans
    client_max_body_size 20M;
}
```

### 4.2 Enable Site
```bash
sudo ln -s /etc/nginx/sites-available/laundry-system /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

---

## 🔒 STEP 5: Setup SSL (HTTPS)

### 5.1 Install Certbot
```bash
sudo apt install certbot python3-certbot-nginx -y
```

### 5.2 Generate SSL Certificate
```bash
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
```

Ikuti instruksi, pilih:
- Email: masukkan email lu
- Agree to terms: Yes
- Redirect HTTP to HTTPS: Yes (pilih 2)

### 5.3 Auto-Renewal
```bash
sudo certbot renew --dry-run
```

---

## 🔄 STEP 6: Setup Queue Worker (Optional)

Kalau aplikasi lu pakai Queue (untuk payment processing, dll):

### 6.1 Buat Systemd Service
```bash
sudo nano /etc/systemd/system/laundry-queue.service
```

**Paste:**
```ini
[Unit]
Description=Laundry System Queue Worker
After=network.target

[Service]
User=www-data
Group=www-data
Restart=always
ExecStart=/usr/bin/php /var/www/laundry-system/artisan queue:work --sleep=3 --tries=3 --max-time=3600

[Install]
WantedBy=multi-user.target
```

### 6.2 Enable & Start
```bash
sudo systemctl enable laundry-queue
sudo systemctl start laundry-queue
sudo systemctl status laundry-queue
```

---

## 🎯 STEP 7: Setup Domain di Shopee

### 7.1 Login ke Panel Domain
1. Buka email konfirmasi dari seller Shopee
2. Cari link login ke panel domain (biasanya Rumahweb/Niagahoster)
3. Login dengan kredensial yang diberikan

### 7.2 Setup DNS
Masuk ke **DNS Management**, tambahkan:

**A Record:**
| Type | Host | Value | TTL |
|------|------|-------|-----|
| A | @ | YOUR_VPS_IP | 3600 |
| A | www | YOUR_VPS_IP | 3600 |

**Tunggu propagasi DNS (5-60 menit)**

---

## ✅ STEP 8: Testing

### 8.1 Cek Aplikasi
```bash
# Cek PHP-FPM
sudo systemctl status php8.3-fpm

# Cek Nginx
sudo systemctl status nginx

# Cek MySQL
sudo systemctl status mysql

# Cek logs kalau ada error
sudo tail -f /var/log/nginx/error.log
sudo tail -f storage/logs/laravel.log
```

### 8.2 Akses Website
Buka browser, akses:
- `https://yourdomain.com`

### 8.3 Test Midtrans
1. Login sebagai customer
2. Buat order
3. Bayar via Midtrans
4. Cek apakah callback berhasil

---

## 🔧 Troubleshooting

### Error 500
```bash
# Cek permission
sudo chown -R www-data:www-data /var/www/laundry-system
sudo chmod -R 775 storage bootstrap/cache

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Error 502 Bad Gateway
```bash
# Restart PHP-FPM
sudo systemctl restart php8.3-fpm
```

### Midtrans Callback Gagal
```bash
# Pastikan firewall allow port 80 & 443
sudo ufw allow 80
sudo ufw allow 443
sudo ufw allow 22
sudo ufw enable
```

---

## 🔄 Update Aplikasi (Setelah Deploy)

```bash
cd /var/www/laundry-system

# Pull changes
git pull origin main

# Install dependencies
composer install --no-dev --optimize-autoloader
npm install
npm run build

# Migrate & cache
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Restart services
sudo systemctl restart php8.3-fpm
sudo systemctl restart laundry-queue  # kalau pakai queue
```

---

## 📞 Support

Kalau ada masalah:
1. Cek logs: `storage/logs/laravel.log`
2. Cek Nginx logs: `/var/log/nginx/error.log`
3. Cek PHP-FPM logs: `/var/log/php8.3-fpm.log`

---

**Selamat! Aplikasi lu sekarang sudah live di VPS AWS! 🎉**
