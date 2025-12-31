# 🎯 Implementation Plan - Banner Promo, Notifications & Profile Fix

## ✅ **DONE: Profile Fix**
- Route `customer.profile.password` added
- Method `updatePassword` already exists in ProfileController
- **Status:** FIXED ✅

---

## 📋 **TODO: 3 Major Features**

### **1. Banner Promo Carousel** 🎨
**Requirements:**
- Carousel banner di customer dashboard
- Auto-slide dengan dots indicator
- CMS di admin dashboard untuk manage banners
- Upload image, title, description, CTA button
- Active/inactive status
- Sort order

**Implementation:**
1. **Database Migration** - `promo_banners` table
2. **Model** - `PromoBanner.php`
3. **Admin Controller** - `PromoBannerController.php`
4. **Admin Views** - CRUD pages
5. **Customer Component** - Carousel component
6. **Routes** - Admin routes for CRUD

**Files to Create:**
- `database/migrations/xxxx_create_promo_banners_table.php`
- `app/Models/PromoBanner.php`
- `app/Http/Controllers/Admin/PromoBannerController.php`
- `resources/views/admin/promo-banners/index.blade.php`
- `resources/views/admin/promo-banners/create.blade.php`
- `resources/views/admin/promo-banners/edit.blade.php`
- `resources/views/customer/partials/promo-carousel.blade.php`

---

### **2. Real Notifications System** 🔔
**Requirements:**
- Notifications from order transactions (status changes)
- Admin blast notifications
- Real-time badge count
- Mark as read functionality
- Filter by type (all, orders, promos)

**Implementation:**
1. **Database Migration** - `notifications` table
2. **Model** - `Notification.php`
3. **Admin Controller** - `NotificationController.php` (for blast)
4. **Customer Controller** - `NotificationController.php` (for viewing)
5. **Event Listeners** - Auto-create notifications on order status change
6. **Admin Views** - Blast notification page
7. **Customer Views** - Already created, need to connect to real data

**Files to Create:**
- `database/migrations/xxxx_create_notifications_table.php`
- `app/Models/Notification.php`
- `app/Http/Controllers/Admin/NotificationController.php`
- `app/Http/Controllers/Customer/NotificationController.php`
- `app/Events/OrderStatusChanged.php`
- `app/Listeners/CreateOrderNotification.php`
- `resources/views/admin/notifications/create.blade.php`

**Files to Update:**
- `resources/views/customer/notifications.blade.php` - Connect to DB
- `app/Http/Controllers/Customer/OrderController.php` - Fire events
- `routes/web.php` - Add routes

---

### **3. Profile Page Enhancement** 👤
**Status:** Already working, just needed route fix ✅

---

## 🚀 **Implementation Order**

### **Priority 1: Profile Fix** ✅ DONE
- Route added
- Already working

### **Priority 2: Banner Promo Carousel** 
- Most visible feature
- Enhances UX immediately
- ~2-3 hours work

### **Priority 3: Real Notifications**
- Complex feature
- Requires event system
- ~3-4 hours work

---

## 📊 **Estimated Time**
- Profile Fix: ✅ Done (5 min)
- Banner Promo: 2-3 hours
- Notifications: 3-4 hours
- **Total: 5-7 hours**

---

## 🎯 **Next Steps**

**Option 1: Do Everything Now** (5-7 hours)
- Complete all features in one go
- Fully functional system

**Option 2: Incremental** (Recommended)
- Step 1: Banner Promo (2-3 hours)
- Step 2: Notifications (3-4 hours)
- Test between steps

**Option 3: Quick MVP**
- Banner Promo with basic CMS (1 hour)
- Notifications with static data (30 min)
- Enhance later

---

Mau saya lanjutkan dengan option mana? Atau langsung implement semua sekarang?
