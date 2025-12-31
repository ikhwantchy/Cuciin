# 🆘 FIX: Access Denied di WinSCP

## ❌ Error yang Anda Alami:
```
Connecting to ftp.cuciin.my.id ...
Access denied.
```

---

## 🔧 Solusi (Coba Satu per Satu):

### **Solusi 1: Ganti Protocol dari FTP ke SFTP** ⚡ (PALING SERING BERHASIL!)

**Masalah:** Banyak hosting modern **menonaktifkan FTP** dan hanya support **SFTP**

**Cara Fix:**

1. **Buka WinSCP** → Klik site yang error → Klik **"Edit"**

2. **Ubah konfigurasi:**
   ```
   File protocol: SFTP (bukan FTP!)
   Host name: cuciin.my.id (atau IP server)
   Port number: 22 (bukan 21!)
   User name: [username cPanel Anda]
   Password: [password cPanel Anda]
   ```

3. **Klik "Save"** → **Klik "Login"**

**Kenapa SFTP?**
- ✅ Lebih aman (encrypted)
- ✅ Hampir semua hosting support
- ✅ Port 22 jarang diblokir

---

### **Solusi 2: Cek Username & Password** 🔐

**Masalah:** Username atau password salah

**Cara Fix:**

1. **Test login cPanel dulu** di browser:
   ```
   https://cuciin.my.id:2083
   atau
   https://cuciin.my.id/cpanel
   ```

2. **Gunakan username & password yang SAMA PERSIS** untuk WinSCP

3. **Perhatian:**
   - Username & password **case-sensitive** (huruf besar/kecil beda!)
   - Jangan ada spasi di awal/akhir
   - Copy-paste dari email/client area untuk menghindari typo

4. **Jika lupa password:**
   - Login ke **Client Area** hosting
   - Pilih domain **cuciin.my.id**
   - Klik **"Reset Password"** atau **"Change Password"**
   - Buat password baru → Catat!
   - Gunakan password baru di WinSCP

---

### **Solusi 3: Gunakan IP Server (Bukan Domain)** 🌐

**Masalah:** DNS belum propagate atau domain belum pointing

**Cara Fix:**

1. **Cari IP server** dari:
   - Email welcome dari hosting
   - Client Area hosting
   - Atau tanya support

2. **Ganti Host di WinSCP:**
   ```
   Dari: ftp.cuciin.my.id
   Ke: 123.45.67.89 (IP server Anda)
   ```

3. **Contoh:**
   ```
   File protocol: SFTP
   Host name: 103.127.132.123 (contoh IP)
   Port: 22
   Username: wiwkalmr
   Password: ********
   ```

---

### **Solusi 4: Cek Apakah FTP/SFTP Diaktifkan** ⚙️

**Masalah:** FTP/SFTP dinonaktifkan oleh hosting

**Cara Fix:**

1. **Login ke cPanel**

2. **Cari menu "FTP Accounts"** atau "SSH Access"

3. **Pastikan:**
   - ✅ FTP Account sudah dibuat
   - ✅ SSH Access enabled (untuk SFTP)

4. **Jika tidak ada:**
   - Buat FTP Account baru
   - Atau hubungi support untuk enable SSH

---

### **Solusi 5: Gunakan Passive Mode (Untuk FTP)** 📡

**Masalah:** Firewall blokir active mode FTP

**Cara Fix:**

1. **Di WinSCP** → Edit site → Klik **"Advanced"**

2. **Pilih "Connection"** di sidebar kiri

3. **Centang "Passive mode"**

4. **Klik "OK"** → **Login lagi**

---

### **Solusi 6: Cek Port yang Benar** 🔌

**Pastikan port sesuai protocol:**

| Protocol | Port | Keterangan |
|----------|------|------------|
| **FTP** | 21 | Standard FTP |
| **SFTP** | 22 | SSH/SFTP (Recommended!) |
| **FTPS** | 990 | FTP over SSL |

**Jika pakai SFTP, HARUS port 22!**
**Jika pakai FTP, HARUS port 21!**

---

### **Solusi 7: Hubungi Support Hosting** 💬 (PALING MUDAH!)

**Jika semua solusi di atas gagal:**

1. **Buka Live Chat** atau kirim ticket ke support hosting

2. **Tanya:**
   ```
   "Halo, saya tidak bisa connect via FTP/SFTP ke domain cuciin.my.id.
   Error: Access denied
   
   Bisa tolong:
   1. Cek apakah FTP/SFTP sudah enabled?
   2. Berikan info yang benar untuk connect:
      - Protocol (FTP/SFTP)
      - Host/Server
      - Port
      - Username
   3. Reset password FTP saya
   
   Terima kasih!"
   ```

3. **Support akan:**
   - ✅ Cek konfigurasi server
   - ✅ Enable FTP/SFTP jika perlu
   - ✅ Kasih info yang benar
   - ✅ Reset password

---

## ✅ Konfigurasi yang Benar (Contoh)

### **Untuk SFTP (Recommended):**
```
File protocol: SFTP
Host name: cuciin.my.id (atau IP: 103.127.132.123)
Port number: 22
User name: wiwkalmr (atau username cPanel Anda)
Password: [password cPanel yang benar]

Advanced Settings:
- Passive mode: OFF (tidak perlu untuk SFTP)
```

### **Untuk FTP (Alternative):**
```
File protocol: FTP
Host name: ftp.cuciin.my.id (atau IP server)
Port number: 21
User name: wiwkalmr
Password: [password cPanel yang benar]

Advanced Settings:
- Passive mode: ON (centang!)
```

---

## 🧪 Test Step-by-Step

### **Test 1: Cek Koneksi ke Server**
```bash
# Di Command Prompt Windows
ping cuciin.my.id
```
Jika reply, berarti server online.

### **Test 2: Cek Port SFTP (22)**
```bash
# Di Command Prompt
telnet cuciin.my.id 22
```
Jika connect, berarti port 22 terbuka.

### **Test 3: Login cPanel**
```
https://cuciin.my.id:2083
```
Jika bisa login, berarti username & password benar.

---

## 🎯 Rekomendasi Saya

**Coba dalam urutan ini:**

1. ✅ **Ganti ke SFTP** (port 22) - ini paling sering berhasil!
2. ✅ **Reset password** di Client Area
3. ✅ **Gunakan IP server** bukan domain
4. ✅ **Hubungi support** jika masih gagal

---

## 📞 Kontak Support Hosting

Jika masih error, hubungi support:

- **Niagahoster:** WhatsApp 0804-1-808-888
- **Hostinger:** Live Chat di hostinger.co.id
- **Rumahweb:** (0274) 5305505
- **IDCloudHost:** WhatsApp 0821-1177-1121

**Mereka pasti bisa bantu fix masalah ini!** 💪

---

## 🔄 Alternative: Pakai File Manager cPanel

**Jika WinSCP tetap tidak bisa:**

1. **Login cPanel** via browser
2. **Buka "File Manager"**
3. **Upload file** langsung via browser
4. **Lebih lambat, tapi pasti berhasil!**

Lihat panduan: `DEPLOYMENT_GUIDE.md` → Metode 1

---

**Coba solusi di atas dan kasih tau hasilnya!** 🚀
