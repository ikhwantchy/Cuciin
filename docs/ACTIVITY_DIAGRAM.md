# ACTIVITY DIAGRAM - SISTEM MANAJEMEN LAUNDRY CUCIIN

## 📋 DAFTAR ACTIVITY DIAGRAM

1. **Proses Order Baru (Customer)**
2. **Proses Pembayaran QRIS**
3. **Proses Order Walk-in (Admin)**
4. **Proses Pencucian (Employee)**
5. **Proses Verifikasi Pembayaran Transfer**

---

## 1️⃣ ACTIVITY DIAGRAM - PROSES ORDER BARU (CUSTOMER)

```
┌─────────────────────────────────────────────────────────────┐
│                    CUSTOMER ORDER FLOW                       │
└─────────────────────────────────────────────────────────────┘

    START
      │
      ▼
┌──────────────┐
│ Login/       │
│ Register     │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Browse       │
│ Layanan      │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Pilih        │
│ Layanan &    │
│ Quantity     │
└──────┬───────┘
       │
       ▼
┌──────────────┐      ┌──────────────┐
│ Alamat       │ NO   │ Tambah       │
│ Tersedia?    ├─────→│ Alamat Baru  │
└──────┬───────┘      └──────┬───────┘
       │ YES                 │
       └─────────────────────┘
       │
       ▼
┌──────────────┐
│ Pilih Alamat │
│ Pickup       │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Pilih Tanggal│
│ & Waktu      │
│ Pickup       │
└──────┬───────┘
       │
       ▼
┌──────────────┐      ┌──────────────┐
│ Punya        │ YES  │ Apply        │
│ Voucher?     ├─────→│ Voucher      │
└──────┬───────┘      └──────┬───────┘
       │ NO                  │
       └─────────────────────┘
       │
       ▼
┌──────────────┐
│ Review Order │
│ & Total      │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Konfirmasi   │
│ Order        │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Order Created│
│ Status:      │
│ Menunggu     │
│ Penjemputan  │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Notifikasi   │
│ ke Admin     │
└──────┬───────┘
       │
       ▼
     END
```

---

## 2️⃣ ACTIVITY DIAGRAM - PROSES PEMBAYARAN QRIS

```
┌─────────────────────────────────────────────────────────────┐
│                    QRIS PAYMENT FLOW                         │
└─────────────────────────────────────────────────────────────┘

    START
      │
      ▼
┌──────────────┐
│ Admin/       │
│ Customer     │
│ Pilih QRIS   │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Sistem       │
│ Request ke   │
│ Midtrans API │
└──────┬───────┘
       │
       ▼
┌──────────────┐      ┌──────────────┐
│ API          │ NO   │ Tampilkan    │
│ Success?     ├─────→│ Error        │
└──────┬───────┘      └──────┬───────┘
       │ YES                 │
       │                     ▼
       │                   END
       ▼
┌──────────────┐
│ Generate     │
│ QR Code      │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Tampilkan    │
│ QR Code di   │
│ Modal Popup  │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Customer     │
│ Scan QR Code │
│ dengan       │
│ E-wallet     │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Customer     │
│ Konfirmasi   │
│ Pembayaran   │
│ di E-wallet  │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Sistem       │
│ Auto-check   │
│ Status       │
│ (every 3s)   │
└──────┬───────┘
       │
       ▼
┌──────────────┐      ┌──────────────┐
│ Payment      │ NO   │ Tunggu &     │
│ Success?     ├─────→│ Check Lagi   │
└──────┬───────┘      └──────┬───────┘
       │ YES                 │
       │                     │
       │    ┌────────────────┘
       │    │
       │    ▼
       │  ┌──────────────┐
       │  │ Timeout      │ YES
       │  │ (5 menit)?   ├────→ END
       │  └──────┬───────┘
       │         │ NO
       │         │
       └─────────┘
       │
       ▼
┌──────────────┐
│ Update       │
│ Payment      │
│ Status:      │
│ LUNAS        │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Update Order │
│ Status       │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Kirim        │
│ Notifikasi   │
│ ke Customer  │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Close Modal  │
│ & Reload     │
│ Page         │
└──────┬───────┘
       │
       ▼
     END
```

---

## 3️⃣ ACTIVITY DIAGRAM - PROSES ORDER WALK-IN (ADMIN)

```
┌─────────────────────────────────────────────────────────────┐
│                   ADMIN WALK-IN ORDER FLOW                   │
└─────────────────────────────────────────────────────────────┘

    START
      │
      ▼
┌──────────────┐
│ Customer     │
│ Datang ke    │
│ Toko         │
└──────┬───────┘
       │
       ▼
┌──────────────┐      ┌──────────────┐
│ Customer     │ NO   │ Register     │
│ Terdaftar?   ├─────→│ Customer     │
└──────┬───────┘      │ Baru         │
       │ YES          └──────┬───────┘
       │                     │
       └─────────────────────┘
       │
       ▼
┌──────────────┐
│ Admin Buat   │
│ Order Baru   │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Pilih        │
│ Customer     │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Tambah       │
│ Layanan &    │
│ Quantity     │
└──────┬───────┘
       │
       ▼
┌──────────────┐      ┌──────────────┐
│ Layanan      │ YES  │ Timbang &    │
│ Kiloan?      ├─────→│ Input Berat  │
└──────┬───────┘      └──────┬───────┘
       │ NO                  │
       │                     │
       └─────────────────────┘
       │
       ▼
┌──────────────┐
│ Sistem       │
│ Hitung Total │
│ Otomatis     │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Input Biaya  │
│ Admin,       │
│ Delivery,    │
│ Diskon       │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Set Tanggal  │
│ Pickup &     │
│ Estimasi     │
│ Selesai      │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Set Status   │
│ Order        │
└──────┬───────┘
       │
       ▼
┌──────────────┐      ┌──────────────┐
│ Bayar        │ YES  │ Proses       │
│ Langsung?    ├─────→│ Pembayaran   │
└──────┬───────┘      └──────┬───────┘
       │ NO                  │
       │                     │
       └─────────────────────┘
       │
       ▼
┌──────────────┐
│ Simpan Order │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Print/Send   │
│ Invoice      │
└──────┬───────┘
       │
       ▼
     END
```

---

## 4️⃣ ACTIVITY DIAGRAM - PROSES PENCUCIAN (EMPLOYEE)

```
┌─────────────────────────────────────────────────────────────┐
│                   EMPLOYEE WASHING FLOW                      │
└─────────────────────────────────────────────────────────────┘

    START
      │
      ▼
┌──────────────┐
│ Employee     │
│ Login        │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Lihat Order  │
│ Hari Ini     │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Pilih Order  │
│ untuk        │
│ Dikerjakan   │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Update Status│
│ "Dalam       │
│ Proses"      │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Sortir       │
│ Cucian       │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Proses       │
│ Pencucian    │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Proses       │
│ Pengeringan  │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Proses       │
│ Penyetrikaan │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Packing      │
│ Cucian       │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Update Status│
│ "Siap        │
│ Diantar"     │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Notifikasi   │
│ ke Admin &   │
│ Customer     │
└──────┬───────┘
       │
       ▼
     END
```

---

## 5️⃣ ACTIVITY DIAGRAM - VERIFIKASI PEMBAYARAN TRANSFER

```
┌─────────────────────────────────────────────────────────────┐
│              TRANSFER PAYMENT VERIFICATION FLOW              │
└─────────────────────────────────────────────────────────────┘

    START
      │
      ▼
┌──────────────┐
│ Customer     │
│ Upload Bukti │
│ Transfer     │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Update Status│
│ Payment:     │
│ "Menunggu    │
│ Verifikasi"  │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Notifikasi   │
│ ke Admin     │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Admin Cek    │
│ Bukti        │
│ Transfer     │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Cek Rekening │
│ Bank         │
└──────┬───────┘
       │
       ▼
┌──────────────┐      ┌──────────────┐
│ Nominal &    │ NO   │ Tolak        │
│ Waktu        ├─────→│ Pembayaran   │
│ Sesuai?      │      └──────┬───────┘
└──────┬───────┘             │
       │ YES                 │
       │                     ▼
       │              ┌──────────────┐
       │              │ Update Status│
       │              │ "Ditolak"    │
       │              └──────┬───────┘
       │                     │
       │                     ▼
       │              ┌──────────────┐
       │              │ Notifikasi   │
       │              │ ke Customer  │
       │              └──────┬───────┘
       │                     │
       │                     ▼
       │                   END
       │
       ▼
┌──────────────┐
│ Approve      │
│ Pembayaran   │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Update Status│
│ Payment:     │
│ "Lunas"      │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Update Order │
│ Status       │
└──────┬───────┘
       │
       ▼
┌──────────────┐
│ Notifikasi   │
│ ke Customer  │
└──────┬───────┘
       │
       ▼
     END
```

---

## 📝 KETERANGAN SIMBOL

```
┌──────────┐
│ Activity │  = Aktivitas/Proses
└──────────┘

     │
     ▼        = Alur/Flow

┌──────────┐
│ Decision │  = Keputusan (YES/NO)
├─────────→│
└──────────┘

    START    = Titik Mulai
    END      = Titik Selesai
```

---

*Activity Diagram - Sistem Cuciin Laundry Management*
*Last Updated: 10 Desember 2025*
