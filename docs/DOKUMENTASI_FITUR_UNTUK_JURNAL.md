# DOKUMENTASI FITUR SISTEM INFORMASI LAUNDRY
**Untuk Jurnal/Proposal Skripsi - Metodologi Riset**

---

## BAB III - HASIL DAN PEMBAHASAN
### 3.1 Fitur-Fitur Sistem

Sistem Informasi Laundry "Cuciin" yang dikembangkan memiliki berbagai fitur yang dirancang untuk meningkatkan efisiensi operasional dan memberikan pengalaman pengguna yang optimal. Berikut adalah penjelasan detail dari setiap fitur:

---

## A. FITUR UNTUK CUSTOMER (Pelanggan)

### 1. **Sistem Pemesanan Online**
Pelanggan dapat melakukan pemesanan layanan laundry secara online melalui aplikasi web tanpa harus datang langsung ke outlet.

**Cara Kerja:**
- Customer login ke akun mereka
- Memilih jenis layanan (Cuci Kering, Cuci Setrika, Setrika, dll)
- Memilih alamat penjemputan
- Menentukan jadwal penjemputan
- Sistem otomatis membuat order dengan status "Diterima"

**Keunggulan:**
- Hemat waktu pelanggan
- Dapat dilakukan 24/7
- Tidak perlu antri di outlet
- Riwayat pesanan tersimpan otomatis

---

### 2. **Sistem Tracking Pesanan Real-Time**
Fitur ini memungkinkan pelanggan untuk melacak status pesanan mereka secara real-time dari awal hingga selesai.

**Tahapan Status yang Dapat Dilacak:**
1. **Diterima** - Pesanan telah diterima sistem
2. **Dalam Pengerjaan** - Pakaian sedang dicuci/diproses
3. **Siap Diambil/Diantar** - Pakaian sudah selesai
4. **Dalam Pengantaran** - Sedang dalam perjalanan pengantaran
5. **Selesai** - Pesanan telah diterima pelanggan

**Implementasi Teknis:**
- Menggunakan timeline visual yang interaktif
- Update status secara otomatis berdasarkan aksi admin
- Notifikasi real-time setiap perubahan status
- Dapat diakses melalui halaman "Lacak Pesanan"

**Manfaat:**
- Transparansi proses untuk pelanggan
- Mengurangi pertanyaan "Pesanan saya sudah sampai mana?"
- Meningkatkan kepercayaan pelanggan
- Customer dapat mempersiapkan diri saat pesanan akan diantar

---

### 3. **Multi-Channel Payment Gateway**
Sistem pembayaran yang terintegrasi dengan berbagai metode pembayaran digital.

**Metode Pembayaran yang Tersedia:**

a) **QRIS (Quick Response Code Indonesian Standard)**
   - Scan QR Code dengan e-wallet apapun
   - Support: GoPay, OVO, Dana, ShopeePay, LinkAja, dll
   - Verifikasi otomatis real-time
   - Paling cepat dan praktis

b) **Virtual Account (VA)**
   - Transfer bank via VA
   - Support: BCA, BNI, BRI, Mandiri, Permata
   - Nomor VA unik per transaksi
   - Auto-verify setelah transfer

c) **Midtrans Snap (All-in-One)**
   - Halaman pembayaran lengkap
   - Support kartu kredit/debit
   - Cicilan 0% (untuk bank tertentu)
   - Semua metode dalam 1 halaman

d) **Cash on Delivery (COD)**
   - Bayar tunai saat pengantaran/pengambilan
   - Untuk pelanggan yang prefer cash
   - Konfirmasi manual oleh admin

**Keamanan:**
- Integrasi dengan Midtrans (Payment Gateway tersertifikasi PCI-DSS)
- Enkripsi SSL/TLS
- Tidak menyimpan data kartu kredit
- Webhook untuk verifikasi otomatis

---

### 4. **Dashboard Pelanggan**
Interface yang menampilkan ringkasan informasi penting untuk pelanggan.

**Informasi yang Ditampilkan:**
- **Statistik Pesanan:**
  - Total pesanan
  - Pesanan aktif (sedang diproses)
  - Pesanan selesai
  
- **Riwayat Pesanan Terbaru:**
  - 5 pesanan terakhir
  - Status real-time
  - Total pembayaran
  - Tanggal pemesanan

- **Loyalty Points** (jika aktif):
  - Poin yang dimiliki
  - Voucher yang tersedia

**Manfaat:**
- Informasi terpusat dalam satu halaman
- Mudah diakses dan dipahami
- Responsive untuk mobile device

---

### 5. **Manajemen Alamat dengan Peta Interaktif**
Fitur untuk menyimpan dan mengelola alamat penjemputan/pengantaran.

**Fitur:**
- Tambah alamat baru dengan pin lokasi di peta
- Edit alamat yang sudah ada
- Hapus alamat yang tidak digunakan
- Set alamat default
- Integrasi dengan Leaflet/OpenStreetMap
- Auto-fill detail alamat berdasarkan koordinat

**Keunggulan:**
- Akurasi lokasi tinggi
- Kurir tidak tersesat
- Hemat waktu input alamat
- Support multiple address

---

## B. FITUR UNTUK ADMIN

### 6. **Dashboard Admin Komprehensif**
Pusat kontrol untuk monitoring seluruh operasional laundry.

**Statistik Real-Time:**
- **Pesanan Masuk Hari Ini** - Jumlah order baru
- **Sedang Dikerjakan** - Order yang dalam proses
- **Batal** - Order yang dibatalkan
- **Selesai** - Order yang sudah complete

**Tabel Pesanan Terbaru:**
Menampilkan informasi:
- Kode Pesanan (ORD-XXXXXXX)
- Nama Pelanggan
- Kasir/Karyawan yang handle
- Status Pesanan (badge berwarna)
- Status Pembayaran (badge berwarna)
- Total Tagihan
- Tanggal
- Aksi (lihat detail)

**Visualisasi Data:**
- Grafik pendapatan harian/mingguan
- Grafik jumlah pesanan
- Top 5 layanan terlaris
- Top 5 pelanggan loyal

---

### 7. **Sistem Penimbangan Otomatis**
Fitur untuk menghitung harga berdasarkan berat aktual pakaian.

**Alur Kerja:**
1. Admin/Kasir menimbang pakaian yang dijemput
2. Input berat aktual ke sistem
3. Sistem otomatis menghitung:
   - Subtotal (berat × harga per kg)
   - Biaya admin (jika ada)
   - Biaya antar (jika ada)
   - Diskon (jika ada)
   - **Total Akhir**

4. **Auto-Update Status:**
   - Status pesanan → "Dalam Pengerjaan"
   - Status pembayaran → "Belum Dibayar"

5. Customer menerima notifikasi untuk melakukan pembayaran

**Keunggulan:**
- Harga transparan dan akurat
- Tidak ada dispute harga
- Otomatis, mengurangi human error
- Customer langsung tahu total yang harus dibayar

---

### 8. **Manajemen Pesanan Multi-Source**
Sistem dapat menangani pesanan dari berbagai sumber dengan perlakuan yang berbeda.

**Jenis Pesanan:**

a) **Pesanan Online (Customer Order)**
   - Dibuat oleh customer via aplikasi
   - Pembayaran via Midtrans (QRIS/VA/Snap)
   - Auto-verify payment
   - Dropdown metode pembayaran **HIDDEN** di admin
   - Info: "Customer akan memilih metode pembayaran sendiri"

b) **Pesanan Offline (Walk-in/Admin Order)**
   - Dibuat oleh admin untuk customer walk-in
   - Pembayaran bisa cash atau QRIS offline
   - Manual verify payment
   - Dropdown metode pembayaran **VISIBLE** di admin
   - Admin pilih: Cash atau QRIS

**Deteksi Otomatis:**
```php
// Sistem otomatis deteksi berdasarkan:
$isOnlineOrder = $order->customer && !$order->employee_id;
```

**Manfaat:**
- Fleksibel untuk berbagai skenario
- UI yang sesuai dengan konteks
- Menghindari kebingungan admin
- Proses lebih efisien

---

### 9. **Sistem Update Status Otomatis**
Fitur yang secara otomatis mengupdate status pesanan berdasarkan aksi yang dilakukan.

**Aturan Auto-Update:**

| Aksi | Status Lama | Status Baru | Payment Status |
|------|-------------|-------------|----------------|
| Order dibuat | - | Diterima | Belum Dihitung |
| Ditimbang | Diterima | Dalam Pengerjaan | Belum Dibayar |
| Customer bayar | Dalam Pengerjaan | Dalam Pengerjaan | Lunas |
| Selesai cuci | Dalam Pengerjaan | Siap Diambil/Diantar | Lunas |
| Mulai kirim | Siap Diambil/Diantar | Dalam Pengantaran | Lunas |
| Diterima customer | Dalam Pengantaran | Selesai | Lunas |

**Keunggulan:**
- Mengurangi human error
- Konsistensi alur proses
- Lebih cepat (1 klik auto-update)
- Admin tidak perlu manual pilih status
- Tracking lebih akurat

**Implementasi:**
```php
// Contoh: Setelah penimbangan
$order->update([
    'status' => 'dalam_pengerjaan',  // Auto!
    'payment_status' => 'belum_dibayar',  // Auto!
]);
```

---

### 10. **Manajemen Karyawan**
Fitur untuk mengelola data karyawan dan hak akses mereka.

**Fitur:**
- Tambah/Edit/Hapus karyawan
- Set role (Admin, Kasir, Kurir, Pencuci)
- Track performa karyawan
- Riwayat pesanan yang ditangani
- Laporan produktivitas

---

### 11. **Sistem Laporan Komprehensif**
Fitur untuk menghasilkan berbagai jenis laporan bisnis.

**Jenis Laporan:**

a) **Laporan Pendapatan**
   - Harian, Mingguan, Bulanan, Custom
   - Filter by: Tanggal, Layanan, Karyawan
   - Total revenue, Average order value
   - Grafik trend pendapatan

b) **Laporan Pesanan**
   - Breakdown by status
   - Breakdown by payment status
   - Breakdown by layanan
   - Export to CSV/Excel

c) **Laporan Pelanggan**
   - Top customers by spending
   - New customers
   - Customer retention rate
   - Repeat order rate

**Export:**
- Format CSV (Excel-compatible)
- UTF-8 BOM untuk karakter Indonesia
- Semua data terfilter

---

### 12. **Content Management System (CMS)**
Fitur untuk mengelola konten dinamis di aplikasi.

**Yang Dapat Dikelola:**

a) **Banner Promo**
   - Upload gambar promo
   - Set tanggal aktif/expired
   - Urutan tampilan
   - Status aktif/nonaktif

b) **Auth Slider**
   - Konten di halaman login/register
   - Judul, deskripsi, icon
   - Rotasi otomatis
   - Responsive design

c) **Layanan**
   - Nama layanan
   - Harga per kg/pcs
   - Deskripsi
   - Estimasi waktu
   - Status aktif/nonaktif

**Keunggulan:**
- Admin bisa update konten tanpa coding
- Promo dapat diatur sesuai kebutuhan
- Fleksibel dan mudah digunakan

---

### 13. **Live Chat dengan Customer**
Fitur komunikasi real-time antara admin dan customer.

**Fitur:**
- Chat real-time (WebSocket/Polling)
- Notifikasi pesan baru
- Riwayat percakapan
- Status online/offline
- Multi-customer support

**Use Case:**
- Customer tanya status pesanan
- Komplain atau feedback
- Pertanyaan seputar layanan
- Koordinasi penjemputan/pengantaran

---

### 14. **Push Notification System**
Sistem untuk mengirim notifikasi ke customer.

**Jenis Notifikasi:**
- Pesanan diterima
- Pesanan sudah ditimbang, silakan bayar
- Pembayaran berhasil
- Cucian sedang diproses
- Cucian sudah selesai
- Pesanan sedang diantar
- Pesanan selesai

**Channel:**
- In-app notification
- Email notification
- WhatsApp (jika terintegrasi)
- Push notification (PWA)

---

## C. FITUR UMUM SISTEM

### 15. **Multi-Role Authentication**
Sistem autentikasi dengan pembagian hak akses.

**Role yang Tersedia:**
1. **Super Admin** - Full access
2. **Admin** - Manage orders, customers, reports
3. **Kasir** - Handle orders, payments
4. **Kurir** - View delivery orders
5. **Customer** - Place orders, track, pay

**Keamanan:**
- Password hashing (bcrypt)
- Session management
- CSRF protection
- Role-based access control (RBAC)

---

### 16. **Responsive Design**
Aplikasi dapat diakses dengan baik di berbagai perangkat.

**Support:**
- Desktop (1920px+)
- Laptop (1366px - 1920px)
- Tablet (768px - 1024px)
- Mobile (320px - 767px)

**Teknologi:**
- Bootstrap 5
- Custom CSS
- Flexbox & Grid
- Mobile-first approach

---

### 17. **Database Optimization**
Struktur database yang efisien dan teroptimasi.

**Fitur:**
- Indexing untuk query cepat
- Foreign key constraints
- Soft delete untuk data history
- Timestamp tracking
- Relasi yang normalized

**Tabel Utama:**
- users
- customers
- employees
- orders
- order_items
- payments
- services
- notifications
- chat_messages

---

## D. KEUNGGULAN SISTEM

### 1. **Otomasi Tinggi**
- Auto-update status
- Auto-calculate pricing
- Auto-verify payment (Midtrans)
- Auto-send notifications

### 2. **User Experience Optimal**
- Interface modern dan intuitif
- Loading cepat
- Navigasi mudah
- Feedback visual yang jelas

### 3. **Skalabilitas**
- Dapat menangani ribuan transaksi
- Database teroptimasi
- Caching strategy
- API-ready untuk mobile app

### 4. **Keamanan**
- Data encryption
- Secure payment gateway
- Role-based access
- Regular security updates

### 5. **Transparansi**
- Real-time tracking
- Harga jelas sebelum bayar
- Riwayat lengkap
- Laporan detail

---

## E. TEKNOLOGI YANG DIGUNAKAN

### Backend:
- **Framework:** Laravel 10
- **Database:** MySQL 8.0
- **PHP:** 8.1+
- **Authentication:** Laravel Sanctum

### Frontend:
- **HTML5, CSS3, JavaScript**
- **Bootstrap 5**
- **Font Awesome 6**
- **Leaflet (Maps)**

### Payment Gateway:
- **Midtrans** (QRIS, VA, Snap)
- **Sandbox & Production ready**

### Tools:
- **Git** (Version control)
- **Composer** (Dependency management)
- **NPM** (Frontend packages)
- **Vite** (Asset bundling)

---

## F. KESIMPULAN

Sistem Informasi Laundry "Cuciin" yang dikembangkan memiliki fitur-fitur lengkap yang mencakup:

1. **17+ Fitur Utama** yang terintegrasi
2. **5-Stage Status Tracking** yang real-time
3. **4 Metode Pembayaran** yang fleksibel
4. **Auto-Update System** yang efisien
5. **Multi-Role Access** yang aman
6. **Responsive Design** untuk semua device

Sistem ini dirancang untuk:
- ✅ Meningkatkan efisiensi operasional laundry
- ✅ Memberikan pengalaman terbaik untuk customer
- ✅ Mempermudah manajemen untuk admin
- ✅ Meningkatkan transparansi dan kepercayaan
- ✅ Mendukung pertumbuhan bisnis laundry

---

**Catatan untuk Jurnal:**
Dokumentasi ini dapat digunakan sebagai bagian dari:
- BAB III (Hasil dan Pembahasan) - Penjelasan Fitur
- BAB IV (Implementasi) - Detail Teknis
- Lampiran - Screenshot dan Flowchart

**Referensi:**
- Laravel Documentation: https://laravel.com/docs
- Midtrans Documentation: https://docs.midtrans.com
- Bootstrap Documentation: https://getbootstrap.com/docs

---

**Disusun oleh:** [Nama Mahasiswa]  
**NIM:** [NIM]  
**Tanggal:** 10 Desember 2025  
**Versi:** 1.0
