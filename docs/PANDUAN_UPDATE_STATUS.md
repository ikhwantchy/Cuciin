# 📋 Panduan Lengkap: Update Status Order di Admin

## ✅ Cara Update Status (1 Tempat - Simple & Lengkap)

### 📍 Lokasi Update Status
**Admin Panel → Pesanan → Detail Pesanan → Section "Update Status Pesanan"**

---

## 🎯 Langkah-Langkah Update Status

### 1️⃣ Buka Detail Order
1. Login sebagai **Admin**
2. Klik menu **"Pesanan"** di sidebar
3. Cari order yang ingin diupdate
4. Klik tombol **"Detail"** (icon mata 👁️)

### 2️⃣ Scroll ke Section "Update Status Pesanan"
- Section ini ada di **bagian tengah halaman**
- Ditandai dengan **border biru** di sebelah kiri
- Ada icon **rotate** (🔄) di judulnya

### 3️⃣ Pilih Status Baru
**Dropdown 1: Status Pesanan**
- Pilih status sesuai kondisi order saat ini
- Ada 9 pilihan status

**Dropdown 2: Status Pembayaran**
- Pilih status pembayaran
- Ada 5 pilihan status

### 4️⃣ Klik Tombol "Simpan Perubahan Status"
- Tombol biru dengan icon save (💾)
- Halaman akan refresh otomatis
- Muncul pesan sukses di atas
- Status langsung berubah

---

## 📊 Daftar Status yang Tersedia

### Status Pesanan (9 Opsi)

| Status | Kapan Digunakan | Warna Badge |
|--------|----------------|-------------|
| **Menunggu Penjemputan** | Customer baru buat order | 🟡 Kuning |
| **Sedang Dijemput** | Kurir sedang jemput pakaian | 🔵 Biru |
| **Sedang Ditimbang** | Pakaian sampai outlet, siap ditimbang | 🔵 Biru |
| **Menunggu Pembayaran** | Sudah ada tagihan, tunggu bayar | 🟡 Kuning |
| **Dalam Proses** | Pakaian sedang dicuci/disetrika | 🔵 Biru |
| **Siap Diantar** | Cucian selesai, siap dikirim | 🔵 Biru |
| **Dalam Pengantaran** | Kurir sedang antar ke customer | 🔵 Biru |
| **Selesai** | Customer sudah terima | 🟢 Hijau |
| **Dibatalkan** | Order dibatalkan | 🔴 Merah |

### Status Pembayaran (5 Opsi)

| Status | Kapan Digunakan | Warna Badge |
|--------|----------------|-------------|
| **Belum Dihitung** | Belum ditimbang, belum ada harga | 🟡 Kuning |
| **Belum Dibayar** | Sudah ada tagihan, belum bayar | 🟡 Kuning |
| **Menunggu Verifikasi** | Customer upload bukti transfer | 🔵 Biru |
| **Lunas** | Pembayaran sudah diterima | 🟢 Hijau |
| **Ditolak** | Bukti transfer ditolak | 🔴 Merah |

---

## 🔄 Alur Status yang Disarankan

### Alur Normal (Happy Path)

```
1. Menunggu Penjemputan (Belum Dihitung)
   ↓
2. Sedang Dijemput (Belum Dihitung)
   ↓
3. Sedang Ditimbang (Belum Dihitung)
   ↓ [Admin Input Berat & Harga]
4. Menunggu Pembayaran (Belum Dibayar)
   ↓ [Customer Upload Bukti Transfer]
5. Menunggu Pembayaran (Menunggu Verifikasi)
   ↓ [Admin Terima Pembayaran]
6. Dalam Proses (Lunas)
   ↓
7. Siap Diantar (Lunas)
   ↓
8. Dalam Pengantaran (Lunas)
   ↓
9. Selesai (Lunas)
```

### Alur Pembayaran Cash

```
1-3. [Sama seperti di atas]
   ↓ [Admin Input Berat & Harga]
4. Menunggu Pembayaran (Belum Dibayar)
   ↓ [Customer Bayar Cash di Outlet]
5. Dalam Proses (Lunas)
   ↓ [Lanjut seperti biasa]
```

---

## 💡 Contoh Skenario Penggunaan

### Skenario 1: Kurir Baru Jemput Pakaian
**Situasi:** Kurir sudah ambil pakaian dari rumah customer

**Action:**
- Status Pesanan: `Menunggu Penjemputan` → `Sedang Dijemput`
- Status Pembayaran: `Belum Dihitung` (tidak berubah)

---

### Skenario 2: Pakaian Sampai di Outlet
**Situasi:** Kurir sudah sampai outlet, pakaian siap ditimbang

**Action:**
- Status Pesanan: `Sedang Dijemput` → `Sedang Ditimbang`
- Status Pembayaran: `Belum Dihitung` (tidak berubah)

---

### Skenario 3: Setelah Input Berat & Harga
**Situasi:** Admin sudah input berat dan hitung total harga

**Action:**
- Status Pesanan: `Sedang Ditimbang` → `Menunggu Pembayaran`
- Status Pembayaran: `Belum Dihitung` → `Belum Dibayar`

**Catatan:** Ini dilakukan otomatis saat klik "Simpan & Hitung Tagihan" di form Input Timbangan

---

### Skenario 4: Customer Upload Bukti Transfer
**Situasi:** Customer upload foto bukti transfer

**Action:**
- Status Pesanan: `Menunggu Pembayaran` (tidak berubah)
- Status Pembayaran: `Belum Dibayar` → `Menunggu Verifikasi`

**Catatan:** Ini dilakukan otomatis oleh sistem saat customer upload

---

### Skenario 5: Admin Terima Pembayaran
**Situasi:** Admin sudah cek bukti transfer dan terima pembayaran

**Action:**
- Status Pesanan: `Menunggu Pembayaran` → `Dalam Proses`
- Status Pembayaran: `Menunggu Verifikasi` → `Lunas`

**Atau gunakan tombol "Terima Pembayaran" di section Verifikasi Pembayaran**

---

### Skenario 6: Cucian Selesai
**Situasi:** Pakaian sudah selesai dicuci dan disetrika

**Action:**
- Status Pesanan: `Dalam Proses` → `Siap Diantar`
- Status Pembayaran: `Lunas` (tidak berubah)

---

### Skenario 7: Kurir Antar Pakaian
**Situasi:** Kurir sedang dalam perjalanan antar ke customer

**Action:**
- Status Pesanan: `Siap Diantar` → `Dalam Pengantaran`
- Status Pembayaran: `Lunas` (tidak berubah)

---

### Skenario 8: Customer Terima Pakaian
**Situasi:** Customer sudah terima pakaian

**Action:**
- Status Pesanan: `Dalam Pengantaran` → `Selesai`
- Status Pembayaran: `Lunas` (tidak berubah)

---

### Skenario 9: Order Dibatalkan
**Situasi:** Customer atau admin batalkan order

**Action:**
- Status Pesanan: (Status apapun) → `Dibatalkan`
- Status Pembayaran: (Tergantung kondisi)
  - Jika belum bayar: tetap `Belum Dibayar`
  - Jika sudah bayar: tetap `Lunas` (untuk refund tracking)

---

## ⚠️ Tips & Best Practices

### ✅ DO (Lakukan)
- ✅ Update status secara berurutan sesuai alur
- ✅ Pastikan status pembayaran sesuai dengan kondisi real
- ✅ Gunakan status "Menunggu Verifikasi" saat customer upload bukti
- ✅ Update ke "Lunas" hanya setelah benar-benar terima uang
- ✅ Gunakan status "Selesai" hanya setelah customer terima pakaian

### ❌ DON'T (Jangan)
- ❌ Jangan skip status (misal: langsung dari "Menunggu Penjemputan" ke "Dalam Proses")
- ❌ Jangan set "Lunas" sebelum terima pembayaran
- ❌ Jangan ubah status pembayaran jadi "Belum Dibayar" setelah "Lunas"
- ❌ Jangan set "Selesai" sebelum customer terima pakaian

---

## 🐛 Troubleshooting

### Error: "The selected status is invalid"
**Penyebab:** Value dropdown tidak sesuai dengan validasi

**Solusi:**
1. Refresh halaman (F5)
2. Pastikan memilih dari dropdown (jangan ketik manual)
3. Jika masih error, hubungi developer

---

### Error: "The selected payment status is invalid"
**Penyebab:** Sama seperti di atas

**Solusi:** Sama seperti di atas

---

### Status Tidak Berubah Setelah Klik Simpan
**Penyebab:** 
- Session expired
- Koneksi internet bermasalah
- Cache browser

**Solusi:**
1. Refresh halaman (F5)
2. Logout dan login lagi
3. Clear cache browser (Ctrl + Shift + Delete)
4. Cek koneksi internet

---

### Pesan Sukses Tidak Muncul
**Penyebab:** Flash message tidak tampil

**Solusi:**
1. Cek apakah status sudah berubah (lihat badge di atas)
2. Jika sudah berubah, berarti update berhasil
3. Jika belum berubah, coba lagi

---

### Dropdown Kosong / Tidak Ada Pilihan
**Penyebab:** JavaScript error atau halaman tidak load sempurna

**Solusi:**
1. Refresh halaman (F5)
2. Clear cache browser
3. Coba browser lain (Chrome/Firefox/Edge)

---

## 🔗 Fitur Terkait

### 1. Input Timbangan
- **Lokasi:** Detail Order → Section "Input Hasil Timbangan"
- **Fungsi:** Input berat dan hitung harga
- **Auto Update:** Status → `Menunggu Pembayaran`, Payment → `Belum Dibayar`

### 2. Verifikasi Pembayaran
- **Lokasi:** Detail Order → Section "Verifikasi Pembayaran"
- **Fungsi:** Terima/tolak bukti transfer
- **Auto Update:** 
  - Terima: Status → `Dalam Proses`, Payment → `Lunas`
  - Tolak: Payment → `Ditolak`

### 3. Timeline Customer
- Customer bisa lihat timeline order di halaman detail mereka
- Timeline otomatis update sesuai status yang Anda set

---

## 📱 Akses dari Mana Saja

### Dari List Order
1. Admin → Pesanan
2. Klik "Detail" pada order
3. Scroll ke "Update Status Pesanan"

### Dari Dashboard
1. Admin → Dashboard
2. Klik order di "Recent Orders"
3. Scroll ke "Update Status Pesanan"

### Dari Notifikasi (Jika Ada)
1. Klik notifikasi order baru
2. Otomatis ke detail order
3. Scroll ke "Update Status Pesanan"

---

## 📞 Butuh Bantuan?

Jika ada masalah atau pertanyaan:
1. Cek dokumentasi ini dulu
2. Coba troubleshooting di atas
3. Hubungi developer jika masih bermasalah

---

**Terakhir Diupdate:** 28 November 2025
**Versi:** 2.0 (Single Update Method)
