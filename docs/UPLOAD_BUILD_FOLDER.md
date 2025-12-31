# 🚀 Upload Folder Build ke Server - FIX UI Ancur

## ✅ Build Sudah Selesai!

File production sudah di-generate di:
```
c:\Users\ikhwa\Documents\Ikhwan\Metodologi Riset\laundry-system\public\build\
```

Sekarang tinggal upload ke server!

---

## 📤 Cara Upload Folder Build ke cPanel

### **Metode 1: Upload via Zip (RECOMMENDED - Paling Cepat)**

#### **Step 1: Zip Folder Build**

1. **Buka folder:**
   ```
   c:\Users\ikhwa\Documents\Ikhwan\Metodologi Riset\laundry-system\public\
   ```

2. **Right-click folder `build`** → **Send to** → **Compressed (zipped) folder**

3. **Rename** file zip menjadi: `build.zip`

#### **Step 2: Upload ke cPanel**

1. **Login cPanel** → **File Manager**

2. **Navigate ke:** `laravel/public/`

3. **HAPUS folder `build` yang lama** (jika ada):
   - Right-click folder `build` → **Delete**
   - Confirm delete

4. **Upload file `build.zip`:**
   - Klik tombol **"Upload"**
   - Pilih file `build.zip`
   - Tunggu upload selesai

5. **Extract file zip:**
   - Right-click `build.zip` → **Extract**
   - Extract to: `/home/wiwkalmr/laravel/public/`
   - Klik **"Extract File(s)"**

6. **Hapus file zip:**
   - Right-click `build.zip` → **Delete**

#### **Step 3: Set Permission**

Di Terminal cPanel:
```bash
cd ~/laravel/public
chmod -R 755 build
```

#### **Step 4: Clear Cache**

```bash
cd ~/laravel
php artisan view:clear
php artisan cache:clear
php artisan config:clear
```

#### **Step 5: Test!**

1. **Hard refresh browser:** Ctrl + Shift + R
2. **Buka:** https://cuciin.my.id
3. **UI seharusnya sudah normal!** ✅

---

### **Metode 2: Upload Manual (Jika Zip Gagal)**

#### **Step 1: Hapus Folder Build Lama**

Di File Manager cPanel:
1. Navigate ke `laravel/public/`
2. Right-click folder `build` → Delete

#### **Step 2: Buat Folder Build Baru**

1. Klik **"+ Folder"**
2. Nama: `build`
3. Klik **"Create New Folder"**

#### **Step 3: Upload File manifest.json**

1. Masuk ke folder `build`
2. Klik **"Upload"**
3. Upload file: `manifest.json` dari local
   ```
   c:\Users\ikhwa\Documents\Ikhwan\Metodologi Riset\laundry-system\public\build\manifest.json
   ```

#### **Step 4: Buat Folder assets**

1. Di dalam folder `build`, klik **"+ Folder"**
2. Nama: `assets`
3. Klik **"Create New Folder"**

#### **Step 5: Upload Semua File di Folder assets**

1. Masuk ke folder `assets`
2. Klik **"Upload"**
3. Upload SEMUA file dari local:
   ```
   c:\Users\ikhwa\Documents\Ikhwan\Metodologi Riset\laundry-system\public\build\assets\
   ```
   
   File yang perlu di-upload (6 files):
   - `auth-EBrD_ZAj.css`
   - `landing-B7tT59dk.css`
   - `admin-DD-vAb1V.css`
   - `app-CPW4MBpU.css`
   - `customer-Cu-1Ry1e.css`
   - `admin-08NUN50T.js`
   - `app-CAiCLEjY.js`

4. **Tunggu upload selesai**

#### **Step 6: Clear Cache & Test**

```bash
cd ~/laravel
php artisan view:clear
php artisan cache:clear
```

Hard refresh browser: **Ctrl + Shift + R**

---

## 🎯 Struktur Folder yang Benar di Server

```
laravel/
└── public/
    └── build/              ← Folder ini yang baru di-upload
        ├── manifest.json
        └── assets/
            ├── auth-EBrD_ZAj.css
            ├── landing-B7tT59dk.css
            ├── admin-DD-vAb1V.css
            ├── app-CPW4MBpU.css
            ├── customer-Cu-1Ry1e.css
            ├── admin-08NUN50T.js
            └── app-CAiCLEjY.js
```

---

## ✅ Checklist

- [ ] Build assets di local (DONE ✅)
- [ ] Zip folder `build`
- [ ] Upload `build.zip` ke `laravel/public/`
- [ ] Extract zip di server
- [ ] Hapus zip file
- [ ] Set permission 755
- [ ] Clear cache
- [ ] Hard refresh browser
- [ ] UI sudah normal!

---

## 🆘 Troubleshooting

### **Jika UI Masih Ancur:**

1. **Cek apakah folder build ada:**
   ```bash
   ls -la ~/laravel/public/build
   ```

2. **Cek isi folder assets:**
   ```bash
   ls -la ~/laravel/public/build/assets
   ```

3. **Cek permission:**
   ```bash
   chmod -R 755 ~/laravel/public/build
   ```

4. **Clear browser cache:**
   - Chrome: Ctrl + Shift + Delete → Clear browsing data
   - Hard refresh: Ctrl + Shift + R

5. **Cek console error:**
   - F12 → Console tab
   - Lihat ada error 404 untuk file CSS/JS?

---

## 🎉 Setelah Upload

UI seharusnya sudah kembali normal:
- ✅ CSS ter-load
- ✅ Design bagus lagi
- ✅ Responsive
- ✅ Tidak ada field alamat di register
- ✅ Tidak ada dropdown "Daftar Sebagai"

---

**Total waktu: ~5 menit**

**Gunakan Metode 1 (Zip) untuk lebih cepat!** ⚡
