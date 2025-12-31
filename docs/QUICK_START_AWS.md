# 🎯 QUICK START - Deploy ke AWS VPS

## 📌 TL;DR (Too Long; Didn't Read)

### 1️⃣ Setup Server (5-10 menit)
```bash
# Login ke VPS
ssh ubuntu@YOUR_VPS_IP

# Install semua yang dibutuhkan (copy-paste semuanya)
sudo apt update && sudo apt upgrade -y
sudo apt install nginx mysql-server software-properties-common -y
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update
sudo apt install php8.3-fpm php8.3-cli php8.3-mysql php8.3-zip php8.3-gd php8.3-mbstring php8.3-curl php8.3-xml php8.3-bcmath -y

# Install Composer
curl -sS https://getcomposer.org/installer | sudo php -- --install-dir=/usr/local/bin --filename=composer

# Install Node.js
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install nodejs -y
```

### 2️⃣ Setup Database (2 menit)
```bash
sudo mysql -u root -p
```
```sql
CREATE DATABASE laundry_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'laundry_user'@'localhost' IDENTIFIED BY 'GantiPasswordIni123!';
GRANT ALL PRIVILEGES ON laundry_db.* TO 'laundry_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 3️⃣ Upload Aplikasi (5 menit)
```bash
# Buat folder
sudo mkdir -p /var/www/laundry-system
sudo chown -R $USER:$USER /var/www/laundry-system

# Upload via Git (recommended)
cd /var/www/laundry-system
git clone YOUR_GITHUB_REPO .

# ATAU upload via WinSCP/FileZilla ke folder /var/www/laundry-system
```

### 4️⃣ Deploy Aplikasi (3 menit)
```bash
cd /var/www/laundry-system

# Jalankan script deployment otomatis
chmod +x deploy-vps.sh
./deploy-vps.sh

# Edit .env
nano .env
# Update: DB credentials, Midtrans keys, APP_URL
```

### 5️⃣ Konfigurasi Nginx (2 menit)
```bash
sudo nano /etc/nginx/sites-available/laundry-system
```

Paste ini (ganti `yourdomain.com`):
```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/laundry-system/public;
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Enable site:
```bash
sudo ln -s /etc/nginx/sites-available/laundry-system /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### 6️⃣ Setup SSL (2 menit)
```bash
sudo apt install certbot python3-certbot-nginx -y
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
```

### 7️⃣ Point Domain (5-60 menit)
Login ke panel domain (dari Shopee), tambahkan:
- **A Record**: `@` → `YOUR_VPS_IP`
- **A Record**: `www` → `YOUR_VPS_IP`

---

## ✅ Done! Akses https://yourdomain.com

---

## 🆘 Troubleshooting Cepat

### Error 500
```bash
sudo chown -R www-data:www-data /var/www/laundry-system
sudo chmod -R 775 storage bootstrap/cache
php artisan cache:clear
```

### Error 502
```bash
sudo systemctl restart php8.3-fpm
```

### Database Error
```bash
# Cek .env
cat .env | grep DB_
# Test koneksi
mysql -u laundry_user -p laundry_db
```

---

## 📚 Dokumentasi Lengkap

- **Panduan Detail**: `docs/DEPLOY_AWS_VPS.md`
- **Checklist**: `docs/DEPLOYMENT_CHECKLIST.md`
- **Struktur Folder**: `docs/FOLDER_STRUCTURE.md`

---

## 📝 Credentials Template

Simpan ini di tempat aman:

```
VPS IP: _______________
SSH User: ubuntu
SSH Pass: _______________

DB Name: laundry_db
DB User: laundry_user
DB Pass: _______________

Domain: _______________

Midtrans Server Key: _______________
Midtrans Client Key: _______________
```

---

**Total waktu: ~20-30 menit (excluding DNS propagation)**
