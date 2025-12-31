# Payment Management - Quick Reference Guide

## 🚀 Quick Start

### Accessing the Payment Module
Navigate to: `http://your-domain/admin/payments`

---

## 📋 Common Tasks

### 1. Recording a New Payment

**Steps:**
1. Click **"Tambah Pembayaran Baru"** button
2. Select the **Order** from dropdown
   - Shows: Order Number - Customer Name - Total Amount
   - Displays remaining balance if partially paid
3. Enter **Jumlah Pembayaran** (payment amount)
   - Auto-fills with remaining balance
   - Can enter partial amount
4. Select **Metode Pembayaran**:
   - Cash (Tunai)
   - Transfer Bank
   - E-Wallet
5. Set **Tanggal Pembayaran** (defaults to today)
6. Add **Catatan** (optional)
   - Example: "Bayar via BCA, bukti transfer dikirim WA"
7. Click **"Simpan Pembayaran"**

**Result:**
- ✅ Payment is recorded
- ✅ Order payment status automatically updates
- ✅ Success message appears
- ✅ Redirects to payment list

---

### 2. Editing an Existing Payment

**Steps:**
1. Find the payment in the list
2. Click the **Edit** button (pen icon)
3. Modify the fields as needed
4. Click **"Perbarui Pembayaran"**

**Result:**
- ✅ Payment is updated
- ✅ Order payment status recalculates
- ✅ If order changed, both old and new order status update

---

### 3. Deleting a Payment

**Steps:**
1. Find the payment in the list
2. Click the **Delete** button (trash icon)
3. Confirm deletion in the dialog

**Result:**
- ✅ Payment is removed
- ✅ Order payment status recalculates
- ✅ Success message appears

---

### 4. Viewing Order Details

**Steps:**
1. Find the payment in the list
2. Click the **View** button (eye icon)

**Result:**
- ✅ Redirects to order detail page
- ✅ Shows full order information

---

### 5. Filtering Payments

**By Date Range:**
- Select preset: Hari ini, Minggu ini, Bulan ini, Semua Waktu
- Or select "Rentang Tanggal" and choose custom dates

**By Payment Method:**
- Select: Cash, Transfer, E-Wallet, or Semua Metode

**By Payment Status:**
- Belum Lunas (Unpaid)
- Bayar Sebagian (Partial)
- Lunas (Paid)

**By Search:**
- Enter order number, customer name, or phone

**Apply Filters:**
- Click **"Filter"** button
- Click **"Reset"** to clear all filters

---

## 💡 Understanding Payment Status

### Status Badges in Table

| Badge Color | Status | Meaning |
|-------------|--------|---------|
| 🟢 Green | **Lunas** | Fully paid (total payments ≥ order total) |
| 🟡 Yellow | **Bayar Sebagian** | Partially paid (0 < payments < order total) |
| 🔴 Red | **Belum Lunas** | Unpaid (no payments yet) |

### How Status is Calculated

The system automatically calculates payment status based on:

```
Total Paid = Sum of all payments for the order
Order Total = final_amount from order

If Total Paid >= Order Total → Lunas (Paid)
If 0 < Total Paid < Order Total → Bayar Sebagian (Partial)
If Total Paid == 0 → Belum Lunas (Unpaid)
```

**Status updates automatically when you:**
- ✅ Create a new payment
- ✅ Edit an existing payment
- ✅ Delete a payment

---

## 📊 KPI Cards Explained

### 1. Total Pembayaran
- **What it shows:** Sum of all payment amounts in the filtered period
- **Use case:** See total revenue received
- **Icon:** Orange money bill

### 2. Jumlah Transaksi
- **What it shows:** Count of payment transactions
- **Use case:** Track number of payments processed
- **Icon:** Green receipt

### 3. Total Belum Lunas
- **What it shows:** Sum of unpaid order amounts
- **Use case:** Track outstanding receivables
- **Icon:** Blue warning triangle

### 4. Order Lunas
- **What it shows:** Count of fully paid orders
- **Use case:** See how many orders are complete
- **Icon:** Purple check circle

---

## 🎯 Best Practices

### Recording Payments

1. **Record payments immediately** when received
2. **Use correct payment method** for accurate reporting
3. **Add notes** for bank transfers (include bank name, transfer time)
4. **Verify amount** matches what customer paid
5. **Check order status** updates correctly after recording

### Partial Payments

1. **Record each payment separately** as received
2. **System automatically tracks** total paid vs. order total
3. **Status updates** from "Belum Lunas" → "Bayar Sebagian" → "Lunas"
4. **Remaining balance** shown when selecting order

### Corrections

1. **Edit payment** if amount was recorded incorrectly
2. **Delete and recreate** if major changes needed
3. **Always verify** order status after corrections
4. **Add notes** explaining corrections

---

## 🔍 Troubleshooting

### Problem: Can't find an order in the create payment form

**Solution:**
- Only orders with status "Belum Lunas" or "Bayar Sebagian" appear
- Fully paid orders don't show in the dropdown
- Check if order is already fully paid

### Problem: Payment amount doesn't match remaining balance

**Solution:**
- Customer may be paying partial amount
- Enter actual amount received
- System will update status to "Bayar Sebagian"
- Customer can pay remainder later

### Problem: Order status not updating

**Solution:**
- Refresh the page
- Check if payment was saved successfully
- Verify payment amount is correct
- Contact system admin if issue persists

### Problem: Need to void a payment

**Solution:**
- Use the **Delete** button
- System automatically recalculates order status
- Order will revert to previous payment status
- Add a note in the order explaining the void

---

## 📱 Mobile Usage

### On Mobile Devices:
- ✅ All filters stack vertically
- ✅ KPI cards show one per row
- ✅ Table scrolls horizontally
- ✅ Buttons are full width
- ✅ Forms are optimized for touch

### Tips for Mobile:
- Use landscape mode for better table viewing
- Filters work the same as desktop
- All features are fully functional

---

## 🔐 Permissions

**Who can access:**
- ✅ Admin
- ✅ Owner

**Who cannot access:**
- ❌ Employee
- ❌ Customer

---

## 💬 Common Scenarios

### Scenario 1: Customer Pays Full Amount

1. Customer orders laundry for Rp 100,000
2. Customer pays Rp 100,000 cash
3. Record payment:
   - Order: Select the order
   - Amount: Rp 100,000
   - Method: Cash
   - Date: Today
4. **Result:** Order status → "Lunas" ✅

### Scenario 2: Customer Pays Partial Amount

1. Customer orders laundry for Rp 100,000
2. Customer pays Rp 50,000 cash (down payment)
3. Record first payment:
   - Amount: Rp 50,000
   - Method: Cash
4. **Result:** Order status → "Bayar Sebagian" 🟡
5. Later, customer pays remaining Rp 50,000
6. Record second payment:
   - Amount: Rp 50,000
   - Method: Transfer
7. **Result:** Order status → "Lunas" ✅

### Scenario 3: Customer Pays via Transfer

1. Customer transfers Rp 75,000 to bank
2. Record payment:
   - Amount: Rp 75,000
   - Method: Transfer Bank
   - Notes: "Transfer BCA 14:30, bukti via WA"
3. **Result:** Payment recorded with notes ✅

### Scenario 4: Correcting a Mistake

1. Accidentally recorded Rp 100,000 instead of Rp 10,000
2. Click **Edit** button on the payment
3. Change amount to Rp 10,000
4. Click **"Perbarui Pembayaran"**
5. **Result:** Payment corrected, order status recalculated ✅

---

## 📈 Reporting Tips

### Daily Cash Reconciliation
1. Filter by "Hari ini"
2. Filter by "Cash" method
3. Check "Total Pembayaran" KPI
4. Compare with physical cash in drawer

### Weekly Revenue Report
1. Filter by "Minggu ini"
2. Check "Total Pembayaran" KPI
3. Review "Jumlah Transaksi"
4. Export data if needed

### Outstanding Receivables
1. Filter by "Belum Lunas" status
2. Check "Total Belum Lunas" KPI
3. Review list of unpaid orders
4. Follow up with customers

---

## ⌨️ Keyboard Shortcuts

- **Tab:** Navigate between form fields
- **Enter:** Submit form (when focused on submit button)
- **Esc:** Close confirmation dialogs

---

## 📞 Need Help?

If you encounter any issues:
1. Check this guide first
2. Verify your internet connection
3. Refresh the page
4. Clear browser cache
5. Contact system administrator

---

**Happy Managing! 💳✨**
