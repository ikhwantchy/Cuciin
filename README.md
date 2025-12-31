# Laundry Management System - Laravel 12

A comprehensive web-based laundry management system built with Laravel 12, featuring multi-role access control, order management, payment tracking, and customer service capabilities.

## 🚀 Features

### Multi-Role System
- **Owner**: Full system access with business analytics
- **Admin**: Master data management (customers, services, employees, banners)
- **Employee**: Daily operations (orders, payments, status updates)
- **Customer**: Order tracking and invoice viewing

### Core Modules
- ✅ Customer Management (CRUD)
- ✅ Service Management (CRUD)
- ✅ Employee Management (CRUD)
- ✅ Order Management with status tracking
- ✅ Payment Recording and tracking
- ✅ Banner/Promo Management
- ✅ Inventory Management
- ✅ Reports & Analytics
- ✅ Customer-facing order tracking

### Dashboard Features
- **Admin Dashboard**: Today's revenue, orders in progress, new customers, weekly charts
- **Customer Tracking**: Order status checking via order code
- **Real-time Updates**: Order status and payment tracking

## 🛠️ Technology Stack

- **Backend**: Laravel 12.37.0
- **Frontend**: Blade Templates + Bootstrap 5
- **Database**: MySQL (with SQLite compatibility)
- **Authentication**: Laravel Breeze
- **Icons**: Font Awesome 6
- **Charts**: Chart.js

## 📦 Installation

### Prerequisites
- PHP 8.2+
- Composer
- MySQL or SQLite
- Node.js & NPM

### Setup Instructions

1. **Clone the repository**
```bash
git clone [repository-url]
cd laundry-system
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Environment setup**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Database configuration**
Update your `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laundry_db
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

5. **Run migrations and seeders**
```bash
php artisan migrate --seed
```

6. **Storage link**
```bash
php artisan storage:link
```

7. **Build assets**
```bash
npm run build
```

8. **Start development server**
```bash
php artisan serve
```

## 🔐 Default Login Credentials

| Role | Email | Password |
|------|--------|----------|
| Owner | owner@laundry.com | password |
| Admin | admin@laundry.com | password |
| Employee | employee@laundry.com | password |
| Customer | customer@laundry.com | password |

## 📋 Database Structure

### Core Tables
- **users**: Authentication with role-based access
- **customers**: Customer information and tracking
- **employees**: Employee management
- **services**: Laundry services and pricing
- **orders**: Order management with status tracking
- **order_items**: Individual service items per order
- **payments**: Payment records and tracking
- **banners**: Promotional banners
- **inventory**: Stock management

### Key Relationships
- User → Customer/Employee (One-to-One)
- Customer → Orders (One-to-Many)
- Order → OrderItems (One-to-Many)
- Order → Payments (One-to-Many)
- Service → OrderItems (One-to-Many)

## 🎯 Usage Guide

### For Admins/Owners
1. Login with admin credentials
2. Access dashboard for business analytics
3. Manage customers, services, and employees
4. View all orders and payments
5. Generate reports and export data

### For Employees
1. Login with employee credentials
2. Create new orders for walk-in customers
3. Update order status as work progresses
4. Record payments received
5. View today's orders summary

### For Customers
1. Visit the public website
2. Use "Check Status" with order code
3. View order details and payment status
4. Access invoice for completed orders

## 📊 Dashboard Features

### Admin Dashboard
- Today's revenue
- Orders in progress
- New customers today
- Weekly performance charts
- Top services by revenue
- Top customers by spending
- Recent orders table

### Order Status Flow
1. **Pending**: Order received
2. **Processing**: Work in progress
3. **Completed**: Ready for pickup
4. **Delivered**: Order delivered
5. **Cancelled**: Order cancelled

## 🎨 UI/UX Features

- **Responsive Design**: Works on all devices
- **Bootstrap 5**: Modern, clean interface
- **Font Awesome Icons**: Intuitive navigation
- **Flash Messages**: User feedback
- **Validation**: Form validation with error messages
- **Loading States**: Smooth user experience

## 🔧 Configuration

### Environment Variables
```env
APP_NAME=LaundryPro
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laundry_db
DB_USERNAME=root
DB_PASSWORD=
```

### Storage Configuration
- Banner images stored in `storage/app/public/banners`
- Ensure `php artisan storage:link` is run

## 📱 API Endpoints

### Public Endpoints
- `GET /` - Home page with banner carousel
- `GET /customer/check-status` - Order status form
- `POST /customer/check-status` - Check order status
- `GET /customer/invoice/{order}` - View invoice

### Admin Endpoints
- `GET /admin/dashboard` - Admin dashboard
- `GET /admin/customers` - Customer management
- `GET /admin/services` - Service management
- `GET /admin/orders` - Order management
- `GET /admin/reports` - Reports and analytics

## 🚀 Production Deployment

### Quick Deploy to AWS VPS

**📖 Full Guide**: See [`docs/QUICK_START_AWS.md`](docs/QUICK_START_AWS.md) for step-by-step instructions.

**⚡ TL;DR**:
```bash
# 1. Setup server (Ubuntu 22.04/24.04)
# Install: Nginx, PHP 8.3, MySQL, Composer, Node.js

# 2. Upload aplikasi
cd /var/www/laundry-system
git clone YOUR_REPO .

# 3. Deploy otomatis
chmod +x deploy-vps.sh
./deploy-vps.sh

# 4. Edit .env (database & Midtrans credentials)
nano .env

# 5. Setup Nginx & SSL
sudo certbot --nginx -d yourdomain.com
```

**📚 Dokumentasi Lengkap**:
- [`docs/DEPLOY_AWS_VPS.md`](docs/DEPLOY_AWS_VPS.md) - Panduan detail deployment
- [`docs/DEPLOYMENT_CHECKLIST.md`](docs/DEPLOYMENT_CHECKLIST.md) - Checklist lengkap
- [`docs/FOLDER_STRUCTURE.md`](docs/FOLDER_STRUCTURE.md) - Struktur folder & file

### Manual Production Setup

1. **Environment setup**
```bash
composer install --optimize-autoloader --no-dev
npm run build
```

2. **Configuration**
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

3. **Database**
```bash
php artisan migrate --force
php artisan db:seed --force
```

### File yang TIDAK perlu di-upload ke VPS
Lihat `.deployignore` untuk daftar lengkap:
- ❌ `node_modules/` (install di server)
- ❌ `vendor/` (install di server)
- ❌ `.env` (buat baru di server)
- ❌ `database/database.sqlite` (gunakan MySQL)
- ❌ Debug scripts (`check-*.php`, `debug-*.php`, dll)
- ❌ Archives (`*.tar.gz`, `*.zip`)


## 📝 Development

### Adding New Features
1. Create migration: `php artisan make:migration create_new_table`
2. Create model: `php artisan make:model NewModel`
3. Create controller: `php artisan make:controller Admin/NewController`
4. Create views in appropriate directory
5. Add routes in `routes/web.php`

### Testing
```bash
php artisan test
```

## 🤝 Contributing

1. Fork the repository
2. Create feature branch: `git checkout -b feature/new-feature`
3. Commit changes: `git commit -am 'Add new feature'`
4. Push to branch: `git push origin feature/new-feature`
5. Submit pull request

## 📄 License

This project is open-sourced software licensed under the MIT license.

## 🆘 Support

For support, email: support@laundrypro.com or create an issue in the repository.
