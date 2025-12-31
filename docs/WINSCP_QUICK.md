# ⚡ WinSCP Quick Setup - Panduan Kilat

## 🔍 Cara Cepat Cek Username & Password

### **Metode Tercepat:**

1. **Cek Email** dari hosting provider
   - Cari email dengan subject: "cPanel" atau "Welcome"
   - Biasanya ada info lengkap username & password

2. **Login ke Client Area** hosting
   - Masuk ke website hosting provider Anda
   - Pilih domain `cuciin.my.id`
   - Lihat detail akun atau reset password

3. **Hubungi Support** (paling mudah!)
   - Buka Live Chat hosting
   - Tanya: "Minta info FTP untuk domain cuciin.my.id"
   - Mereka akan kasih username, host, dan cara reset password

---

## 🖥️ Setup WinSCP (3 Langkah)

### **1. Download & Install**
- Download: https://winscp.net/eng/download.php
- Install seperti biasa

### **2. Konfigurasi Koneksi**

**Buka WinSCP → New Site → Isi:**

```
File protocol: SFTP (lebih aman) atau FTP
Host name: cuciin.my.id (atau IP server dari hosting)
Port number: 22 (SFTP) atau 21 (FTP)
User name: [username cPanel Anda]
Password: [password cPanel Anda]
```

**Klik "Save" → Beri nama: "Cuciin Production"**

### **3. Login & Upload**

- Klik "Login"
- Navigate ke: `public_html/`
- Drag & drop file yang mau di-upload
- Klik "Yes" untuk overwrite

---

## 📝 Contoh Konfigurasi

### **SFTP (Recommended):**
```
Protocol: SFTP
Host: cuciin.my.id
Port: 22
Username: cuciin_user
Password: ********
```

### **FTP (Alternative):**
```
Protocol: FTP
Host: ftp.cuciin.my.id
Port: 21
Username: cuciin_user
Password: ********
```

---

## 🆘 Jika Lupa Password

1. **Login ke Client Area** hosting
2. **Pilih domain** cuciin.my.id
3. **Klik "Reset Password"** atau "Change Password"
4. **Buat password baru** → Catat!
5. **Gunakan password baru** untuk WinSCP

---

## ✅ Test Koneksi

**Sebelum pakai WinSCP, test dulu:**

1. **Login cPanel via browser:**
   ```
   https://cuciin.my.id:2083
   atau
   https://cuciin.my.id/cpanel
   ```

2. **Pakai username & password yang sama** untuk WinSCP

3. **Jika bisa login cPanel** = bisa pakai WinSCP!

---

## 📞 Kontak Support Hosting

**Jika masih bingung, hubungi support:**

- **Niagahoster:** WhatsApp 0804-1-808-888
- **Hostinger:** Live Chat di hostinger.co.id
- **Rumahweb:** Phone (0274) 5305505
- **IDCloudHost:** WhatsApp 0821-1177-1121

**Tanya:**
> "Halo, saya mau connect via FTP untuk domain cuciin.my.id. 
> Bisa tolong kasih info username, host, dan port?"

---

## 🎯 Setelah Connect

1. **Navigate ke:** `public_html/`
2. **Upload 6 file** (lihat `FILES_TO_UPLOAD.md`)
3. **Overwrite semua**
4. **Jalankan migration** di Terminal cPanel
5. **Done!**

---

**Total waktu setup: ~5 menit** ⚡

**Panduan lengkap:** Buka `WINSCP_SETUP_GUIDE.md`
