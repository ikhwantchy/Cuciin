# Dokumentasi Update Tema Warna - LaundryPro

## 📋 Ringkasan Perubahan

Tema warna aplikasi customer telah diperbarui untuk mencocokkan desain banner dengan skema warna:
- **Warna Utama**: Emerald/Teal (#16A085, #1ABC9C)
- **Warna Sekunder**: Deep Blue (#0A2472, #1E3A8A)
- **Aksen**: Orange, Pink, Purple, Gray (untuk variasi layanan)

## 🎨 Perubahan Detail

### 1. **Header Customer** (`resources/css/customer.css`)
- Background: Gradien emerald/teal `linear-gradient(135deg, #16A085, #1ABC9C)`
- Logo: Warna putih untuk kontras
- Navigation links: Putih dengan transparansi
- Shadow: Emerald dengan opacity

### 2. **Tombol Primary**
- Background: Gradien emerald/teal
- Hover: Gradien lebih gelap dengan transform dan shadow
- Transisi: Smooth animation

### 3. **Sidebar & Logo**
- Logo icon: Gradien emerald/teal
- Active state dot: Emerald
- User avatar: Gradien emerald/teal

### 4. **Form Elements**
- Focus border: Emerald
- Focus shadow: Emerald dengan opacity

### 5. **Promotional Banner** (Baru)
Ditambahkan class baru untuk banner promo:
```css
.promo-banner
.promo-content
.promo-title
.promo-subtitle
.promo-brand
.promo-image
```

### 6. **Service Cards** (Baru)
Ditambahkan class untuk kartu layanan dengan berbagai warna:
```css
.service-grid
.service-card
.service-icon
.service-card.secondary (deep blue)
.service-card.accent (orange)
.service-card.pink
.service-card.purple
.service-card.gray
```

### 7. **Quick Actions** (`resources/views/customer/partials/quick-actions.blade.php`)
- "Pesan Baru": Emerald/Teal gradient
- "Lacak Pesanan": Deep Blue gradient
- Layanan lain: Tetap dengan warna yang sesuai

### 8. **Promo Carousel** (`resources/views/customer/partials/promo-carousel.blade.php`)
- CTA Button: Emerald/Teal gradient
- Hover effect: Lebih gelap dengan shadow

## 📁 File yang Dimodifikasi

1. `resources/css/customer.css` - Update tema warna utama
2. `resources/views/customer/partials/promo-carousel.blade.php` - Update CTA button
3. `resources/views/customer/partials/quick-actions.blade.php` - Update action buttons

## 🎯 Palet Warna Lengkap

### Primary Colors
- **Emerald Light**: `#1ABC9C`
- **Emerald**: `#16A085`
- **Emerald Dark**: `#138D75`
- **Emerald Darker**: `#17A589`

### Secondary Colors
- **Deep Blue Dark**: `#0A2472`
- **Deep Blue**: `#1E3A8A`

### Accent Colors
- **Orange**: `#f59e0b` → `#f97316`
- **Pink**: `#ec4899` → `#f43f5e`
- **Purple**: `#8b5cf6` → `#a855f7`
- **Gray**: `#64748b` → `#475569`
- **Red (Badge)**: `#ef4444`

### Background Colors
- **Light Background**: `#e8f8f5` (emerald tint)
- **Card Background**: `#ffffff`
- **Page Background**: `#f3f4f6`

## 💡 Cara Menggunakan

### Untuk Banner Promo:
```html
<div class="promo-banner">
    <div class="promo-content">
        <h2 class="promo-title">Diskon 30%</h2>
        <p class="promo-subtitle">Khusus pengguna baru</p>
        <div class="promo-brand">
            <span class="promo-brand-icon">👑</span>
            <span>Cleanly</span>
        </div>
    </div>
    <div class="promo-image">
        <img src="..." alt="Promo">
    </div>
</div>
```

### Untuk Service Cards:
```html
<div class="service-grid">
    <div class="service-card">
        <div class="service-icon">
            <i class="fas fa-plus"></i>
        </div>
        <h3 class="service-title">Pesan Baru</h3>
        <span class="service-badge">BARU</span>
    </div>
    
    <div class="service-card secondary">
        <div class="service-icon">
            <i class="fas fa-box"></i>
        </div>
        <h3 class="service-title">Lacak Pesanan</h3>
    </div>
    
    <!-- Tambahkan class: accent, pink, purple, gray untuk variasi -->
</div>
```

## 🔄 Responsive Design

Semua komponen sudah responsive dengan breakpoint:
- **Desktop**: > 768px
- **Tablet**: 480px - 768px
- **Mobile**: < 480px

## ✅ Checklist Implementasi

- [x] Update warna header
- [x] Update warna logo dan navigasi
- [x] Update tombol primary
- [x] Update sidebar dan avatar
- [x] Update form focus states
- [x] Tambah style banner promo
- [x] Tambah style service cards
- [x] Update quick actions
- [x] Update promo carousel CTA
- [x] Responsive design

## 🚀 Testing

Untuk melihat perubahan:
1. Compile CSS: `npm run dev` atau `npm run build`
2. Clear cache: `php artisan cache:clear`
3. Refresh browser dengan Ctrl+F5
4. Akses halaman customer dashboard

## 📝 Catatan

- Semua gradien menggunakan `135deg` untuk konsistensi
- Shadow menggunakan warna yang sesuai dengan background
- Hover effects menggunakan `transform: translateY(-1px)` untuk efek subtle
- Semua transisi menggunakan `0.2s` atau `0.3s` untuk smooth animation
