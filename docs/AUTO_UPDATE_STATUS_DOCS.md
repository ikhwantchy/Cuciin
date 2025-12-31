# AUTO-UPDATE STATUS SYSTEM
**Dokumentasi Sistem Otomatis Update Status Pesanan**

---

## 📋 **OVERVIEW**

Sistem ini secara otomatis mengupdate status pesanan berdasarkan aksi yang dilakukan, mengurangi manual input dan meminimalkan human error.

---

## 🔄 **AUTO-UPDATE RULES**

### **1. Order Created (Customer)**
**Trigger:** Customer membuat pesanan baru  
**Auto-Update:**
- `status` → `diterima`
- `payment_status` → `belum_dihitung`

**File:** `app/Http/Controllers/Customer/OrderController.php`
```php
'status' => 'diterima',
'payment_status' => 'belum_dihitung',
```

---

### **2. Order Weighed (Admin)** ✅ **IMPLEMENTED**
**Trigger:** Admin menyimpan hasil penimbangan  
**Auto-Update:**
- `status` → `dalam_pengerjaan`
- `payment_status` → `belum_dibayar`

**File:** `app/Http/Controllers/Admin/OrderWeighingController.php`
```php
$newStatus = 'dalam_pengerjaan';
$newPaymentStatus = 'belum_dibayar';
```

**Logic:**
- Setelah ditimbang, customer harus bayar dulu
- Status langsung ke "dalam_pengerjaan" tapi belum bisa dicuci
- Menunggu payment_status = "lunas"

---

### **3. Payment Completed (Customer)** 🔜 **RECOMMENDED**
**Trigger:** Customer menyelesaikan pembayaran (QRIS/VA/COD)  
**Auto-Update:**
- `status` → tetap `dalam_pengerjaan`
- `payment_status` → `lunas`

**File:** `app/Http/Controllers/Customer/PaymentController.php` (Midtrans callback)
```php
// After payment verified
$order->update([
    'payment_status' => 'lunas',
    // status tetap dalam_pengerjaan
]);
```

---

### **4. Washing Started (Admin)** 🔜 **OPTIONAL**
**Trigger:** Admin klik tombol "Mulai Cuci"  
**Condition:** `payment_status` == `lunas`  
**Auto-Update:**
- `status` → tetap `dalam_pengerjaan`
- Add timestamp `washing_started_at`

**Suggestion:** Tambah button "Mulai Cuci" di admin order detail
```php
if ($order->payment_status == 'lunas' && $order->status == 'dalam_pengerjaan') {
    // Show "Mulai Cuci" button
}
```

---

### **5. Washing Completed (Admin)** 🔜 **RECOMMENDED**
**Trigger:** Admin klik tombol "Selesai Cuci"  
**Auto-Update:**
- `status` → `siap_diambil_diantar`
- Add timestamp `washing_completed_at`

**File:** `app/Http/Controllers/Admin/OrderController.php`
```php
public function completeWashing(Order $order)
{
    $order->update([
        'status' => 'siap_diambil_diantar',
        'washing_completed_at' => now(),
    ]);
    
    // Send notification to customer
    return redirect()->back()->with('success', 'Cucian selesai!');
}
```

---

### **6. Delivery Started (Admin/Employee)** 🔜 **RECOMMENDED**
**Trigger:** Admin/Employee klik "Kirim Pesanan"  
**Auto-Update:**
- `status` → `dalam_pengantaran`
- Add timestamp `delivery_started_at`

**File:** `app/Http/Controllers/Admin/OrderController.php`
```php
public function startDelivery(Order $order)
{
    $order->update([
        'status' => 'dalam_pengantaran',
        'delivery_started_at' => now(),
    ]);
    
    // Send notification to customer
    return redirect()->back()->with('success', 'Pesanan sedang diantar!');
}
```

---

### **7. Order Completed (Customer/Admin)** 🔜 **RECOMMENDED**
**Trigger:** Customer konfirmasi terima / Admin tandai selesai  
**Auto-Update:**
- `status` → `selesai`
- Add timestamp `completed_at`

**File:** `app/Http/Controllers/Customer/OrderController.php`
```php
public function confirmReceived(Order $order)
{
    $order->update([
        'status' => 'selesai',
        'completed_at' => now(),
    ]);
    
    return redirect()->back()->with('success', 'Terima kasih!');
}
```

---

## 🎯 **IMPLEMENTATION PRIORITY**

### **✅ Already Implemented:**
1. Order Created → `diterima`
2. Order Weighed → `dalam_pengerjaan` + `belum_dibayar`

### **🔜 High Priority (Recommended):**
3. Payment Completed → `lunas` (already exists in Midtrans callback)
4. Washing Completed → `siap_diambil_diantar` (NEW BUTTON NEEDED)
5. Delivery Started → `dalam_pengantaran` (NEW BUTTON NEEDED)
6. Order Completed → `selesai` (NEW BUTTON NEEDED)

### **⭐ Optional (Nice to Have):**
7. Washing Started → Add timestamp (tracking purpose)
8. Auto-reminder if payment not completed in 24h
9. Auto-complete if delivered > 7 days ago

---

## 🚀 **NEXT STEPS**

### **Step 1: Add Action Buttons to Admin Order Detail**
Add these buttons in `resources/views/admin/orders/show.blade.php`:

```php
{{-- After payment lunas, show "Selesai Cuci" button --}}
@if($order->payment_status == 'lunas' && $order->status == 'dalam_pengerjaan')
    <form action="{{ route('admin.orders.complete-washing', $order) }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-success">
            <i class="fa-solid fa-check"></i> Selesai Cuci
        </button>
    </form>
@endif

{{-- After washing done, show "Kirim Pesanan" button --}}
@if($order->status == 'siap_diambil_diantar')
    <form action="{{ route('admin.orders.start-delivery', $order) }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-truck"></i> Kirim Pesanan
        </button>
    </form>
@endif

{{-- During delivery, show "Tandai Selesai" button --}}
@if($order->status == 'dalam_pengantaran')
    <form action="{{ route('admin.orders.mark-completed', $order) }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-success">
            <i class="fa-solid fa-circle-check"></i> Tandai Selesai
        </button>
    </form>
@endif
```

### **Step 2: Add Routes**
Add to `routes/web.php`:
```php
Route::post('/orders/{order}/complete-washing', [OrderController::class, 'completeWashing'])->name('admin.orders.complete-washing');
Route::post('/orders/{order}/start-delivery', [OrderController::class, 'startDelivery'])->name('admin.orders.start-delivery');
Route::post('/orders/{order}/mark-completed', [OrderController::class, 'markCompleted'])->name('admin.orders.mark-completed');
```

### **Step 3: Add Controller Methods**
Add to `app/Http/Controllers/Admin/OrderController.php`

---

## 📊 **BENEFITS**

✅ **Mengurangi Human Error** - Admin tidak perlu manual pilih status  
✅ **Lebih Cepat** - 1 klik langsung update status  
✅ **Konsisten** - Semua order mengikuti flow yang sama  
✅ **Tracking Lebih Baik** - Timestamp untuk setiap tahap  
✅ **Customer Experience** - Notifikasi otomatis setiap perubahan status  

---

## 🔔 **NOTIFICATION TRIGGERS**

Setiap auto-update status bisa trigger notifikasi:

1. `diterima` → "Pesanan Anda diterima!"
2. `dalam_pengerjaan` + `belum_dibayar` → "Pesanan sudah ditimbang, silakan bayar"
3. `lunas` → "Pembayaran berhasil, cucian sedang diproses"
4. `siap_diambil_diantar` → "Cucian Anda sudah selesai!"
5. `dalam_pengantaran` → "Pesanan sedang dalam perjalanan"
6. `selesai` → "Terima kasih telah menggunakan layanan kami!"

---

**Last Updated:** 2025-12-10  
**Version:** 1.0  
**Status:** Partially Implemented (2/7 rules)
