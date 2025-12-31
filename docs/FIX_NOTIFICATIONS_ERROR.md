# 🔧 FIX: Kirim Notifikasi Error

## ❌ **Error:**
```
Table notifications has no column named 'icon'
```

## ✅ **Solution:**

### **Step 1: Run Migration**
Buka terminal di folder project dan jalankan:

```bash
php artisan migrate
```

Jika sudah pernah run migration sebelumnya, gunakan:

```bash
php artisan migrate:fresh
```

**⚠️ WARNING:** `migrate:fresh` akan **menghapus semua data**! Hanya gunakan di development.

---

### **Step 2: Jika Migration Sudah Dijalankan**

Jika migration sudah dijalankan tapi masih error, berarti tabel `notifications` dibuat sebelum kita tambahkan kolom `icon`.

**Fix dengan migration baru:**

Buat file baru: `database/migrations/2024_12_05_000003_add_icon_to_notifications.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            if (!Schema::hasColumn('notifications', 'icon')) {
                $table->string('icon')->nullable()->after('message');
            }
            if (!Schema::hasColumn('notifications', 'link')) {
                $table->string('link')->nullable()->after('icon');
            }
        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropColumn(['icon', 'link']);
        });
    }
};
```

Lalu run:
```bash
php artisan migrate
```

---

### **Step 3: Alternative - Manual SQL**

Jika tidak bisa run migration, jalankan SQL ini di database:

```sql
ALTER TABLE notifications ADD COLUMN icon VARCHAR(255) NULL AFTER message;
ALTER TABLE notifications ADD COLUMN link VARCHAR(255) NULL AFTER icon;
```

---

## 🧪 **Test Setelah Fix:**

1. Login sebagai Admin
2. Go to "Kirim Notifikasi"
3. Fill form:
   - Title: "Test Notifikasi"
   - Message: "Ini test message"
   - Type: Promo
   - Target: Customer Saja
4. Click "Kirim Notifikasi"
5. ✅ Should work!

---

## 📝 **Notes:**

- Migration file sudah benar: `2024_12_05_000002_create_notifications_table.php`
- Kolom `icon` dan `link` sudah ada di migration
- Error terjadi karena migration belum dijalankan atau tabel dibuat sebelum update migration

---

**Pilih salah satu solution di atas dan jalankan!** 🚀
