# 🔐 Cara Cek Username & Password cPanel untuk WinSCP

## 📋 Informasi yang Dibutuhkan untuk WinSCP

Untuk connect ke server via WinSCP/FTP, Anda butuh:
1. **Host/Server** - IP atau domain
2. **Username** - Username cPanel
3. **Password** - Password cPanel
4. **Port** - 21 (FTP) atau 22 (SFTP)

---

## 🔍 Cara Cek Username & Password cPanel

### **Metode 1: Cek Email dari Hosting Provider** 📧

Saat pertama kali beli hosting, provider biasanya kirim email berisi:

```
Subject: "Welcome to [Hosting Provider]" atau "cPanel Account Information"

Isi email biasanya seperti ini:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
cPanel Login Information:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Username: cuciin_user (atau username lain)
Password: ********
cPanel URL: https://cuciin.my.id:2083
         atau https://server123.hostingprovider.com:2083

FTP Information:
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
FTP Server: ftp.cuciin.my.id atau IP: 123.45.67.89
FTP Username: cuciin_user (sama dengan cPanel username)
FTP Password: ******** (sama dengan cPanel password)
Port: 21
```

**Cari email dengan keyword:**
- "cPanel"
- "Welcome"
- "Account Information"
- "FTP Details"
- Nama hosting provider Anda

---

### **Metode 2: Login ke Client Area Hosting** 🌐

1. **Login ke website hosting provider** Anda (contoh: Niagahoster, Hostinger, Rumahweb, dll)

2. **Masuk ke Client Area / Member Area**

3. **Cari menu:**
   - "My Services" / "Layanan Saya"
   - "Active Products" / "Produk Aktif"
   - "Hosting Accounts" / "Akun Hosting"

4. **Klik domain Anda** (`cuciin.my.id`)

5. **Cari informasi:**
   - **Username** - biasanya terlihat di halaman detail
   - **Password** - klik "Show Password" atau "Reset Password"

6. **Catat informasi:**
   ```
   Username: [catat disini]
   Password: [catat disini]
   Server/IP: [catat disini]
   ```

---

### **Metode 3: Reset Password cPanel** 🔄

Jika lupa password:

1. **Login ke Client Area** hosting provider

2. **Pilih domain** `cuciin.my.id`

3. **Klik "Reset Password"** atau "Change Password"

4. **Buat password baru** dan catat!

5. **Password baru** bisa langsung digunakan untuk:
   - Login cPanel
   - FTP/SFTP (WinSCP)
   - SSH

---

### **Metode 4: Hubungi Support Hosting** 💬

Jika masih bingung:

1. **Buka Live Chat** atau kirim ticket ke support hosting

2. **Tanyakan:**
   ```
   "Halo, saya ingin connect ke server via FTP/SFTP.
   Bisa tolong berikan informasi:
   - FTP Username
   - FTP Host/Server
   - FTP Port
   
   Domain saya: cuciin.my.id"
   ```

3. **Support akan berikan:**
   - Username (biasanya sama dengan cPanel username)
   - Host/Server (IP atau ftp.cuciin.my.id)
   - Port (21 untuk FTP, 22 untuk SFTP)
   - Cara reset password jika lupa

---

## 🖥️ Setup WinSCP dengan Informasi cPanel

### **Download WinSCP:**
- Link: https://winscp.net/eng/download.php
- Download versi "Installation package"
- Install seperti biasa

### **Konfigurasi WinSCP:**

1. **Buka WinSCP**

2. **Klik "New Site"** atau "New Session"

3. **Isi informasi:**

   **Untuk SFTP (Recommended - Lebih Aman):**
   ```
   File protocol: SFTP
   Host name: cuciin.my.id (atau IP server)
   Port number: 22
   User name: [username cPanel Anda]
   Password: [password cPanel Anda]
   ```

   **Untuk FTP (Alternative):**
   ```
   File protocol: FTP
   Host name: ftp.cuciin.my.id (atau IP server)
   Port number: 21
   User name: [username cPanel Anda]
   Password: [password cPanel Anda]
   ```

4. **Klik "Save"** untuk simpan koneksi

5. **Klik "Login"** untuk connect

---

## 📝 Contoh Informasi Login

### **Contoh 1: Niagahoster**
```
Protocol: SFTP
Host: 123.45.67.89 (IP server)
Port: 22
Username: cuciin123
Password: P@ssw0rd123!
```

### **Contoh 2: Hostinger**
```
Protocol: FTP
Host: ftp.cuciin.my.id
Port: 21
Username: u123456789
Password: MySecurePass123
```

### **Contoh 3: Rumahweb**
```
Protocol: SFTP
Host: server01.rumahweb.com
Port: 22
Username: cuciin_admin
Password: SecureP@ss2024
```

---

## ✅ Cara Test Koneksi

### **Test 1: Ping Server**
```bash
# Di Command Prompt Windows
ping cuciin.my.id
```
Jika berhasil, berarti server online.

### **Test 2: Telnet FTP Port**
```bash
# Di Command Prompt
telnet cuciin.my.id 21
```
Jika connect, berarti FTP port terbuka.

### **Test 3: Login cPanel via Browser**
```
https://cuciin.my.id:2083
atau
https://cuciin.my.id/cpanel
```
Login dengan username & password yang sama.

---

## 🆘 Troubleshooting

### **Error: "Connection refused"**
- ✅ Cek apakah port 21 (FTP) atau 22 (SFTP) dibuka oleh hosting
- ✅ Coba ganti protocol (FTP ↔ SFTP)
- ✅ Hubungi support hosting

### **Error: "Authentication failed"**
- ✅ Cek username & password (case-sensitive!)
- ✅ Reset password di Client Area
- ✅ Pastikan akun tidak suspended

### **Error: "Host not found"**
- ✅ Cek ejaan domain/IP
- ✅ Coba pakai IP server langsung
- ✅ Cek DNS sudah propagate

---

## 📊 Informasi Umum Hosting Indonesia

| Provider | Format Username | FTP Host | Port |
|----------|----------------|----------|------|
| Niagahoster | `namauser` | IP Server | 21/22 |
| Hostinger | `u12345678` | `ftp.domain.com` | 21 |
| Rumahweb | `domain_user` | `server.rumahweb.com` | 21/22 |
| IDCloudHost | `idch_user` | IP Server | 21/22 |
| Dewaweb | `dewa_user` | `ftp.domain.com` | 21/22 |

---

## 🔒 Tips Keamanan

1. **Gunakan SFTP** (port 22) daripada FTP (port 21) - lebih aman!
2. **Jangan share** username & password ke orang lain
3. **Gunakan password yang kuat** (min 12 karakter, kombinasi huruf besar/kecil/angka/simbol)
4. **Save password** di WinSCP dengan master password
5. **Logout** setelah selesai upload

---

## 📞 Kontak Support Hosting Populer

### **Niagahoster:**
- Live Chat: https://www.niagahoster.co.id
- WhatsApp: 0804-1-808-888

### **Hostinger:**
- Live Chat: https://www.hostinger.co.id
- Email: support@hostinger.com

### **Rumahweb:**
- Live Chat: https://www.rumahweb.com
- Phone: (0274) 5305505

### **IDCloudHost:**
- Live Chat: https://idcloudhost.com
- WhatsApp: 0821-1177-1121

---

## ✅ Checklist Sebelum Connect WinSCP

- [ ] Sudah punya username cPanel
- [ ] Sudah punya password cPanel
- [ ] Sudah tahu host/server (domain atau IP)
- [ ] Sudah install WinSCP
- [ ] Sudah test login cPanel via browser
- [ ] Sudah pilih protocol (FTP atau SFTP)

---

## 🎯 Next Steps Setelah Connect

1. **Navigate ke folder:** `public_html` atau `domains/cuciin.my.id/public_html`
2. **Upload file** yang sudah diubah (lihat `FILES_TO_UPLOAD.md`)
3. **Overwrite** file yang sudah ada
4. **Jalankan migration** via Terminal cPanel
5. **Clear cache** dan test!

---

**Need more help?** Hubungi support hosting Anda, mereka pasti bisa bantu! 💪
