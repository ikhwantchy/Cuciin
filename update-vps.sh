#!/bin/bash

# ============================================
# Update Script untuk VPS AWS
# ============================================
# Jalankan script ini untuk UPDATE aplikasi
# setelah setup awal selesai.

set -e  # Exit on error

echo "🚀 Starting Laundry System Update..."
echo ""

# 1. Pull Latest Code
echo "📥 Pulling latest changes from GitHub..."
git pull origin main

# 2. Dependencies
echo "📦 Updating dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction
npm install

# 3. Build Assets
echo "🏗️ Building frontend assets..."
npm run build

# 4. Database & Cache
echo "🗄️ Running migrations..."
php artisan migrate --force

echo "⚡ Optimizing application..."
php artisan optimize
php artisan view:cache

# 5. Restart Queue (optional but recommended if you use queues)
# php artisan queue:restart

# 6. Reload PHP-FPM (to clear opcode cache)
echo "🔄 Reloading PHP-FPM..."
sudo systemctl reload php8.3-fpm

echo ""
echo "============================================"
echo "🎉 UPDATE COMPLETED!"
echo "============================================"
echo ""
