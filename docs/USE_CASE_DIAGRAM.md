# USE CASE DIAGRAM - SISTEM MANAJEMEN LAUNDRY CUCIIN

##   AKTOR
1. **Admin/Kasir** - Pengelola sistem laundry
2. **Customer** - Pelanggan laundry
3. **Employee** - Karyawan laundry

---

## 🎯 USE CASE

### **ADMIN/KASIR**

#### Autentikasi
* Login
* Logout

#### Manajemen Pelanggan
* Melihat daftar pelanggan
* Menambah pelanggan baru
* Mengubah data pelanggan
* Menghapus pelanggan

#### Manajemen Layanan
* Melihat daftar layanan
* Menambah layanan baru
* Mengubah layanan & harga
* Menghapus layanan
* Toggle status layanan (Active/Inactive)

#### Manajemen Order
* Membuat order baru (walk-in)
* Melihat daftar order
* Melihat detail order
* Input berat aktual & hitung harga
* Mengubah status order
* Menambah/hapus item order
* Membatalkan order

#### Manajemen Pembayaran
* Proses pembayaran Cash (dengan kembalian)
* Proses pembayaran QRIS (auto-verify)
* Verifikasi pembayaran Transfer
* Mengubah status pembayaran

#### Laporan
* Melihat dashboard
* Laporan harian
* Laporan closing kasir
* Laporan bulanan
* Export laporan (PDF/Excel)

#### Manajemen Konten
* Mengelola banner homepage
* Mengelola voucher/promo
* Mengelola slider auth page

#### Manajemen Karyawan
* Melihat daftar karyawan
* Menambah karyawan
* Mengubah data karyawan
* Menghapus karyawan

#### Live Chat
* Menerima chat dari customer
* Membalas chat customer

---

### **CUSTOMER**

#### Autentikasi
* Register akun
* Login
* Logout
* Lupa password

#### Informasi Layanan
* Melihat homepage
* Cek daftar layanan & harga
* Melihat detail layanan
* Melihat promo/voucher

#### Manajemen Alamat
* Melihat daftar alamat
* Tambah alamat baru (dengan map)
* Ubah alamat
* Hapus alamat
* Set alamat default

#### Membuat Order
* Buat order baru
* Pilih layanan & quantity
* Pilih alamat pickup
* Pilih tanggal & waktu pickup
* Apply voucher
* Melihat daftar order
* Melihat detail order
* Track status order
* Membatalkan order

#### Pembayaran
* Bayar dengan QRIS
* Bayar dengan Virtual Account
* Bayar dengan Transfer Manual
* Bayar Cash on Delivery (COD)
* Cek status pembayaran
* Download invoice

#### Profil & Akun
* Melihat profil
* Mengubah profil
* Mengubah password
* Melihat riwayat order

#### Loyalty & Voucher
* Melihat poin loyalty
* Tukar poin dengan voucher
* Melihat voucher saya

#### Live Chat
* Chat dengan admin
* Kirim pesan & attachment

---

### **EMPLOYEE**

#### Autentikasi
* Login
* Logout

#### Manajemen Order
* Melihat order hari ini
* Melihat detail order
* Update status proses cucian
* Tandai order selesai

#### Dashboard
* Melihat dashboard employee

---

## 📊 DIAGRAM

```
                    ┌─────────────────┐
                    │  SISTEM CUCIIN  │
                    └────────┬────────┘
                             │
        ┌────────────────────┼────────────────────┐
        │                    │                    │
   ┌────▼────┐         ┌─────▼─────┐       ┌─────▼─────┐
   │  ADMIN  │         │ CUSTOMER  │       │ EMPLOYEE  │
   └─────────┘         └───────────┘       └───────────┘
        │                    │                    │
        ├─ Kelola Customer   ├─ Register          ├─ Lihat Order
        ├─ Kelola Layanan    ├─ Cek Layanan       ├─ Update Status
        ├─ Kelola Order      ├─ Tambah Alamat     └─ Selesaikan
        ├─ Kelola Payment    ├─ Buat Order
        ├─ Lihat Report      ├─ Bayar Order
        ├─ Kelola Konten     ├─ Track Order
        ├─ Kelola Karyawan   └─ Live Chat
        └─ Live Chat
```

---

## 📝 FITUR UTAMA

### **Payment Methods**
- Cash (dengan kalkulasi kembalian otomatis)
- QRIS (Midtrans - auto verification)
- Virtual Account (BCA, Mandiri, BNI)
- Transfer Manual (dengan upload bukti)
- Cash on Delivery

### **Real-time Features**
- Live chat support
- Order status tracking
- Payment auto-verification
- Push notifications

### **Business Intelligence**
- Dashboard analytics
- Daily/Monthly reports
- Revenue tracking
- Closing cashier report

### **Mobile-Friendly**
- Responsive design
- Map integration (Leaflet/OpenStreetMap)
- Touch-optimized interface

---

**Total Use Cases:**
- Admin: 36 use cases
- Customer: 38 use cases  
- Employee: 7 use cases
- **TOTAL: 81 use cases**

---

*Dokumentasi Sistem Cuciin - Laundry Management System*
*Last Updated: 10 Desember 2025*
