# 🎨 PANDUAN UBAH LOGO & NAMA APLIKASI

## 📝 UBAH NAMA APLIKASI

### 1. File `.env` (PALING PENTING!)

Ubah baris ini:
```env
APP_NAME=LaundryPro
```

Jadi:
```env
APP_NAME="CuciIn"
# atau nama lain yang Anda inginkan
```

**PENTING:** Setelah ubah `.env`, jalankan:
```bash
php artisan config:clear
php artisan cache:clear
```

---

## 🔍 LOKASI FILE YANG PERLU DIUBAH

### **File-file dengan "LaundryPro":**

#### 1. **Landing Page** (`resources/views/welcome.blade.php`)
- Line 6: `<title>LaundryPro - Solusi Laundry Modern</title>`
- Line 23: `<span class="ms-2 text-primary">LaundryPro</span>`
- Line 235: `<h2 class="section-title mb-4">Kenapa Pilih LaundryPro?</h2>`
- Line 356: `<i class="fas fa-layer-group me-2"></i>LaundryPro`

#### 2. **Customer Layout** (`resources/views/layouts/customer.blade.php`)
- Line 8: `<title>@yield('title', 'Customer Dashboard') - LaundryPro</title>`
- Line 166: `<i class="fa-solid fa-shirt"></i> LaundryPro`

#### 3. **Customer Sidebar** (`resources/views/customer/partials/sidebar.blade.php`)
- Line 8: `<div class="brand-name">LaundryPro</div>`

#### 4. **Mobile Header** (`resources/views/customer/partials/mobile-header.blade.php`)
- Line 5: `<span>LaundryPro</span>`

#### 5. **Login Page** (`resources/views/auth/login.blade.php`)
- Line 6: `<title>Masuk - LaundryPro</title>`
- Line 372: `<i class="fas fa-layer-group"></i> LaundryPro`
- Line 447: Teks deskripsi

#### 6. **Register Page** (`resources/views/auth/register.blade.php`)
- Line 6: `<title>Daftar - LaundryPro</title>`
- Line 338: `<i class="fas fa-layer-group"></i> LaundryPro`

#### 7. **Invoice** (`resources/views/customer/orders/invoice.blade.php`)
- Line 6: `<title>Invoice #{{ $order->order_number }} - LaundryPro</title>`
- Line 118: `<div class="invoice-logo">LaundryPro</div>`

#### 8. **Payment Manual** (`resources/views/customer/orders/payment-manual.blade.php`)
- Line 85: `<p class="mb-3">Atas Nama: <strong>LaundryPro</strong></p>`

#### 9. **Dashboard** (`resources/views/customer/dashboard.blade.php`)
- Line 11: Teks welcome

#### 10. **Contact Page** (`resources/views/public/contact.blade.php`)
- Line 22: `<strong>LaundryPro</strong>`

---

## 🖼️ UBAH LOGO

### **Opsi 1: Ganti Icon Font Awesome**

Di file-file yang ada `<i class="fa-solid fa-shirt"></i>`, ganti dengan icon lain:

**Contoh icon lain:**
- `<i class="fa-solid fa-water"></i>` - Tetesan air
- `<i class="fa-solid fa-spray-can"></i>` - Spray
- `<i class="fa-solid fa-hands-bubbles"></i>` - Cuci tangan
- `<i class="fa-solid fa-soap"></i>` - Sabun
- `<i class="fa-solid fa-tshirt"></i>` - Kaos

### **Opsi 2: Upload Logo Gambar**

#### A. Siapkan Logo
- Format: PNG dengan background transparan
- Ukuran: 200x50px (untuk navbar)
- Simpan di: `public/images/logo.png`

#### B. Ubah Code di File

**File: `resources/views/layouts/customer.blade.php`**

Cari:
```html
<i class="fa-solid fa-shirt"></i> LaundryPro
```

Ganti dengan:
```html
<img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 40px;">
```

**File: `resources/views/welcome.blade.php`**

Cari:
```html
<i class="fas fa-layer-group"></i>
<span class="ms-2 text-primary">LaundryPro</span>
```

Ganti dengan:
```html
<img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 50px;">
```

**File: `resources/views/auth/login.blade.php` & `register.blade.php`**

Cari:
```html
<i class="fas fa-layer-group"></i> LaundryPro
```

Ganti dengan:
```html
<img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 60px;">
```

---

## ⚡ QUICK REPLACE (Find & Replace)

Gunakan **Find & Replace** di editor:

### **Find:**
```
LaundryPro
```

### **Replace dengan:**
```
CuciIn
```
(atau nama lain yang Anda inginkan)

### **File yang perlu di-replace:**
- `resources/views/welcome.blade.php`
- `resources/views/layouts/customer.blade.php`
- `resources/views/customer/partials/sidebar.blade.php`
- `resources/views/customer/partials/mobile-header.blade.php`
- `resources/views/auth/login.blade.php`
- `resources/views/auth/register.blade.php`
- `resources/views/customer/orders/invoice.blade.php`
- `resources/views/customer/orders/payment-manual.blade.php`
- `resources/views/customer/dashboard.blade.php`
- `resources/views/public/contact.blade.php`

---

## 🎯 LANGKAH CEPAT (Recommended)

### 1. Ubah `.env`
```env
APP_NAME="CuciIn"
```

### 2. Find & Replace di VS Code
- Tekan `Ctrl + Shift + H`
- Find: `LaundryPro`
- Replace: `CuciIn`
- Klik **Replace All** di folder `resources/views/`

### 3. Upload Logo (Opsional)
- Simpan logo di `public/images/logo.png`
- Ganti icon dengan `<img>` tag

### 4. Clear Cache
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

### 5. Test
- Buka website
- Check semua halaman (landing, login, dashboard)
- Pastikan nama sudah berubah

---

## 📋 CHECKLIST

- [ ] Ubah `APP_NAME` di `.env`
- [ ] Find & Replace "LaundryPro" di semua view files
- [ ] Upload logo baru (jika pakai gambar)
- [ ] Ganti icon/logo di navbar
- [ ] Clear cache
- [ ] Test di browser
- [ ] Check mobile view

---

## 🚨 TIPS

1. **Backup dulu** sebelum replace all!
2. **Test di local** sebelum deploy
3. **Clear browser cache** jika logo tidak berubah
4. **Gunakan logo PNG transparan** untuk hasil terbaik
5. **Pastikan ukuran logo konsisten** di semua halaman

---

**Status:** 📝 Panduan lengkap siap digunakan!

Mau saya bantu replace sekarang atau Anda mau coba sendiri dulu?
