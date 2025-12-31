# Fitur Update Status Order - Admin

## Fitur Baru yang Ditambahkan ✅

### 1. Form Update Status di Halaman Detail Order
Sekarang admin bisa **langsung mengubah status** order dari halaman detail tanpa perlu ke halaman edit terpisah.

**Lokasi**: Admin → Pesanan → Detail Pesanan → Section "Update Status Pesanan"

### 2. Dropdown Status Pesanan
Admin bisa memilih dari 9 status berbeda:
- ✅ Menunggu Penjemputan
- ✅ Sedang Dijemput
- ✅ Sedang Ditimbang
- ✅ Menunggu Pembayaran
- ✅ Dalam Proses
- ✅ Siap Diantar
- ✅ Dalam Pengantaran
- ✅ Selesai
- ✅ Dibatalkan

### 3. Dropdown Status Pembayaran
Admin bisa memilih dari 5 status berbeda:
- ✅ Belum Dihitung
- ✅ Belum Dibayar
- ✅ Menunggu Verifikasi
- ✅ Lunas
- ✅ Ditolak

### 4. Tombol Simpan
Setelah memilih status baru, klik tombol **"Simpan Perubahan Status"** untuk update.

## Cara Menggunakan

1. **Buka Detail Order**
   - Masuk ke Admin Panel
   - Klik menu "Pesanan"
   - Klik tombol "Detail" pada order yang ingin diubah

2. **Scroll ke Section "Update Status Pesanan"**
   - Section ini ada di bagian tengah halaman
   - Ditandai dengan border biru di sebelah kiri

3. **Pilih Status Baru**
   - Pilih status pesanan dari dropdown pertama
   - Pilih status pembayaran dari dropdown kedua

4. **Klik Simpan**
   - Klik tombol "Simpan Perubahan Status"
   - Halaman akan refresh dan menampilkan pesan sukses
   - Status akan langsung berubah

## Alur Status yang Disarankan

### Alur Normal Order:
1. **Menunggu Penjemputan** (Customer baru buat order)
2. **Sedang Dijemput** (Kurir sedang jemput)
3. **Sedang Ditimbang** (Barang sampai di outlet, siap ditimbang)
4. **Menunggu Pembayaran** (Setelah admin input berat & harga)
5. **Dalam Proses** (Setelah customer bayar, cucian dimulai)
6. **Siap Diantar** (Cucian selesai, siap diantar)
7. **Dalam Pengantaran** (Kurir sedang antar)
8. **Selesai** (Customer sudah terima)

### Alur Pembayaran:
1. **Belum Dihitung** → Berat belum ditimbang
2. **Belum Dibayar** → Sudah ada tagihan, belum bayar
3. **Menunggu Verifikasi** → Customer upload bukti transfer
4. **Lunas** → Pembayaran diterima
5. **Ditolak** → Bukti transfer ditolak

## Contoh Penggunaan

### Skenario 1: Kurir Baru Jemput Pakaian
- Status Pesanan: **Menunggu Penjemputan** → **Sedang Dijemput**
- Status Pembayaran: **Belum Dihitung** (tidak berubah)

### Skenario 2: Pakaian Sampai di Outlet
- Status Pesanan: **Sedang Dijemput** → **Sedang Ditimbang**
- Status Pembayaran: **Belum Dihitung** (tidak berubah)

### Skenario 3: Setelah Input Berat
- Status Pesanan: **Sedang Ditimbang** → **Menunggu Pembayaran**
- Status Pembayaran: **Belum Dihitung** → **Belum Dibayar**

### Skenario 4: Customer Upload Bukti Transfer
- Status Pesanan: **Menunggu Pembayaran** (tidak berubah)
- Status Pembayaran: **Belum Dibayar** → **Menunggu Verifikasi**

### Skenario 5: Admin Terima Pembayaran
- Status Pesanan: **Menunggu Pembayaran** → **Dalam Proses**
- Status Pembayaran: **Menunggu Verifikasi** → **Lunas**

## Troubleshooting

### Error: "The status field is required"
- Pastikan kedua dropdown sudah dipilih
- Kedua field (Status Pesanan & Status Pembayaran) wajib diisi

### Status Tidak Berubah
- Refresh halaman (F5)
- Clear cache browser
- Periksa apakah ada pesan error di atas form

### Pesan "Status pesanan berhasil diperbarui!" Tidak Muncul
- Periksa koneksi internet
- Pastikan session masih aktif (belum logout)

---

**Catatan**: Fitur ini sudah terintegrasi dengan:
- ✅ Dashboard statistics
- ✅ Report filters
- ✅ Customer order tracking
- ✅ Invoice generation
