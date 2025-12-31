# FITUR SISTEM INFORMASI LAUNDRY - VERSI RINGKAS
**Dokumentasi untuk Jurnal/Proposal**

---

## FITUR-FITUR UTAMA SISTEM

### A. FITUR UNTUK CUSTOMER

**1. Sistem Pemesanan Online**  
Pelanggan dapat melakukan pemesanan layanan laundry secara online melalui aplikasi web tanpa harus datang langsung ke outlet. Customer cukup login, memilih jenis layanan, menentukan alamat dan jadwal penjemputan, kemudian sistem otomatis membuat pesanan dengan status "Diterima". Fitur ini menghemat waktu pelanggan karena dapat dilakukan kapan saja (24/7) dan riwayat pesanan tersimpan otomatis dalam sistem.

**2. Sistem Tracking Pesanan Real-Time**  
Fitur pelacakan pesanan yang memungkinkan pelanggan memantau status cucian mereka secara real-time melalui timeline visual yang interaktif. Sistem menampilkan 5 tahapan status yaitu: Diterima, Dalam Pengerjaan, Siap Diambil/Diantar, Dalam Pengantaran, dan Selesai. Setiap perubahan status akan diupdate otomatis dan customer menerima notifikasi, sehingga meningkatkan transparansi proses dan kepercayaan pelanggan terhadap layanan.

**3. Multi-Channel Payment Gateway**  
Sistem pembayaran yang terintegrasi dengan Midtrans Payment Gateway menyediakan 4 metode pembayaran: QRIS (semua e-wallet), Virtual Account (BCA, BNI, BRI, Mandiri, Permata), Midtrans Snap (kartu kredit/debit + cicilan), dan Cash on Delivery. Semua transaksi online terverifikasi secara otomatis dan aman karena menggunakan enkripsi SSL/TLS serta tersertifikasi PCI-DSS, memberikan kemudahan dan fleksibilitas pembayaran bagi pelanggan.

**4. Dashboard Pelanggan**  
Interface terpusat yang menampilkan ringkasan informasi penting seperti statistik pesanan (total, aktif, selesai), riwayat 5 pesanan terakhir dengan status real-time, loyalty points, dan voucher yang tersedia. Dashboard dirancang responsive untuk mobile device sehingga pelanggan dapat dengan mudah mengakses semua informasi dalam satu halaman tanpa perlu navigasi yang rumit.

**5. Manajemen Alamat dengan Peta Interaktif**  
Fitur untuk menyimpan dan mengelola alamat penjemputan/pengantaran yang terintegrasi dengan Leaflet/OpenStreetMap. Customer dapat menambah alamat baru dengan pin lokasi di peta, mengedit atau menghapus alamat, serta mengatur alamat default. Sistem akan auto-fill detail alamat berdasarkan koordinat yang dipilih, meningkatkan akurasi lokasi dan memudahkan kurir dalam menemukan alamat customer.

---

### B. FITUR UNTUK ADMIN

**6. Dashboard Admin Komprehensif**  
Pusat kontrol monitoring seluruh operasional laundry yang menampilkan statistik real-time (pesanan masuk hari ini, sedang dikerjakan, batal, selesai), tabel pesanan terbaru dengan informasi lengkap (kode pesanan, customer, kasir, status, pembayaran, total, tanggal), serta visualisasi data berupa grafik pendapatan dan jumlah pesanan. Dashboard juga menampilkan top 5 layanan terlaris dan top 5 pelanggan loyal untuk membantu pengambilan keputusan bisnis.

**7. Sistem Penimbangan Otomatis**  
Fitur yang memungkinkan admin menghitung harga berdasarkan berat aktual pakaian dengan otomatis. Setelah admin menimbang dan menginput berat, sistem akan menghitung subtotal (berat × harga per kg), menambahkan biaya admin dan biaya antar, mengurangi diskon jika ada, lalu menampilkan total akhir. Yang unik, sistem otomatis mengupdate status pesanan menjadi "Dalam Pengerjaan" dan status pembayaran menjadi "Belum Dibayar", kemudian mengirim notifikasi ke customer untuk melakukan pembayaran, sehingga mengurangi human error dan meningkatkan efisiensi.

**8. Manajemen Pesanan Multi-Source**  
Sistem dapat menangani pesanan dari berbagai sumber dengan perlakuan yang berbeda. Untuk pesanan online (dibuat customer via aplikasi), dropdown metode pembayaran di admin akan hidden karena customer memilih sendiri via Midtrans, sedangkan untuk pesanan offline (walk-in/dibuat admin), dropdown metode pembayaran visible dengan pilihan Cash atau QRIS offline. Sistem otomatis mendeteksi jenis pesanan berdasarkan ada tidaknya employee_id, memberikan fleksibilitas dan menghindari kebingungan admin dalam proses pembayaran.

**9. Sistem Update Status Otomatis**  
Fitur yang secara otomatis mengupdate status pesanan berdasarkan aksi yang dilakukan admin, mengurangi kebutuhan input manual. Aturannya: saat order dibuat → status "Diterima", saat ditimbang → "Dalam Pengerjaan" + payment "Belum Dibayar", saat customer bayar → payment "Lunas", saat selesai cuci → "Siap Diambil/Diantar", saat mulai kirim → "Dalam Pengantaran", saat diterima customer → "Selesai". Sistem ini meningkatkan konsistensi alur proses, mempercepat operasional (1 klik auto-update), dan membuat tracking lebih akurat.

**10. Sistem Laporan Komprehensif**  
Fitur untuk menghasilkan berbagai jenis laporan bisnis dengan filter yang fleksibel (harian, mingguan, bulanan, custom date range). Tersedia 3 jenis laporan: Laporan Pendapatan (total revenue, average order value, grafik trend), Laporan Pesanan (breakdown by status, payment status, layanan), dan Laporan Pelanggan (top customers, new customers, retention rate). Semua laporan dapat di-export ke format CSV/Excel dengan encoding UTF-8 BOM untuk kompatibilitas karakter Indonesia, memudahkan analisis dan pengambilan keputusan bisnis.

**11. Content Management System (CMS)**  
Fitur yang memungkinkan admin mengelola konten dinamis di aplikasi tanpa perlu coding. Admin dapat mengatur Banner Promo (upload gambar, set tanggal aktif/expired, urutan tampilan), Auth Slider (konten di halaman login/register dengan judul, deskripsi, icon yang rotasi otomatis), dan Layanan (nama, harga, deskripsi, estimasi waktu, status). CMS ini memberikan fleksibilitas dalam mengupdate konten promosi dan informasi sesuai kebutuhan bisnis secara real-time.

**12. Manajemen Karyawan**  
Sistem untuk mengelola data karyawan dengan fitur tambah/edit/hapus karyawan, set role (Admin, Kasir, Kurir, Pencuci), track performa karyawan, melihat riwayat pesanan yang ditangani, dan laporan produktivitas. Fitur ini membantu admin dalam monitoring kinerja tim, pembagian tugas yang jelas berdasarkan role, dan evaluasi produktivitas karyawan untuk meningkatkan efisiensi operasional.

---

### C. FITUR UMUM SISTEM

**13. Multi-Role Authentication**  
Sistem autentikasi dengan pembagian hak akses berdasarkan role: Super Admin (full access), Admin (manage orders, customers, reports), Kasir (handle orders, payments), Kurir (view delivery orders), dan Customer (place orders, track, pay). Sistem menggunakan password hashing bcrypt, session management, CSRF protection, dan role-based access control (RBAC) untuk menjamin keamanan data dan mencegah akses tidak sah ke fitur-fitur tertentu.

**14. Responsive Design**  
Aplikasi dirancang dengan pendekatan mobile-first menggunakan Bootstrap 5 dan custom CSS sehingga dapat diakses dengan baik di berbagai perangkat: Desktop (1920px+), Laptop (1366px-1920px), Tablet (768px-1024px), dan Mobile (320px-767px). Interface menggunakan Flexbox dan Grid untuk layout yang fleksibel, memastikan user experience yang optimal di semua device tanpa mengurangi fungsionalitas.

**15. Database Optimization**  
Struktur database yang efisien dengan indexing untuk query cepat, foreign key constraints untuk integritas data, soft delete untuk menjaga history data, timestamp tracking untuk audit trail, dan relasi yang normalized. Database terdiri dari 9+ tabel utama (users, customers, employees, orders, order_items, payments, services, notifications, chat_messages) yang dirancang untuk mendukung skalabilitas sistem hingga ribuan transaksi dengan performa yang tetap optimal.

**16. Live Chat System**  
Fitur komunikasi real-time antara admin dan customer menggunakan teknologi WebSocket/Polling yang memungkinkan percakapan langsung. Sistem dilengkapi dengan notifikasi pesan baru, riwayat percakapan, status online/offline, dan support multi-customer. Fitur ini sangat berguna untuk customer yang ingin bertanya tentang status pesanan, menyampaikan komplain atau feedback, bertanya seputar layanan, atau koordinasi penjemputan/pengantaran secara langsung.

**17. Push Notification System**  
Sistem notifikasi otomatis yang mengirim pemberitahuan ke customer setiap ada perubahan status pesanan melalui berbagai channel: in-app notification, email, WhatsApp (jika terintegrasi), dan push notification PWA. Jenis notifikasi meliputi: pesanan diterima, pesanan ditimbang (silakan bayar), pembayaran berhasil, cucian sedang diproses, cucian selesai, pesanan sedang diantar, dan pesanan selesai. Sistem ini meningkatkan engagement customer dan mengurangi pertanyaan repetitif ke admin.

---

## TEKNOLOGI YANG DIGUNAKAN

**Backend:** Laravel 10, MySQL 8.0, PHP 8.1+, Laravel Sanctum  
**Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5, Font Awesome 6, Leaflet Maps  
**Payment Gateway:** Midtrans (QRIS, Virtual Account, Snap)  
**Tools:** Git, Composer, NPM, Vite

---

## KESIMPULAN

Sistem Informasi Laundry "Cuciin" memiliki 17 fitur utama yang terintegrasi untuk meningkatkan efisiensi operasional dan memberikan pengalaman terbaik bagi customer. Sistem ini menggunakan teknologi modern (Laravel, Midtrans, Leaflet) dengan fitur unggulan seperti tracking real-time, multi-channel payment, auto-update status, dan responsive design. Dengan otomasi tinggi dan user experience yang optimal, sistem ini dirancang untuk mendukung pertumbuhan bisnis laundry secara berkelanjutan.

---

**Disusun oleh:** [Nama Mahasiswa]  
**NIM:** [NIM]  
**Tanggal:** 10 Desember 2025
