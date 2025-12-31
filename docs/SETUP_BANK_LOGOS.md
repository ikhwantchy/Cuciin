# 🏦 SETUP BANK LOGOS - STEP BY STEP

**Date**: 2025-12-04  
**Status**: ⚠️ **ACTION REQUIRED**

---

## ❌ **MASALAH**

Logo bank dari Imgur **tidak muncul** (blocked/tidak bisa diakses)

---

## ✅ **SOLUSI**

Gunakan **logo lokal** yang sudah di-generate!

---

## 📋 **STEP-BY-STEP INSTRUCTIONS**

### **STEP 1: Create Folder**

Buat folder untuk menyimpan logo:

```bash
# Via File Explorer
1. Buka: c:/Users/ikhwa/Documents/Ikhwan/Metodologi Riset/laundry-system/public/
2. Buat folder baru: images
3. Di dalam images, buat folder: banks
```

**Path final**: `public/images/banks/`

---

### **STEP 2: Copy Logo Files**

Copy 5 logo yang sudah di-generate ke folder `public/images/banks/`:

**Source** (logo yang sudah di-generate):
```
C:/Users/ikhwa/.gemini/antigravity/brain/4059977f-01ba-4adb-943c-c5b570ce786e/
├── bca_logo_1764837326482.png
├── bni_logo_1764837344027.png
├── bri_logo_1764837359519.png
├── mandiri_logo_1764837386676.png
└── permata_logo_1764837408270.png
```

**Destination** (rename saat copy):
```
public/images/banks/
├── bca.png
├── bni.png
├── bri.png
├── mandiri.png
└── permata.png
```

**Cara Copy**:
1. Buka folder source di File Explorer
2. Copy file `bca_logo_1764837326482.png`
3. Paste ke `public/images/banks/`
4. Rename jadi `bca.png`
5. Ulangi untuk 4 logo lainnya

---

### **STEP 3: Update Code**

Setelah logo di-copy, update code untuk gunakan logo lokal.

**File**: `resources/views/customer/orders/show.blade.php`

**Find** (around line 300-327):
```php
$banks = [
    'bca' => [
        'name' => 'Bank BCA', 
        'color' => '#0066AE',
        'logo' => 'https://i.imgur.com/QhZBfMl.png'
    ],
    'bni' => [
        'name' => 'Bank BNI', 
        'color' => '#F47920',
        'logo' => 'https://i.imgur.com/5mKUXq7.png'
    ],
    // ... dst
];
```

**Replace with**:
```php
$banks = [
    'bca' => [
        'name' => 'Bank BCA', 
        'color' => '#0066AE',
        'logo' => asset('images/banks/bca.png')
    ],
    'bni' => [
        'name' => 'Bank BNI', 
        'color' => '#F47920',
        'logo' => asset('images/banks/bni.png')
    ],
    'bri' => [
        'name' => 'Bank BRI', 
        'color' => '#003D79',
        'logo' => asset('images/banks/bri.png')
    ],
    'mandiri' => [
        'name' => 'Bank Mandiri', 
        'color' => '#003D79',
        'logo' => asset('images/banks/mandiri.png')
    ],
    'permata' => [
        'name' => 'Bank Permata', 
        'color' => '#00A651',
        'logo' => asset('images/banks/permata.png')
    ],
];
```

---

### **STEP 4: Test**

1. Refresh browser: `Ctrl + F5`
2. Buka order detail
3. Klik tab "Virtual Account"
4. Logo bank sekarang muncul! ✅

---

## 📁 **FINAL STRUCTURE**

```
laundry-system/
├── public/
│   └── images/
│       └── banks/
│           ├── bca.png      ← Logo BCA
│           ├── bni.png      ← Logo BNI
│           ├── bri.png      ← Logo BRI
│           ├── mandiri.png  ← Logo Mandiri
│           └── permata.png  ← Logo Permata
└── resources/
    └── views/
        └── customer/
            └── orders/
                └── show.blade.php  ← Update code here
```

---

## 🎯 **QUICK CHECKLIST**

- [ ] Create folder `public/images/banks/`
- [ ] Copy `bca_logo_*.png` → `public/images/banks/bca.png`
- [ ] Copy `bni_logo_*.png` → `public/images/banks/bni.png`
- [ ] Copy `bri_logo_*.png` → `public/images/banks/bri.png`
- [ ] Copy `mandiri_logo_*.png` → `public/images/banks/mandiri.png`
- [ ] Copy `permata_logo_*.png` → `public/images/banks/permata.png`
- [ ] Update code di `show.blade.php`
- [ ] Refresh browser
- [ ] Test - logo muncul!

---

## 💡 **TIPS**

### **Jika Logo Masih Tidak Muncul**:

1. **Check path**:
   ```
   http://127.0.0.1:8000/images/banks/bca.png
   ```
   Buka URL ini di browser, logo harus muncul

2. **Check file exists**:
   ```
   public/images/banks/bca.png
   ```
   File harus ada

3. **Check permissions**:
   File harus readable

4. **Clear cache**:
   ```
   Ctrl + Shift + Delete (browser)
   ```

---

## ✅ **EXPECTED RESULT**

Setelah selesai, logo bank akan muncul seperti ini:

```
[Radio] [BCA Logo] Bank BCA
                   Virtual Account

[Radio] [BNI Logo] Bank BNI
                   Virtual Account

[Radio] [BRI Logo] Bank BRI
                   Virtual Account
```

---

**Follow steps di atas, logo akan muncul!** 🚀
