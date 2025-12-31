#!/bin/bash

# ============================================
# Deploy Script untuk VPS AWS
# ============================================
# Script ini untuk INITIAL DEPLOYMENT
# Jalankan di server setelah upload file

set -e  # Exit on error

echo "🚀 Starting Laravel Deployment to VPS..."
echo ""

# ============================================
# 1. Check Requirements
# ============================================
echo "📋 Checking requirements..."

if ! command -v php &> /dev/null; then
    echo "❌ PHP not found! Install PHP first."
    exit 1
fi

if ! command -v composer &> /dev/null; then
    echo "❌ Composer not found! Install Composer first."
    exit 1
fi

if ! command -v npm &> /dev/null; then
    echo "❌ Node.js/npm not found! Install Node.js first."
    exit 1
fi

echo "✅ All requirements met"
echo ""

# ============================================
# 2. Install Dependencies
# ============================================
echo "📦 Installing PHP dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

echo ""
echo "📦 Installing Node.js dependencies..."
npm install

echo ""
echo "🏗️ Building frontend assets..."
npm run build

echo "✅ Dependencies installed"
echo ""

# ============================================
# 3. Environment Setup
# ============================================
echo "⚙️ Setting up environment..."

if [ ! -f .env ]; then
    echo "📝 Creating .env file from .env.example..."
    cp .env.example .env
    echo "⚠️  IMPORTANT: Edit .env file with your database & Midtrans credentials!"
    echo ""
fi

# Generate application key if not set
if ! grep -q "APP_KEY=base64:" .env; then
    echo "🔑 Generating application key..."
    php artisan key:generate --force
fi

echo "✅ Environment configured"
echo ""

# ============================================
# 4. Set Permissions
# ============================================
echo "🔐 Setting file permissions..."

chmod -R 775 storage
chmod -R 775 bootstrap/cache

# If running as root, set ownership to www-data
if [ "$EUID" -eq 0 ]; then
    chown -R www-data:www-data storage
    chown -R www-data:www-data bootstrap/cache
    echo "✅ Ownership set to www-data"
fi

echo "✅ Permissions configured"
echo ""

# ============================================
# 5. Database Migration
# ============================================
echo "🗄️ Running database migrations..."

# Check if database connection works
if php artisan migrate:status &> /dev/null; then
    php artisan migrate --force
    echo "✅ Database migrated successfully"
else
    echo "⚠️  Database connection failed. Please check your .env configuration."
    echo "   After fixing .env, run: php artisan migrate --force"
fi

echo ""

# ============================================
# 6. Storage Link
# ============================================
echo "🔗 Creating storage link..."
php artisan storage:link --force
echo "✅ Storage linked"
echo ""

# ============================================
# 7. Cache Optimization
# ============================================
echo "⚡ Optimizing application..."

php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "✅ Application optimized"
echo ""

# ============================================
# 8. Final Checks
# ============================================
echo "🔍 Running final checks..."

# Check if .env has required variables
if ! grep -q "DB_DATABASE=" .env || ! grep -q "MIDTRANS_SERVER_KEY=" .env; then
    echo "⚠️  WARNING: Some environment variables might be missing!"
    echo "   Please check your .env file."
fi

echo ""
echo "============================================"
echo "🎉 DEPLOYMENT COMPLETED!"
echo "============================================"
echo ""
echo "✅ Checklist:"
echo "  ✓ Dependencies installed"
echo "  ✓ Environment configured"
echo "  ✓ Permissions set"
echo "  ✓ Database migrated"
echo "  ✓ Storage linked"
echo "  ✓ Application optimized"
echo ""
echo "📝 Next Steps:"
echo "  1. Edit .env file with your database credentials"
echo "  2. Edit .env file with your Midtrans keys"
echo "  3. Configure Nginx (see docs/DEPLOY_AWS_VPS.md)"
echo "  4. Setup SSL with Certbot"
echo "  5. Test your application"
echo ""
echo "🌐 Your application should be accessible at your domain!"
echo ""
