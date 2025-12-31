# WIZARD FIXES - IMPLEMENTATION PLAN

## 🔧 MASALAH & SOLUSI

### 1. UI BERANTAKAN
**Masalah:**
- Layout tidak rapi
- Spacing tidak konsisten
- Mobile view kurang optimal

**Solusi:**
- Perbaiki CSS untuk mobile-first
- Tambahkan proper spacing
- Fix responsive breakpoints
- Gunakan flexbox/grid yang lebih baik

---

### 2. WAKTU PENJEMPUTAN - RENTANG WAKTU
**Masalah:**
- Waktu slot tetap (06:00, 08:30, dll)
- Tidak ada rentang waktu

**Solusi:**
Ubah dari:
```html
<div class="time-slot" onclick="selectTime('06:00')">06:00 AM</div>
```

Menjadi:
```html
<div class="time-slot" onclick="selectTime('08:00')">08:00 - 10:00 (Pagi)</div>
<div class="time-slot" onclick="selectTime('10:00')">10:00 - 12:00 (Siang)</div>
<div class="time-slot" onclick="selectTime('13:00')">13:00 - 15:00 (Siang)</div>
<div class="time-slot" onclick="selectTime('15:00')">15:00 - 17:00 (Sore)</div>
<div class="time-slot" onclick="selectTime('17:00')">17:00 - 19:00 (Sore)</div>
```

---

### 3. FORM TIDAK TERSIMPAN
**Masalah:**
- Setelah submit kembali ke awal
- Data tidak tersimpan
- Validation error

**Solusi:**
- Pastikan semua field name sesuai dengan validation di controller
- Tambahkan error handling
- Fix form action URL
- Tambahkan loading state saat submit

**Controller Validation:**
```php
$validated = $request->validate([
    'service_id' => 'required|exists:services,id',
    'address_id' => 'required|exists:customer_addresses,id',
    'pickup_date' => 'required|date|after_or_equal:today',
    'pickup_time' => 'required|string',
    'notes' => 'nullable|string|max:500',
]);
```

**Form Fields yang Harus Ada:**
- ✅ service_id (hidden input)
- ✅ address_id (hidden input)
- ✅ pickup_date (hidden input)
- ✅ pickup_time (hidden input)
- ✅ notes (textarea)

---

### 4. ADD ADDRESS REDIRECT
**Masalah:**
- Setelah save alamat → redirect ke address index
- Harus buka ulang tab order
- Data wizard hilang

**Solusi:**

**A. Update Link "Tambah Alamat":**
```blade
<button type="button" class="btn-add-address" 
    onclick="window.location.href='{{ route('customer.addresses.create', ['redirect' => 'order_create']) }}'">
    <i class="fas fa-plus"></i> Tambah Alamat Baru
</button>
```

**B. Simpan State Wizard di Session:**
Sebelum redirect ke add address, simpan state wizard:
```javascript
function saveWizardState() {
    sessionStorage.setItem('wizardState', JSON.stringify({
        service: selectedData.service,
        date: selectedData.date,
        time: selectedData.time,
        currentStep: currentStep
    }));
}

// Restore state saat kembali
function restoreWizardState() {
    const savedState = sessionStorage.getItem('wizardState');
    if (savedState) {
        const state = JSON.parse(savedState);
        // Restore selections
        if (state.service) {
            selectService(state.service);
        }
        // ... restore lainnya
        sessionStorage.removeItem('wizardState');
    }
}
```

**C. Alternative: URL Parameters:**
Simpan state di URL saat redirect:
```
/customer/addresses/create?redirect=order_create&service=1&date=2024-03-15&time=08:00
```

---

## 📝 IMPLEMENTATION CHECKLIST

### Phase 1: Fix UI
- [ ] Perbaiki container width & padding
- [ ] Fix responsive breakpoints
- [ ] Improve spacing & typography
- [ ] Fix button sizes untuk mobile
- [ ] Improve card layouts

### Phase 2: Fix Time Slots
- [ ] Ubah time slots jadi rentang waktu
- [ ] Update JavaScript selectTime()
- [ ] Update summary display

### Phase 3: Fix Form Submission
- [ ] Pastikan semua hidden inputs ada
- [ ] Tambahkan error handling
- [ ] Tambahkan loading state
- [ ] Test validation
- [ ] Test submission success

### Phase 4: Fix Add Address Flow
- [ ] Tambahkan redirect parameter
- [ ] Implement state saving (sessionStorage)
- [ ] Implement state restore
- [ ] Test full flow

---

## 🚀 QUICK FIX - PRIORITY

**HIGHEST PRIORITY (Fix Dulu):**
1. Form submission (agar data tersimpan)
2. Time slots (ubah ke rentang)

**MEDIUM PRIORITY:**
3. Add address redirect

**LOW PRIORITY:**
4. UI polish

---

## 💻 CODE CHANGES NEEDED

### 1. Wizard View (create-wizard.blade.php)

**Time Slots Section (Line ~300):**
```blade
{{-- OLD --}}
<div class="time-slot" onclick="selectTime('06:00')">06:00 AM</div>

{{-- NEW --}}
<div class="time-slot" onclick="selectTime('08:00')">
    <div class="time-range">08:00 - 10:00</div>
    <div class="time-label">Pagi</div>
</div>
```

**Hidden Inputs (Before closing form tag):**
```blade
<input type="hidden" name="service_id" id="selected_service_id" required>
<input type="hidden" name="address_id" id="selected_address_id" required>
<input type="hidden" name="pickup_date" id="selected_pickup_date" required>
<input type="hidden" name="pickup_time" id="selected_pickup_time" required>
```

**Add Address Button:**
```blade
<button type="button" class="btn-add-address" onclick="goToAddAddress()">
    <i class="fas fa-plus"></i> Tambah Alamat Baru
</button>

<script>
function goToAddAddress() {
    // Save current state
    saveWizardState();
    // Redirect
    window.location.href = '{{ route("customer.addresses.create", ["redirect" => "order_create"]) }}';
}
</script>
```

---

## ✅ TESTING PLAN

### Test 1: Form Submission
1. Pilih service
2. Pilih date & time
3. Pilih address
4. Review
5. Submit
6. **Expected:** Redirect ke order detail (bukan kembali ke wizard)
7. **Expected:** Order tersimpan di database

### Test 2: Add Address Flow
1. Di wizard step 3
2. Klik "Tambah Alamat"
3. Isi form alamat
4. Save
5. **Expected:** Kembali ke wizard step 3
6. **Expected:** Alamat baru muncul di list
7. **Expected:** Selection sebelumnya (service, date, time) masih ada

### Test 3: Validation
1. Submit tanpa pilih service
2. **Expected:** Error message, stay di step 1
3. Submit tanpa pilih date
4. **Expected:** Error message, stay di step 2

---

## 🎯 FINAL RESULT

Setelah semua fix:
- ✅ UI rapi & responsive
- ✅ Time slots jadi rentang waktu
- ✅ Form submission working
- ✅ Add address flow seamless
- ✅ State preservation
- ✅ Error handling
- ✅ Loading states

---

**Status:** READY TO IMPLEMENT
**Estimated Time:** 2-3 hours
**Priority:** HIGH
