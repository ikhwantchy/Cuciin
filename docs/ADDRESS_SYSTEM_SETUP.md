# 🗺️ ADDRESS MANAGEMENT SYSTEM - SETUP GUIDE

## ✅ **What's Been Created:**

### **1. Database**
- ✅ Migration: `2025_12_05_000010_create_customer_addresses_table.php`
- ✅ Model: `CustomerAddress.php`
- ✅ Relationship added to `Customer.php`

### **2. Controller**
- ✅ `AddressController.php` with full CRUD
- ✅ Set default address functionality

### **3. Views**
- ✅ `addresses/index.blade.php` - List addresses (Gojek-style)
- ✅ `addresses/create.blade.php` - Add new address with map
- ✅ `addresses/edit.blade.php` - Edit address with map

### **4. Routes**
- ✅ Resource routes for addresses
- ✅ Custom route for set-default

---

## 🔑 **GOOGLE MAPS API SETUP:**

### **Step 1: Get API Key**

1. Go to: https://console.cloud.google.com/
2. Create new project or select existing
3. Enable APIs:
   - **Maps JavaScript API**
   - **Geocoding API**
   - **Places API**
4. Create API Key
5. (Optional) Restrict API key to your domain

### **Step 2: Add API Key to Views**

Replace `YOUR_GOOGLE_MAPS_API_KEY` in these files:

**File 1:** `resources/views/customer/addresses/create.blade.php`
```html
Line 112:
<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY_HERE&libraries=places"></script>
```

**File 2:** `resources/views/customer/addresses/edit.blade.php`
```html
Line 112:
<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY_HERE&libraries=places"></script>
```

**File 3:** `resources/views/customer/addresses/index.blade.php`
```html
Line 75:
<img src="https://maps.googleapis.com/maps/api/staticmap?center={{ $address->latitude }},{{ $address->longitude }}&zoom=15&size=600x200&markers=color:red%7C{{ $address->latitude }},{{ $address->longitude }}&key=YOUR_API_KEY_HERE"
```

---

## 🚀 **DEPLOYMENT STEPS:**

### **1. Run Migration**
```bash
php artisan migrate
```

### **2. Clear Cache**
```bash
php artisan route:clear
php artisan view:clear
```

### **3. Test the Feature**
1. Login as customer
2. Go to: `/customer/addresses`
3. Click "Tambah Alamat Baru"
4. Allow location access
5. Click on map or drag marker
6. Fill form and save

---

## 📋 **FEATURES:**

### **Address List Page:**
- ✅ Card-based layout (Gojek-style)
- ✅ Color-coded labels (Rumah, Kantor, Kost, etc)
- ✅ Default address badge
- ✅ 3-dot menu (Edit, Set Default, Delete)
- ✅ Map preview (static image)
- ✅ Empty state

### **Add/Edit Address:**
- ✅ Interactive Google Maps
- ✅ Click to set location
- ✅ Drag marker to adjust
- ✅ Current location button
- ✅ Auto-fill address from coordinates (reverse geocoding)
- ✅ Label selection (5 options with icons)
- ✅ Full address form
- ✅ Set as default checkbox

### **Map Features:**
- ✅ Click on map to set pin
- ✅ Draggable marker
- ✅ Current location detection
- ✅ Reverse geocoding (coordinates → address)
- ✅ Auto-fill district, city, province, postal code

---

## 🎨 **UI DESIGN:**

### **Label Icons & Colors:**
- 🏠 **Rumah** - Green (#10b981)
- 💼 **Kantor** - Blue (#3b82f6)
- 🏢 **Kost** - Orange (#f59e0b)
- 🏢 **Apartemen** - Purple (#8b5cf6)
- 📍 **Lainnya** - Gray (#6b7280)

### **Mobile Optimized:**
- ✅ Responsive grid layouts
- ✅ Touch-friendly buttons
- ✅ Full-width map on mobile
- ✅ Stacked form fields

---

## 🔗 **NEXT STEPS:**

### **Integration with Order Flow:**

To use addresses in order creation, update `orders/create.blade.php`:

```blade
{{-- Address Selection --}}
<div class="customer-card">
    <h3 class="customer-card-title">Alamat Penjemputan</h3>
    
    @php
        $addresses = auth()->user()->customer->addresses;
        $defaultAddress = $addresses->where('is_default', true)->first();
    @endphp
    
    @if($addresses->count() > 0)
        <select name="address_id" class="form-control" required>
            @foreach($addresses as $addr)
                <option value="{{ $addr->id }}" {{ $defaultAddress && $defaultAddress->id == $addr->id ? 'selected' : '' }}>
                    {{ $addr->label }} - {{ $addr->full_address }}
                </option>
            @endforeach
        </select>
        <a href="{{ route('customer.addresses.create') }}" style="font-size: 0.875rem; color: #10b981;">
            + Tambah alamat baru
        </a>
    @else
        <p>Belum ada alamat tersimpan</p>
        <a href="{{ route('customer.addresses.create') }}" class="btn-primary">
            Tambah Alamat
        </a>
    @endif
</div>
```

---

## ⚠️ **IMPORTANT NOTES:**

1. **Google Maps API Key:**
   - Free tier: 28,000 map loads/month
   - After that: $7 per 1,000 loads
   - Set billing limits in Google Cloud Console

2. **API Key Security:**
   - Restrict to your domain
   - Don't commit to public repos
   - Consider using environment variables

3. **Geocoding Limits:**
   - Free tier: 40,000 requests/month
   - Consider caching results

---

## 🧪 **TESTING CHECKLIST:**

- [ ] Run migration successfully
- [ ] Access `/customer/addresses`
- [ ] See empty state
- [ ] Click "Tambah Alamat Baru"
- [ ] Map loads correctly
- [ ] Click "Gunakan Lokasi Saat Ini" works
- [ ] Click on map sets marker
- [ ] Drag marker updates location
- [ ] Address auto-fills from coordinates
- [ ] Save address successfully
- [ ] See address in list
- [ ] Edit address works
- [ ] Set as default works
- [ ] Delete address works
- [ ] Map preview shows in list

---

## 📱 **MOBILE TESTING:**

- [ ] Map is touch-friendly
- [ ] Marker is draggable on mobile
- [ ] Current location button works
- [ ] Form fields are accessible
- [ ] Label selection works
- [ ] Save button is visible

---

**All files created! Just need to:**
1. ✅ Run migration
2. ✅ Add Google Maps API key
3. ✅ Test the feature

🎉 **Address Management System Ready!**
