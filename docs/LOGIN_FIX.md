# 🔑 QUICK FIX: Login After Migrate Fresh

## ❌ **Problem:**
Setelah `migrate:fresh`, semua data (termasuk users) terhapus!

## ✅ **Solution:**

### **Run Database Seeder:**
```bash
php artisan db:seed
```

Ini akan membuat user default:

---

## 👥 **Default Users Created:**

### **1. Admin**
- Email: `admin@laundry.com`
- Password: `password`
- Role: Admin

### **2. Owner**
- Email: `owner@laundry.com`
- Password: `password`
- Role: Owner

### **3. Employee**
- Email: `employee@laundry.com`
- Password: `password`
- Role: Employee

### **4. Customer**
- Email: `customer@laundry.com`
- Password: `password`
- Role: Customer

---

## 🚀 **Complete Setup (One Command):**

Jika mau fresh install + seed sekaligus:

```bash
php artisan migrate:fresh --seed
```

Ini akan:
1. Drop all tables
2. Run migrations
3. Seed database dengan data default

---

## 🧪 **Test Login:**

1. Go to: `http://localhost:8000/login`
2. Email: `admin@laundry.com`
3. Password: `password`
4. ✅ Login berhasil!

---

## 📝 **Bonus Data Created:**

Seeder juga membuat:
- ✅ 5 Services (Cuci Kering, Cuci Setrika, dll)
- ✅ 3 Inventory items
- ✅ 3 Banners
- ✅ 3 Sample orders untuk customer
- ✅ 2 Additional customers (tanpa user account)

---

**Run `php artisan db:seed` sekarang untuk create users!** 🎉
