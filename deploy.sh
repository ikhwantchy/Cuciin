#!/bin/bash
# Deploy Script untuk Update ke cPanel
# Jalankan script ini di Terminal cPanel

echo "🚀 Starting deployment..."
echo ""

# Navigate to project directory
cd ~/public_html || cd ~/domains/cuciin.my.id/public_html || {
    echo "❌ Error: Cannot find project directory"
    exit 1
}

echo "📁 Current directory: $(pwd)"
echo ""

# Run migrations
echo "🔄 Running database migrations..."
php artisan migrate --force

if [ $? -eq 0 ]; then
    echo "✅ Migrations completed successfully"
else
    echo "❌ Migration failed!"
    exit 1
fi

echo ""

# Clear all caches
echo "🧹 Clearing caches..."
php artisan config:clear
php artisan route:clear
php artisan cache:clear
php artisan view:clear

echo "✅ All caches cleared"
echo ""

# Set proper permissions
echo "🔐 Setting permissions..."
chmod -R 755 storage bootstrap/cache
chmod -R 775 storage/logs

echo "✅ Permissions set"
echo ""

# Optimize for production
echo "⚡ Optimizing for production..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "✅ Optimization complete"
echo ""

echo "🎉 Deployment completed successfully!"
echo ""
echo "✅ Checklist:"
echo "  - Database migrated"
echo "  - Caches cleared"
echo "  - Permissions set"
echo "  - Application optimized"
echo ""
echo "🌐 Visit: https://cuciin.my.id/register to test"
