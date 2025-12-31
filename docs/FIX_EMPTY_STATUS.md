# 🔧 QUICK FIX - Update Order Status yang Kosong

## Masalah:
Status Pesanan dan Status Pembayaran tidak muncul di customer view karena data di database NULL/kosong.

## Solusi Cepat:

### Option 1: Update via Admin Panel (Recommended)

1. Login sebagai **Admin**
2. Buka **Orders** → Cari order yang bermasalah
3. Klik **Detail Order**
4. Update status:
   - **Status Pesanan:** Pilih status yang sesuai (misal: "Dalam Proses")
   - **Status Pembayaran:** Pilih "Lunas" jika sudah dibayar
5. **Save**

### Option 2: Update via Database (Bulk Fix)

Jika banyak order yang statusnya kosong, jalankan SQL ini:

```sql
-- Update order yang sudah ditimbang tapi status kosong
UPDATE orders 
SET 
    status = 'dalam_proses',
    payment_status = 'lunas'
WHERE 
    actual_weight IS NOT NULL 
    AND final_amount > 0
    AND (status IS NULL OR status = '' OR payment_status IS NULL OR payment_status = '');

-- Atau update specific order by order_number
UPDATE orders 
SET 
    status = 'dalam_proses',
    payment_status = 'lunas'
WHERE 
    order_number = 'ORD-HQAGGXLK';
```

### Option 3: Via Tinker (Laravel Command)

```bash
php artisan tinker
```

Lalu jalankan:

```php
// Update specific order
$order = App\Models\Order::where('order_number', 'ORD-HQAGGXLK')->first();
$order->status = 'dalam_proses';
$order->payment_status = 'lunas';
$order->save();

// Atau update semua order yang kosong
App\Models\Order::whereNotNull('actual_weight')
    ->where(function($q) {
        $q->whereNull('status')
          ->orWhere('status', '')
          ->orWhereNull('payment_status')
          ->orWhere('payment_status', '');
    })
    ->update([
        'status' => 'dalam_proses',
        'payment_status' => 'lunas'
    ]);
```

## Verifikasi:

Setelah update, refresh halaman customer dan status seharusnya muncul:
- ✅ **Status Pesanan:** Dalam Proses (badge biru)
- ✅ **Status Pembayaran:** Lunas (badge hijau)

## Untuk Mencegah Masalah Ini:

Pastikan saat create order, selalu set default status:

```php
'status' => 'menunggu_penjemputan',
'payment_status' => 'belum_dihitung',
```

---

**Status:** View sudah diperbaiki dengan inline styles. Tinggal update data order yang kosong!
