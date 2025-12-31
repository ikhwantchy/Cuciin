# 📋 COMPLETE ORDER FLOW SYSTEM - LAUNDRY MANAGEMENT

## 🔄 Alur Sistem Order Laundry

### Flow Lengkap:
```
1. Customer → Buat Pesanan Online (tanpa berat/harga)
2. Admin → Assign Kurir untuk Pickup
3. Kurir → Jemput Cucian di Lokasi Customer
4. Admin → Input Berat Aktual setelah Timbang
5. System → Hitung Total Harga Otomatis
6. Customer → Bayar via Midtrans (QRIS/VA/COD)
7. Admin → Proses Cucian
8. Admin → Assign Kurir untuk Delivery / Customer Ambil Sendiri
9. Selesai → Order Complete
```

## 📊 Status Order yang Dibutuhkan

### Status Pesanan (order_status):
1. **pending** - Menunggu Penjemputan
2. **picked_up** - Sudah Dijemput, Belum Ditimbang
3. **weighed** - Sudah Ditimbang, Menunggu Pembayaran
4. **paid** - Sudah Dibayar, Siap Diproses
5. **processing** - Sedang Dicuci
6. **ready** - Siap Diantar/Diambil
7. **delivering** - Sedang Diantar
8. **completed** - Selesai
9. **cancelled** - Dibatalkan

### Status Pembayaran (payment_status):
1. **unpaid** - Belum Dibayar
2. **pending** - Menunggu Konfirmasi
3. **paid** - Sudah Dibayar
4. **failed** - Gagal
5. **refunded** - Dikembalikan

## 🗄️ Database Schema Updates

### Tabel `orders` - Kolom yang Diperlukan:
```sql
- id
- order_number (unique)
- customer_id
- service_id
- pickup_address
- delivery_address
- pickup_date
- delivery_date
- pickup_notes
- delivery_notes

-- Penimbangan
- actual_weight (NULL sampai ditimbang)
- price_per_kg
- subtotal (NULL sampai ditimbang)
- admin_fee
- delivery_fee
- discount
- total_price (NULL sampai ditimbang)

-- Status
- order_status (enum)
- payment_status (enum)
- payment_method_id (NULL sampai bayar)
- delivery_method (pickup/delivery)

-- Kurir Assignment
- pickup_courier_id (employee_id)
- delivery_courier_id (employee_id)
- pickup_time
- delivery_time

-- Midtrans
- midtrans_order_id
- midtrans_transaction_id
- midtrans_payment_type
- midtrans_transaction_status
- midtrans_transaction_time
- midtrans_settlement_time
- midtrans_fraud_status

-- Timestamps
- created_at
- updated_at
- weighed_at
- paid_at
- completed_at
```

### Tabel `order_history` - Track Perubahan Status:
```sql
- id
- order_id
- status_from
- status_to
- changed_by (user_id)
- notes
- created_at
```

## 🎯 Fitur yang Perlu Ditambahkan

### 1. **Customer Side**

#### A. Buat Pesanan (Tanpa Berat)
- Form order: pilih layanan, alamat pickup, alamat delivery
- Pilih metode pengambilan: Pickup / Ambil Sendiri
- Pilih metode pengiriman: Delivery / Ambil Sendiri
- Catatan khusus
- **TIDAK** input berat/harga

#### B. Tracking Order Real-time
- Status order saat ini
- Timeline perjalanan order
- Estimasi selesai
- Info kurir (nama, no telp)

#### C. Pembayaran Midtrans
- Muncul setelah admin input berat
- Pilihan metode: QRIS, VA (BCA, BNI, Mandiri, BRI), COD
- Redirect ke Midtrans Snap
- Callback handling
- Invoice digital

### 2. **Admin Side**

#### A. Manajemen Order
- **View All Orders** dengan filter status
- **Detail Order** lengkap
- **Assign Kurir Pickup**
- **Input Berat Aktual** setelah ditimbang
- **Assign Kurir Delivery**
- **Update Status** manual

#### B. Input Penimbangan
```
Form Input Berat:
- Order Number: ORD-2024-001
- Customer: Ikhwan Detra
- Service: Cuci Kering
- Berat Aktual: [___] kg
- Harga/kg: Rp 5.000 (auto dari service)
- Subtotal: Rp [auto calculate]
- Biaya Admin: Rp 2.000
- Biaya Antar: Rp 5.000
- Diskon: Rp 0
- TOTAL: Rp [auto calculate]
[Simpan & Kirim Notifikasi Pembayaran]
```

#### C. Assign Kurir
```
Assign Kurir Pickup:
- Pilih Karyawan (role: courier)
- Tanggal & Waktu Pickup
- Catatan untuk Kurir

Assign Kurir Delivery:
- Pilih Karyawan (role: courier)
- Tanggal & Waktu Delivery
- Catatan untuk Kurir
```

### 3. **Kurir/Employee Side**

#### A. Daftar Tugas
- **Pickup Tasks** - Order yang perlu dijemput
- **Delivery Tasks** - Order yang perlu diantar
- Update status saat pickup/delivery selesai

#### B. Update Status
- Konfirmasi Pickup Selesai
- Konfirmasi Delivery Selesai
- Upload foto bukti (optional)

## 💳 Integrasi Midtrans

### Setup Midtrans:
```env
MIDTRANS_SERVER_KEY=your_server_key
MIDTRANS_CLIENT_KEY=your_client_key
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
```

### Flow Pembayaran:
1. Customer klik "Bayar Sekarang" setelah order ditimbang
2. System create Midtrans transaction
3. Redirect ke Midtrans Snap (popup/redirect)
4. Customer pilih metode bayar (QRIS/VA/COD)
5. Midtrans callback ke `/midtrans/notification`
6. System update payment_status
7. Kirim notifikasi ke customer

### Payment Methods:
- **QRIS** - Scan QR untuk bayar
- **Bank Transfer (VA)** - Virtual Account BCA, BNI, Mandiri, BRI
- **COD** - Cash on Delivery (bayar saat terima)

## 📱 Notifikasi System

### Notifikasi ke Customer:
1. Order Created - "Pesanan berhasil dibuat"
2. Courier Assigned - "Kurir akan menjemput cucian Anda"
3. Picked Up - "Cucian sudah dijemput"
4. Weighed - "Cucian sudah ditimbang, silakan bayar"
5. Payment Success - "Pembayaran berhasil"
6. Processing - "Cucian sedang diproses"
7. Ready - "Cucian siap diantar/diambil"
8. Delivering - "Cucian sedang diantar"
9. Completed - "Pesanan selesai, terima kasih!"

### Notifikasi ke Admin:
1. New Order - "Pesanan baru dari [Customer]"
2. Payment Received - "Pembayaran diterima untuk [Order]"
3. Pickup Completed - "Kurir telah menjemput cucian"

### Notifikasi ke Kurir:
1. New Pickup Task - "Anda ditugaskan untuk pickup"
2. New Delivery Task - "Anda ditugaskan untuk delivery"

## 🔧 File yang Perlu Dibuat/Update

### Migrations:
1. `add_weighing_fields_to_orders_table.php`
2. `add_midtrans_fields_to_orders_table.php`
3. `add_courier_fields_to_orders_table.php`
4. `create_order_history_table.php`

### Controllers:
1. `Admin/OrderWeighingController.php` - Input berat
2. `Admin/CourierAssignmentController.php` - Assign kurir
3. `Customer/PaymentController.php` - Midtrans payment
4. `MidtransCallbackController.php` - Handle callback
5. `Employee/TaskController.php` - Kurir tasks

### Views:
1. `admin/orders/weighing.blade.php` - Form input berat
2. `admin/orders/assign-courier.blade.php` - Form assign kurir
3. `customer/orders/payment.blade.php` - Halaman pembayaran
4. `employee/tasks/index.blade.php` - Daftar tugas kurir

### Routes:
```php
// Admin Routes
Route::post('/admin/orders/{order}/weigh', 'OrderWeighingController@store');
Route::post('/admin/orders/{order}/assign-pickup', 'CourierAssignmentController@assignPickup');
Route::post('/admin/orders/{order}/assign-delivery', 'CourierAssignmentController@assignDelivery');

// Customer Routes
Route::get('/customer/orders/{order}/payment', 'PaymentController@show');
Route::post('/customer/orders/{order}/pay', 'PaymentController@process');

// Midtrans Callback
Route::post('/midtrans/notification', 'MidtransCallbackController@handle');

// Employee Routes
Route::get('/employee/tasks', 'TaskController@index');
Route::post('/employee/tasks/{order}/pickup-complete', 'TaskController@completePickup');
Route::post('/employee/tasks/{order}/delivery-complete', 'TaskController@completeDelivery');
```

## 📝 Implementation Checklist

### Phase 1: Database & Models
- [ ] Create migrations for new fields
- [ ] Update Order model with relationships
- [ ] Create OrderHistory model
- [ ] Seed sample data

### Phase 2: Admin Features
- [ ] Input Penimbangan form & logic
- [ ] Auto-calculate total price
- [ ] Assign Kurir Pickup
- [ ] Assign Kurir Delivery
- [ ] Update order status workflow

### Phase 3: Midtrans Integration
- [ ] Install Midtrans package
- [ ] Create payment controller
- [ ] Implement Snap payment
- [ ] Handle callback/notification
- [ ] Update payment status

### Phase 4: Customer Features
- [ ] Update order creation (no weight)
- [ ] Payment page with Midtrans
- [ ] Order tracking timeline
- [ ] Digital invoice

### Phase 5: Employee/Kurir Features
- [ ] Task list (pickup & delivery)
- [ ] Update status buttons
- [ ] Upload bukti foto

### Phase 6: Notifications
- [ ] Email notifications
- [ ] WhatsApp notifications (optional)
- [ ] In-app notifications

### Phase 7: Testing
- [ ] Test complete flow end-to-end
- [ ] Test Midtrans sandbox
- [ ] Test all status transitions
- [ ] Test notifications

## 🚀 Quick Start Implementation

Saya akan mulai implementasi dari:
1. **Database migrations** - Update schema
2. **Admin weighing feature** - Input berat & hitung harga
3. **Midtrans integration** - Payment gateway
4. **Order status workflow** - Complete flow

Apakah Anda ingin saya mulai implementasi sekarang?
