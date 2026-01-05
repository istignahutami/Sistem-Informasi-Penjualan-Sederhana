# 🎨 Panduan Cepat - UI/UX Design System

## Warna Palet (Color Palette)

### Warna Utama
| Nama | Hex Code | Penggunaan |
|------|----------|-----------|
| Primary Dark | #003d7a | Header, Navbar, Primary Buttons, Headings |
| Primary Light | #4da6ff | Hover States, Accents, Borders |
| Primary Light Variant | #99d9ff | Light Borders, Background Accents |
| White | #ffffff | Backgrounds, Button Text |

### Warna Sekunder
| Nama | Hex Code | Penggunaan |
|------|----------|-----------|
| Text Dark | #1a1a1a | Body Text, Main Content |
| Text Gray | #666 | Secondary Text, Descriptions |
| Background Light | #f5f5f5 | Light Backgrounds, Hover States |
| Border Color | #e0e0e0 | Borders, Dividers |

### Warna Status
| Status | Hex Code |
|--------|----------|
| Success | #27ae60 |
| Danger | #e74c3c |
| Warning | #f39c12 |
| Info | #4da6ff |

---

## 🔘 Buttons

### Button Primary
```html
<button class="btn btn-primary">Click Me</button>
```
- Background: #003d7a
- Text: White
- Hover: Darker blue (#002350) + Lift effect

### Button Light
```html
<button class="btn btn-light">Click Me</button>
```
- Background: White
- Border: Dark blue
- Text: Dark blue
- Hover: Light blue background + Light blue text

### Button Outline
```html
<button class="btn btn-outline">Click Me</button>
```
- Background: Transparent
- Border: Light blue
- Text: Light blue
- Hover: Light blue background + White text

### Button Success
```html
<button class="btn btn-success">Click Me</button>
```
- Background: Green (#27ae60)
- Text: White
- Hover: Darker green + Lift effect

### Button Secondary
```html
<button class="btn btn-secondary">Click Me</button>
```
- Background: Gray
- Text: White
- Hover: Darker gray

---

## 🎴 Cards

### Basic Card
```html
<div class="card">
    <h3>Card Title</h3>
    <p>Card content goes here...</p>
</div>
```

**Features:**
- Border: 1px solid #e0e0e0
- Shadow: 0 2px 8px rgba(0,0,0,0.1)
- Padding: 2rem
- Border Radius: 8px
- Hover: Lift + Stronger shadow

---

## 📋 Forms

### Input
```html
<label>Email Address</label>
<input type="email" placeholder="Enter email">
```

**Styling:**
- Border: 1px solid #e0e0e0
- Padding: 0.75rem
- Border Radius: 6px
- Focus: Light blue border + Light blue shadow
- Full width

---

## 📊 Grids

### 3-Column Grid
```html
<div class="grid grid-cols-3">
    <div>Column 1</div>
    <div>Column 2</div>
    <div>Column 3</div>
</div>
```

### 2-Column Grid
```html
<div class="grid grid-cols-2">
    <div>Column 1</div>
    <div>Column 2</div>
</div>
```

### 1-Column Grid
```html
<div class="grid grid-cols-1">
    <div>Full Width</div>
</div>
```

**Features:**
- Gap: 2rem
- Responsive (1 kolom pada mobile)

---

## 🚨 Alerts

### Success Alert
```html
<div class="alert alert-success">Operasi berhasil!</div>
```

### Danger Alert
```html
<div class="alert alert-danger">Terjadi kesalahan!</div>
```

### Warning Alert
```html
<div class="alert alert-warning">Perhatian!</div>
```

### Info Alert
```html
<div class="alert alert-info">Informasi penting</div>
```

---

## 🏷️ Badges

### Primary Badge
```html
<span class="badge badge-primary">Primary</span>
```

### Success Badge
```html
<span class="badge badge-success">Success</span>
```

### Secondary Badge
```html
<span class="badge badge-secondary">Secondary</span>
```

---

## 📱 Responsive Breakpoints

| Breakpoint | Width | Penggunaan |
|-----------|-------|-----------|
| Desktop | >768px | Full layout, 3 columns |
| Tablet | 768px | 2 columns, optimized |
| Mobile | <480px | 1 column, stacked |

### Contoh Media Query:
```css
@media (max-width: 768px) {
    .grid-cols-3 {
        grid-template-columns: 1fr;
    }
}
```

---

## 🎯 Spacing

### Margin Top
- mt-1: 0.25rem
- mt-2: 0.5rem
- mt-3: 0.75rem
- mt-4: 1rem
- mt-6: 1.5rem
- mt-8: 2rem

### Margin Bottom
- mb-1: 0.25rem
- mb-2: 0.5rem
- mb-3: 0.75rem
- mb-4: 1rem
- mb-6: 1.5rem

### Gap (untuk flex/grid)
- gap-1: 0.25rem
- gap-2: 0.5rem
- gap-3: 0.75rem
- gap-4: 1rem

---

## 📦 Product Cards

```html
<div class="product-card">
    <div class="product-image">Image here</div>
    <div class="product-info">
        <h3 class="product-name">Product Name</h3>
        <p class="product-description">Description</p>
        <div class="product-price">Rp 100,000</div>
        <button class="btn btn-success">Buy</button>
    </div>
</div>
```

---

## 🎨 Navbar

```html
<nav class="navbar">
    <div class="container flex" style="display: flex; justify-content: space-between;">
        <a href="/" class="navbar-brand">🛍️ Toko Online</a>
        <div class="flex gap-2">
            <a href="#" class="btn btn-light">Link</a>
        </div>
    </div>
</nav>
```

**Features:**
- Sticky positioning
- Gradient background (#003d7a ke #4da6ff)
- Shadow effect
- Z-index: 1000

---

## 🦶 Footer

```html
<footer>
    <p>&copy; 2025 Toko Online. All rights reserved.</p>
</footer>
```

**Styling:**
- Background: #003d7a
- Text: White
- Text Align: Center
- Padding: 2rem

---

## 🎯 Container

```html
<div class="container">
    <!-- Content here -->
</div>
```

**Styling:**
- Max Width: 1200px
- Margin: 0 auto
- Padding: 0 20px
- Responsive

---

## 💡 Tips & Best Practices

### 1. Konsistensi Warna
- Gunakan CSS variables yang sudah didefinisikan
- Jangan hardcode warna
- Edit di `:root` untuk perubahan global

### 2. Responsive Design
- Mobile-first approach
- Test di berbagai ukuran layar
- Gunakan media queries yang sudah ada

### 3. Accessibility
- Proper focus states
- Semantic HTML
- Sufficient color contrast

### 4. Performance
- Minimal CSS
- Reusable classes
- No duplicate styles

---

## 📚 File Locations

| File | Path |
|------|------|
| CSS | resources/css/style.css |
| Welcome | resources/views/welcome.blade.php |
| Shop | resources/views/shop.blade.php |
| Admin Dashboard | resources/views/dashboard_admin.blade.php |
| User Dashboard | resources/views/dashboard_user.blade.php |

---

## 🔗 Useful Links

### Icon Emoji References
- 🛍️ Shopping Bag (untuk navbar/brand)
- 📦 Package (untuk produk)
- 🛒 Shopping Cart (untuk checkout)
- 💰 Money (untuk harga)
- ✓ Check Mark (untuk success)
- 📊 Chart (untuk dashboard)
- ⚙️ Settings (untuk settings)

---

## 📞 Quick Reference

### CSS Variables
```css
:root {
    --primary-dark: #003d7a;
    --primary-light: #4da6ff;
    --white: #ffffff;
    --text-dark: #1a1a1a;
    --text-gray: #666;
}
```

### Common Classes
```html
.btn              /* Button base */
.card             /* Card component */
.container        /* Max-width container */
.grid             /* Grid layout */
.alert            /* Alert box */
.badge            /* Badge label */
.navbar           /* Navigation bar */
.product-card     /* Product listing */
```

---

**Version**: 1.0
**Last Updated**: December 29, 2025
**Status**: ✅ Production Ready
