# 🔧 CHAT WIDGET TROUBLESHOOTING GUIDE

**Issue**: Chat widget muncul tapi tidak bisa menjawab

---

## 🔍 **DIAGNOSIS CHECKLIST**

### **1. Check Migration Status**

Pastikan tabel `conversations` dan `messages` sudah dibuat:

```bash
# Via terminal (jika PHP di PATH)
php artisan migrate

# Via Laravel Artisan (jika pakai Laragon/XAMPP)
# Buka terminal di folder project, lalu:
./vendor/bin/sail artisan migrate  # Jika pakai Laravel Sail
php artisan migrate                 # Jika PHP sudah di PATH
```

**Atau cek manual di database**:
- Buka phpMyAdmin / MySQL Workbench
- Cek apakah tabel `conversations` dan `messages` ada

---

### **2. Check Browser Console**

**Cara cek**:
1. Buka browser (Chrome/Edge)
2. Tekan `F12` → Tab **Console**
3. Klik chat widget
4. Ketik "halo" dan kirim
5. Lihat error yang muncul

**Kemungkinan Error**:

#### **Error 1: 404 Not Found**
```
GET http://127.0.0.1:8000/customer/chat/conversation 404 (Not Found)
```

**Solusi**:
- Routes belum terdaftar
- Jalankan: `php artisan route:clear`
- Cek file `routes/web.php` apakah chat routes sudah ada

#### **Error 2: 500 Internal Server Error**
```
POST http://127.0.0.1:8000/customer/chat/send 500 (Internal Server Error)
```

**Solusi**:
- Cek Laravel log: `storage/logs/laravel.log`
- Kemungkinan: tabel belum ada (migration belum jalan)
- Kemungkinan: ChatBotService error

#### **Error 3: CSRF Token Mismatch**
```
419 (unknown status)
```

**Solusi**:
- Refresh halaman (Ctrl + F5)
- Pastikan meta tag CSRF ada di layout

#### **Error 4: Class Not Found**
```
Class 'App\Services\ChatBotService' not found
```

**Solusi**:
- Jalankan: `composer dump-autoload`

---

### **3. Check Laravel Logs**

**Lokasi**: `storage/logs/laravel.log`

**Cara cek**:
1. Buka file `storage/logs/laravel.log`
2. Scroll ke paling bawah
3. Cari error terbaru (timestamp hari ini)

**Common Errors**:

```
SQLSTATE[42S02]: Base table or view not found: 1146 Table 'laundry.conversations' doesn't exist
```
→ **Solusi**: Migration belum jalan, run `php artisan migrate`

```
Class 'App\Services\ChatBotService' not found
```
→ **Solusi**: Run `composer dump-autoload`

```
Call to undefined method App\Models\User::customer()
```
→ **Solusi**: Tambahkan relasi `customer()` di User model

---

### **4. Check Database**

**Manual Check**:
1. Buka phpMyAdmin / MySQL Workbench
2. Pilih database laundry
3. Cek apakah tabel ini ada:
   - ✅ `conversations`
   - ✅ `messages`

**Expected Structure**:

**Table: conversations**
```
id | user_id | status | assigned_admin_id | last_message_at | created_at | updated_at
```

**Table: messages**
```
id | conversation_id | sender_type | sender_id | message | meta | created_at | updated_at
```

---

## 🛠️ **QUICK FIXES**

### **Fix 1: Run Migration**

```bash
# Option A: Via terminal
php artisan migrate

# Option B: Via Laragon terminal
# Klik Laragon → Terminal → ketik:
php artisan migrate

# Option C: Via XAMPP
# Buka cmd di folder project → ketik:
C:\xampp\php\php.exe artisan migrate
```

### **Fix 2: Clear Cache**

```bash
php artisan route:clear
php artisan config:clear
php artisan cache:clear
php artisan view:clear
composer dump-autoload
```

### **Fix 3: Check Routes**

Pastikan routes ini ada di `routes/web.php`:

```php
// Customer chat routes
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    // ... existing routes ...
    
    // Chat
    Route::get('/chat/conversation', [\App\Http\Controllers\Customer\ChatController::class, 'getConversation'])->name('chat.conversation');
    Route::post('/chat/send', [\App\Http\Controllers\Customer\ChatController::class, 'sendMessage'])->name('chat.send');
});
```

### **Fix 4: Check User Model**

Pastikan User model punya relasi `customer()`:

```php
// app/Models/User.php

public function customer()
{
    return $this->hasOne(Customer::class);
}
```

---

## 🧪 **TESTING STEPS**

### **Step 1: Test Backend API**

**Via Browser** (login dulu sebagai customer):
```
http://127.0.0.1:8000/customer/chat/conversation
```

**Expected Response**:
```json
{
  "success": true,
  "conversation": {
    "id": 1,
    "status": "open"
  },
  "messages": []
}
```

### **Step 2: Test Send Message**

**Via Postman/Thunder Client**:
```
POST http://127.0.0.1:8000/customer/chat/send
Headers:
  Content-Type: application/json
  X-CSRF-TOKEN: [token dari meta tag]
Body:
{
  "message": "halo"
}
```

**Expected Response**:
```json
{
  "success": true,
  "user_message": { ... },
  "bot_message": {
    "message": "Halo! 👋 Saya asisten virtual LaundryPro..."
  }
}
```

### **Step 3: Test Chat Widget**

1. Login sebagai customer
2. Buka dashboard
3. Klik floating chat button (💬)
4. Ketik "halo"
5. Bot harus merespon

---

## 📝 **COMMON ISSUES & SOLUTIONS**

| Issue | Cause | Solution |
|-------|-------|----------|
| Chat tidak muncul | JS tidak load | Cek console, pastikan chat-widget.js loaded |
| 404 error | Routes tidak ada | Run `php artisan route:clear` |
| 500 error | Migration belum jalan | Run `php artisan migrate` |
| 419 error | CSRF token issue | Refresh page (Ctrl + F5) |
| Class not found | Autoload issue | Run `composer dump-autoload` |
| No response | ChatBotService error | Cek Laravel log |

---

## 🚀 **STEP-BY-STEP FIX**

### **If Migration Not Run Yet**:

1. **Open terminal** di folder project
2. **Run migration**:
   ```bash
   php artisan migrate
   ```
3. **Clear cache**:
   ```bash
   php artisan route:clear
   php artisan config:clear
   ```
4. **Refresh browser** (Ctrl + F5)
5. **Test chat** lagi

### **If Still Not Working**:

1. **Check browser console** (F12)
2. **Check Laravel log** (`storage/logs/laravel.log`)
3. **Screenshot error**
4. **Share error** untuk debugging

---

## 💡 **NEXT STEPS**

Setelah chat widget berfungsi:
1. ✅ Test semua bot responses
2. ⏳ Lanjut ke Admin Live Chat
3. ⏳ Implementasi Responsive UI

---

**Need help?** Share:
1. Browser console error (screenshot)
2. Laravel log error (copy paste)
3. Database screenshot (tabel conversations & messages)

Good luck! 🚀
