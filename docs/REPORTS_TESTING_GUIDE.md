# Reports Module - Quick Testing Guide

## 🧪 Testing Steps

### 1. Access the Reports Page
```
Navigate to: http://your-domain/admin/reports
```

**Expected Result:**
- ✅ Page loads without errors
- ✅ Shows "Laporan" header with subtitle
- ✅ Filter card is visible
- ✅ 4 KPI cards display with default data (current month)
- ✅ Chart renders with data
- ✅ Status summary shows counts
- ✅ Table displays orders (if any exist)

---

### 2. Test Date Range Filters

#### Test "Hari ini" (Today)
1. Select "Hari ini" from date range dropdown
2. Click "Filter" button

**Expected:**
- ✅ KPI cards update to show today's data
- ✅ Chart shows only today's data point
- ✅ Table shows only today's orders
- ✅ Period display shows today's date

#### Test "Minggu ini" (This Week)
1. Select "Minggu ini"
2. Click "Filter"

**Expected:**
- ✅ Data updates to current week (Monday-Sunday)
- ✅ Chart shows 7 data points
- ✅ All metrics reflect week's data

#### Test "Rentang Tanggal" (Custom Range)
1. Select "Rentang Tanggal"
2. Notice "Dari" and "Sampai" date inputs appear
3. Select a custom date range
4. Click "Filter"

**Expected:**
- ✅ Date inputs become visible
- ✅ Data updates to selected range
- ✅ Chart shows data for selected period

---

### 3. Test Status Filters

#### Test Order Status Filter
1. Select "completed" from Status Order dropdown
2. Click "Filter"

**Expected:**
- ✅ Table shows only completed orders
- ✅ Total Orders count reflects completed orders only
- ✅ Chart data updates accordingly

#### Test Payment Status Filter
1. Select "paid" from Status Pembayaran dropdown
2. Click "Filter"

**Expected:**
- ✅ Table shows only paid orders
- ✅ Revenue metrics update
- ✅ Chart reflects paid orders only

---

### 4. Test Service & Employee Filters

#### Test Service Filter
1. Select a service from Layanan dropdown
2. Click "Filter"

**Expected:**
- ✅ Table shows only orders with selected service
- ✅ Metrics update accordingly

#### Test Employee Filter
1. Select an employee from Karyawan dropdown
2. Click "Filter"

**Expected:**
- ✅ Table shows only orders handled by selected employee
- ✅ Metrics update

---

### 5. Test Keyword Search
1. Enter an order number in search field
2. Click "Filter"

**Expected:**
- ✅ Table shows matching order(s)
- ✅ Metrics update

Try also:
- Customer name
- Customer phone number

---

### 6. Test Combined Filters
1. Select "Bulan ini" for date range
2. Select "completed" for status
3. Select "paid" for payment status
4. Select a service
5. Click "Filter"

**Expected:**
- ✅ All filters apply simultaneously
- ✅ Data is correctly filtered
- ✅ Filter values persist in form

---

### 7. Test Reset Button
1. Apply several filters
2. Click "Reset" button

**Expected:**
- ✅ Redirects to `/admin/reports` without parameters
- ✅ All filters clear
- ✅ Shows default data (current month)

---

### 8. Test Export Functionality

#### Basic Export
1. Click "Unduh Laporan" button (top right or in table header)

**Expected:**
- ✅ CSV file downloads
- ✅ Filename format: `laporan-laundrypro-YYYYMMDD-HHmm.csv`
- ✅ File opens in Excel without encoding issues
- ✅ Contains all orders from current view

#### Export with Filters
1. Apply some filters
2. Click "Unduh Laporan"

**Expected:**
- ✅ Exported data matches filtered view
- ✅ Only filtered orders are included
- ✅ All columns are present:
  - Kode Order
  - Tanggal Order
  - Pelanggan
  - Telepon
  - Layanan
  - Kasir/Karyawan
  - Status Order
  - Status Pembayaran
  - Total (Rp)
  - Tanggal Selesai
  - Metode Pembayaran
  - Catatan

---

### 9. Test KPI Calculations

Verify the following metrics are calculated correctly:

#### Total Pendapatan
- ✅ Sum of all `payments.amount` where `status = 'paid'`
- ✅ Within selected date range
- ✅ Formatted as Rupiah

#### Total Order
- ✅ Count of all orders in date range
- ✅ Respects all active filters

#### Rata-rata Nilai Order
- ✅ Total Revenue ÷ Total Orders
- ✅ Shows 0 if no orders

#### Pelanggan Baru
- ✅ Count of customers created in date range
- ✅ Based on `customers.created_at`

---

### 10. Test Chart Display

**Verify:**
- ✅ Chart renders without errors
- ✅ Two lines visible (green and blue)
- ✅ Legend shows "Jumlah Order" and "Pendapatan (Rp)"
- ✅ X-axis shows dates in "d M" format
- ✅ Y-axis shows numbers
- ✅ Hover tooltip works
- ✅ Tooltip shows formatted Rupiah for revenue
- ✅ Chart is responsive

---

### 11. Test Status Summary

**Verify:**
- ✅ Shows 5 status types:
  - Menunggu (blue dot)
  - Sedang Dikerjakan (yellow dot)
  - Selesai (green dot)
  - Diantar (blue dot)
  - Dibatalkan (red dot)
- ✅ Counts are accurate
- ✅ Updates when filters change

---

### 12. Test Table Display

**Verify:**
- ✅ All columns display correctly
- ✅ Order number is bold
- ✅ Dates formatted as "d/m/Y"
- ✅ Service shows "Multi Layanan" when order has multiple services
- ✅ Status badges have correct colors:
  - Completed: green
  - Processing: yellow
  - Delivered: blue
  - Pending: blue
  - Cancelled: red
- ✅ Payment status badges:
  - Paid: green
  - Partial: yellow
  - Unpaid: red
- ✅ Total formatted as Rupiah
- ✅ "Detail" button links to order show page

---

### 13. Test Pagination

If you have more than 15 orders:

**Verify:**
- ✅ Pagination links appear
- ✅ Shows "Page 1 of X"
- ✅ Clicking page 2 works
- ✅ Filters persist across pages
- ✅ URL includes page parameter

---

### 14. Test Empty State

1. Apply filters that return no results (e.g., future date range)

**Expected:**
- ✅ Table shows empty state message
- ✅ Icon displays (inbox icon)
- ✅ Message: "Belum ada order pada periode ini."
- ✅ Suggestion: "Coba ubah filter tanggal atau status."

---

### 15. Test Responsive Design

#### Desktop (>1200px)
- ✅ All elements in proper columns
- ✅ KPI cards in 4 columns
- ✅ Chart and status side-by-side

#### Tablet (768-1199px)
- ✅ KPI cards in 2 columns
- ✅ Chart and status stack
- ✅ Table scrolls horizontally if needed

#### Mobile (<768px)
- ✅ All elements stack vertically
- ✅ Filter form inputs stack
- ✅ KPI cards full width
- ✅ Table scrolls horizontally
- ✅ Buttons stack or shrink appropriately

---

### 16. Test Detail Link

1. Click "Detail" button on any order in table

**Expected:**
- ✅ Redirects to `/admin/orders/{id}`
- ✅ Order detail page loads
- ✅ Shows correct order information

---

### 17. Test Performance

**Check:**
- ✅ Page loads in <2 seconds
- ✅ No N+1 query issues (check Laravel Debugbar if installed)
- ✅ Chart renders smoothly
- ✅ Filter submission is fast

---

### 18. Test Data Accuracy

**Manual Verification:**
1. Check database for actual counts
2. Compare with displayed metrics
3. Verify calculations are correct

**SQL Queries to Verify:**
```sql
-- Total Revenue (current month, paid)
SELECT SUM(amount) FROM payments 
WHERE status = 'paid' 
AND payment_date >= '2025-11-01' 
AND payment_date <= '2025-11-30';

-- Total Orders (current month)
SELECT COUNT(*) FROM orders 
WHERE order_date >= '2025-11-01' 
AND order_date <= '2025-11-30';

-- New Customers (current month)
SELECT COUNT(*) FROM customers 
WHERE created_at >= '2025-11-01' 
AND created_at <= '2025-11-30';
```

---

## 🐛 Common Issues & Solutions

### Issue: Page shows 404
**Solution:** Make sure you're logged in as admin/owner

### Issue: No data showing
**Solution:** 
- Check if there are orders in the database
- Try changing date range to "Bulan ini" or wider range

### Issue: Chart not rendering
**Solution:**
- Check browser console for JavaScript errors
- Verify Chart.js is loading from CDN
- Check if `$chartData` has valid data

### Issue: Export downloads empty file
**Solution:**
- Check if orders exist in selected date range
- Verify filters are not too restrictive

### Issue: Filters not working
**Solution:**
- Check if form is submitting (method="GET")
- Verify filter parameters in URL
- Check controller logic

### Issue: Pagination not showing
**Solution:**
- You need more than 15 orders for pagination to appear

---

## ✅ Final Checklist

Before marking as complete:

- [ ] All filters work independently
- [ ] Combined filters work correctly
- [ ] KPI metrics are accurate
- [ ] Chart displays properly
- [ ] Status summary is correct
- [ ] Table shows correct data
- [ ] Pagination works
- [ ] Export creates valid CSV
- [ ] Export respects filters
- [ ] Detail link works
- [ ] Responsive on mobile
- [ ] No console errors
- [ ] No PHP errors
- [ ] Performance is acceptable
- [ ] Styling matches dashboard

---

## 📊 Sample Test Data

If you need to create test data:

```php
// Run in tinker: php artisan tinker

// Create test orders
for ($i = 1; $i <= 50; $i++) {
    $order = \App\Models\Order::create([
        'order_number' => 'ORD-' . str_pad($i, 5, '0', STR_PAD_LEFT),
        'customer_id' => rand(1, 10),
        'employee_id' => rand(1, 5),
        'order_date' => now()->subDays(rand(0, 30)),
        'total_amount' => rand(50000, 500000),
        'final_amount' => rand(50000, 500000),
        'status' => ['pending', 'processing', 'completed', 'delivered'][rand(0, 3)],
        'payment_status' => ['unpaid', 'paid', 'partial'][rand(0, 2)],
    ]);
    
    // Create payment if paid
    if ($order->payment_status === 'paid') {
        \App\Models\Payment::create([
            'order_id' => $order->id,
            'amount' => $order->final_amount,
            'paid_amount' => $order->final_amount,
            'remaining_amount' => 0,
            'payment_method' => 'cash',
            'status' => 'paid',
            'payment_date' => $order->order_date,
        ]);
    }
}
```

---

## 🎉 Success Criteria

The Reports module is working correctly if:

1. ✅ All filters produce expected results
2. ✅ KPI metrics match database reality
3. ✅ Chart visualizes data accurately
4. ✅ Export generates valid CSV with correct data
5. ✅ UI matches admin dashboard style
6. ✅ No errors in browser console or Laravel logs
7. ✅ Responsive design works on all screen sizes
8. ✅ Performance is acceptable (<2s page load)

---

**Happy Testing! 🚀**
