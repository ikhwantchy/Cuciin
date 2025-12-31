# 🎨 Cara Ganti Logo Navbar

## ✅ **Yang Sudah Dibuat:**

1. ✅ Navbar background biru (#005ceb)
2. ✅ Text navbar putih
3. ✅ Button putih dengan hover effect
4. ✅ Tempat untuk logo putih

---

## 📋 **Cara Replace Logo:**

### **Step 1: Siapkan Logo Putih**

1. **Buka logo** yang Anda punya (yang biru)
2. **Edit** jadi warna putih menggunakan:
   - Photoshop
   - Canva
   - Atau online tool: https://www.remove.bg atau https://www.photopea.com

3. **Export** dengan format:
   - **Format:** PNG (dengan background transparan)
   - **Ukuran:** 200x50px atau sesuai kebutuhan
   - **Nama file:** `logo-white.png`

---

### **Step 2: Upload Logo ke Server**

#### **Via File Manager cPanel:**

1. **Login cPanel** → **File Manager**

2. **Navigate ke:** `laravel/public/images/`
   - Jika folder `images` belum ada, buat dulu:
     - Klik **"+ Folder"**
     - Nama: `images`
     - Klik **"Create New Folder"**

3. **Masuk ke folder `images`**

4. **Upload logo:**
   - Klik **"Upload"**
   - Pilih file `logo-white.png`
   - Tunggu upload selesai

5. **Set permission:**
   ```bash
   chmod 644 ~/laravel/public/images/logo-white.png
   ```

---

### **Step 3: Copy ke public_html (Penting!)**

Karena website Anda pakai `public_html`, copy juga ke sana:

```bash
# Buat folder images di public_html (jika belum ada)
mkdir -p ~/public_html/images

# Copy logo
cp ~/laravel/public/images/logo-white.png ~/public_html/images/

# Set permission
chmod 644 ~/public_html/images/logo-white.png
```

---

### **Step 4: Test**

1. **Clear cache:**
   ```bash
   cd ~/laravel
   php artisan view:clear
   php artisan cache:clear
   ```

2. **Hard refresh browser:** Ctrl + Shift + R

3. **Logo putih seharusnya muncul di navbar!** ✅

---

## 🎨 **Adjust Ukuran Logo (Optional):**

Jika logo terlalu besar/kecil, edit file `welcome.blade.php`:

**Cari baris:**
```css
.navbar-brand img {
    height: 40px;  /* Ubah ini untuk adjust tinggi */
    width: auto;
}
```

**Contoh ukuran:**
- **Kecil:** `height: 30px;`
- **Sedang:** `height: 40px;` (default)
- **Besar:** `height: 50px;`

---

## 📁 **Struktur File:**

```
laravel/
└── public/
    └── images/
        └── logo-white.png  ← Logo putih Anda

public_html/
└── images/
    └── logo-white.png  ← Copy logo ke sini juga
```

---

## 🔍 **Troubleshooting:**

### **Logo tidak muncul:**

1. **Cek path file:**
   ```bash
   ls -la ~/laravel/public/images/logo-white.png
   ls -la ~/public_html/images/logo-white.png
   ```

2. **Cek permission:**
   ```bash
   chmod 644 ~/laravel/public/images/logo-white.png
   chmod 644 ~/public_html/images/logo-white.png
   ```

3. **Cek nama file:**
   - Pastikan nama file **persis** `logo-white.png` (huruf kecil semua)
   - Tidak ada spasi

4. **Clear cache & hard refresh:**
   ```bash
   cd ~/laravel
   php artisan view:clear
   ```
   Lalu Ctrl + Shift + R di browser

### **Logo terlalu besar/kecil:**

Edit CSS di `welcome.blade.php` (sudah dijelaskan di atas)

---

## ✅ **Checklist:**

- [ ] Siapkan logo putih (PNG transparan)
- [ ] Upload ke `laravel/public/images/logo-white.png`
- [ ] Copy ke `public_html/images/logo-white.png`
- [ ] Set permission 644
- [ ] Clear cache
- [ ] Hard refresh browser
- [ ] Logo muncul! ✅

---

## 🎯 **Preview Navbar:**

**Setelah replace logo:**
```
┌─────────────────────────────────────────────────────┐
│  [Logo Putih]  Beranda  Layanan  Harga  Kontak     │  ← Background biru #005ceb
│                              Cek Status  Masuk  Daftar │  ← Text putih
└─────────────────────────────────────────────────────┘
```

---

**Selamat! Navbar sudah biru dengan logo putih!** 🎉
