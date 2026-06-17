# Material Boys - Design Document
## Arsitektur & Implementasi Teknis

---

## 1. ARSITEKTUR MULTI-PANEL FILAMENT

### Panel Structure
Sistem menggunakan 5 Filament Panel Provider terpisah:

```
app/Providers/Filament/
├── AdminPanelProvider.php      → /admin  (Orange accent)
├── ManagerPanelProvider.php    → /manager (Blue accent)
├── KasirPanelProvider.php      → /kasir  (Green accent)
├── GudangPanelProvider.php     → /gudang (Amber accent)
└── PembeliPanelProvider.php    → /pembeli (Orange accent)
```

### Access Control Strategy
```php
// Di setiap PanelProvider:
public function panel(Panel $panel): Panel
{
    return $panel
        ->authMiddleware([Authenticate::class])
        // canAccessPanel() di User model cek role
}

// Di User model:
public function canAccessPanel(Panel $panel): bool
{
    $panelId = $panel->getId();
    $userRole = $this->role->nama_role;
    
    return match($panelId) {
        'admin' => $userRole === 'admin',
        'manager' => in_array($userRole, ['admin', 'manager']),
        'kasir' => in_array($userRole, ['admin', 'kasir']),
        'gudang' => in_array($userRole, ['admin', 'gudang']),
        'pembeli' => in_array($userRole, ['admin', 'pembeli']),
        default => false,
    };
}
```

---

## 2. STRUKTUR FILE BARU

```
app/
├── Filament/
│   ├── Admin/                          ← Panel Admin
│   │   ├── Pages/
│   │   │   └── Dashboard.php
│   │   ├── Resources/
│   │   │   ├── UserResource.php
│   │   │   ├── RoleResource.php
│   │   │   ├── ProdukResource.php
│   │   │   ├── KategoriProdukResource.php
│   │   │   ├── SupplierResource.php
│   │   │   ├── TransaksiResource.php
│   │   │   ├── RestockResource.php
│   │   │   ├── LogAktivitasResource.php
│   │   │   └── DonasiResource.php
│   │   └── Widgets/
│   │       ├── StatsOverview.php
│   │       ├── SalesChart.php
│   │       ├── TopProductsChart.php
│   │       ├── LowStockTable.php
│   │       └── RecentActivityWidget.php
│   │
│   ├── Manager/                        ← Panel Manager
│   │   ├── Pages/
│   │   │   └── Dashboard.php
│   │   ├── Resources/
│   │   │   ├── LaporanResource.php
│   │   │   └── MonitoringStokResource.php
│   │   └── Widgets/
│   │       ├── KpiCards.php
│   │       ├── SalesTrendChart.php
│   │       ├── TopProductsWidget.php
│   │       └── TopSuppliersWidget.php
│   │
│   ├── Kasir/                          ← Panel Kasir (POS)
│   │   ├── Pages/
│   │   │   ├── Dashboard.php
│   │   │   └── TransaksiBaru.php
│   │   ├── Resources/
│   │   │   ├── TransaksiResource.php
│   │   │   └── PelangganResource.php
│   │   └── Widgets/
│   │       ├── PenjualanHariIni.php
│   │       ├── QuickPosWidget.php
│   │       └── RiwayatTransaksiWidget.php
│   │
│   ├── Gudang/                         ← Panel Gudang
│   │   ├── Pages/
│   │   │   └── Dashboard.php
│   │   ├── Resources/
│   │   │   ├── RestockResource.php
│   │   │   ├── ProdukResource.php
│   │   │   └── SupplierResource.php
│   │   └── Widgets/
│   │       ├── StokOverview.php
│   │       ├── StokMenipisWidget.php
│   │       └── BarangMasukWidget.php
│   │
│   └── Pembeli/                        ← Panel Pembeli
│       ├── Pages/
│       │   ├── Dashboard.php
│       │   ├── Katalog.php
│       │   ├── Keranjang.php
│       │   └── Checkout.php
│       ├── Resources/
│       │   ├── PesananResource.php
│       │   └── WishlistResource.php
│       └── Widgets/
│           ├── PesananAktifWidget.php
│           ├── WishlistWidget.php
│           └── PromoWidget.php
│
├── Http/
│   └── Controllers/
│       ├── AuthController.php          ← Custom login dengan role selector
│       ├── LandingController.php       ← Landing page dengan data dinamis
│       └── PostController.php          ← (existing)
│
├── Models/
│   ├── User.php                        ← Update canAccessPanel()
│   ├── Donasi.php                      ← NEW
│   ├── Wishlist.php                    ← NEW
│   ├── Keranjang.php                   ← NEW
│   └── ... (existing models)
│
└── Providers/
    └── Filament/
        ├── AdminPanelProvider.php       ← Rename dari Kelompok4
        ├── ManagerPanelProvider.php     ← NEW
        ├── KasirPanelProvider.php       ← NEW
        ├── GudangPanelProvider.php      ← NEW
        └── PembeliPanelProvider.php     ← NEW

resources/views/
├── welcome.blade.php                   ← REDESIGN (Landing Page)
├── auth/
│   └── login.blade.php                 ← NEW (Custom Login)
└── components/
    ├── layouts/
    │   └── landing.blade.php           ← Layout Landing
    └── ui/
        ├── stat-card.blade.php
        ├── product-card.blade.php
        └── testimonial-slider.blade.php

database/migrations/
├── xxxx_create_donasi_table.php        ← NEW
├── xxxx_create_wishlist_table.php      ← NEW
├── xxxx_create_keranjang_table.php     ← NEW
└── xxxx_update_roles_table.php         ← FIX (add nama_role, id_roles)
```

---

## 3. DATABASE BARU (Tambahan)

### Tabel: donasi
```sql
id_donasi (PK)
nama_donatur (string)
email (string, nullable)
jumlah (decimal 12,2)
metode_bayar (string)
status (enum: pending, berhasil, gagal)
pesan (text, nullable)
tanggal (timestamp)
timestamps
```

### Tabel: wishlist
```sql
id_wishlist (PK)
id_user (FK → user)
id_produk (FK → produk)
timestamps
```

### Tabel: keranjang
```sql
id_keranjang (PK)
id_user (FK → user)
id_produk (FK → produk)
jumlah (integer)
timestamps
```

### Fix Tabel: roles
```sql
-- Tambah kolom yang hilang
id_roles (PK, auto increment) -- ganti dari id
nama_role (string)
timestamps
```

---

## 4. WIREFRAME LAYOUT

### Login Page (Desktop)
```
┌─────────────────────────────────────────────────────────┐
│  [LEFT 50%: ILUSTRASI]     │  [RIGHT 50%: FORM]        │
│                             │                            │
│  ┌───────────────────┐     │  ┌──────────────────────┐  │
│  │                   │     │  │  🏗️ Material Boys     │  │
│  │   Hero Image      │     │  │                      │  │
│  │   Konstruksi      │     │  │  Pilih Role Anda:    │  │
│  │   Premium         │     │  │  ┌──┐┌──┐┌──┐┌──┐┌──┐│  │
│  │                   │     │  │  │Ad││Mg││Ks││Gd││Pb││  │
│  │   + Dark Overlay  │     │  │  └──┘└──┘└──┘└──┘└──┘│  │
│  │   + Brand Text    │     │  │                      │  │
│  │                   │     │  │  ┌──────────────────┐│  │
│  │                   │     │  │  │ Email            ││  │
│  │                   │     │  │  └──────────────────┘│  │
│  │                   │     │  │  ┌──────────────────┐│  │
│  │                   │     │  │  │ Password         ││  │
│  │                   │     │  │  └──────────────────┘│  │
│  │                   │     │  │                      │  │
│  │                   │     │  │  [  MASUK SEKARANG  ]│  │
│  │                   │     │  │                      │  │
│  │                   │     │  │  Belum punya akun?   │  │
│  │                   │     │  │  Daftar sebagai      │  │
│  │                   │     │  │  pembeli →           │  │
│  └───────────────────┘     │  └──────────────────────┘  │
└─────────────────────────────────────────────────────────┘
```

### Landing Page
```
┌─────────────────────────────────────────────────────────┐
│ [ANNOUNCEMENT BAR - Solidaritas Palestina]              │
├─────────────────────────────────────────────────────────┤
│ [NAVBAR] Logo | Kategori | Produk | Blog | Login        │
├─────────────────────────────────────────────────────────┤
│                                                         │
│ [HERO SECTION - Full Width]                             │
│  "Solusi Material Bangunan Terpercaya untuk             │
│   Proyek Anda"                                          │
│  [Belanja Sekarang] [Hubungi Kami]                      │
│                                                         │
├─────────────────────────────────────────────────────────┤
│                                                         │
│ [KATEGORI - Grid 7 kolom icons]                         │
│  Semen | Pasir | Batu | Besi | Cat | Keramik | Alat    │
│                                                         │
├─────────────────────────────────────────────────────────┤
│                                                         │
│ [PRODUK UNGGULAN - Grid 4 kolom cards]                  │
│  ┌────┐ ┌────┐ ┌────┐ ┌────┐                           │
│  │Img │ │Img │ │Img │ │Img │                           │
│  │Nama│ │Nama│ │Nama│ │Nama│                           │
│  │⭐⭐⭐│ │⭐⭐⭐│ │⭐⭐⭐│ │⭐⭐⭐│                           │
│  │Rp  │ │Rp  │ │Rp  │ │Rp  │                           │
│  │[🛒]│ │[🛒]│ │[🛒]│ │[🛒]│                           │
│  └────┘ └────┘ └────┘ └────┘                           │
│                                                         │
├─────────────────────────────────────────────────────────┤
│                                                         │
│ [TENTANG MATERIAL BOYS]                                 │
│  Profil | Alamat: Jl. Pangeran Asshogiri               │
│  Stats: 10+ Tahun | 5000+ Pelanggan | 400+ Produk     │
│                                                         │
├─────────────────────────────────────────────────────────┤
│                                                         │
│ [TESTIMONI - Slider]                                    │
│  ← "Testimonial text..." →                             │
│     Nama - Role                                         │
│                                                         │
├─────────────────────────────────────────────────────────┤
│                                                         │
│ [DONASI PALESTINA - Dark Section]                       │
│  ┌─────────────────────────────────────┐               │
│  │ 🇵🇸 Solidaritas Palestina            │               │
│  │ [Gambar Al-Aqsa user]               │               │
│  │ Program bantuan kemanusiaan         │               │
│  │ ████████████░░░░ 83% tercapai       │               │
│  │ Rp 417.380.000 / Rp 500.000.000    │               │
│  │ [Donasi Sekarang]                   │               │
│  └─────────────────────────────────────┘               │
│                                                         │
├─────────────────────────────────────────────────────────┤
│                                                         │
│ [ARTIKEL & BLOG - Grid 3 cards]                         │
│  ┌────────┐ ┌────────┐ ┌────────┐                      │
│  │ Thumb  │ │ Thumb  │ │ Thumb  │                      │
│  │ Title  │ │ Title  │ │ Title  │                      │
│  │ Date   │ │ Date   │ │ Date   │                      │
│  └────────┘ └────────┘ └────────┘                      │
│                                                         │
├─────────────────────────────────────────────────────────┤
│ [FOOTER]                                                │
│  Logo | Kontak | Sosmed | Alamat | Jam: Sen-Sab 07-17  │
└─────────────────────────────────────────────────────────┘
```

### Dashboard Admin
```
┌──────────┬──────────────────────────────────────────────┐
│          │ [Header: Welcome, Admin | 🔔 | 👤]           │
│ SIDEBAR  ├──────────────────────────────────────────────┤
│          │                                              │
│ 📊 Dash  │  [Stats Row - 5 cards]                       │
│ 👥 User  │  ┌─────┐┌─────┐┌─────┐┌─────┐┌─────┐       │
│ 🔑 Role  │  │Rp💰 ││📦   ││🏭   ││👥   ││📋   │       │
│ 📦 Produk│  │Sales││Prods││Suppl││Users││Trans│       │
│ 🏷️ Kate  │  └─────┘└─────┘└─────┘└─────┘└─────┘       │
│ 🏭 Suppl │                                              │
│ 💰 Trans │  [Grafik Penjualan - Line Chart]             │
│ 🏗️ Gudang│  ┌────────────────────────────────────┐      │
│ 📝 Blog  │  │ ╱╲    ╱╲                           │      │
│ 🇵🇸 Donasi│  │╱  ╲╱╲╱  ╲──╱╲                     │      │
│ 📈 Lapor │  └────────────────────────────────────┘      │
│ 📋 Log   │                                              │
│ ⚙️ Sett  │  [2 kolom: Produk Terlaris | Stok Menipis]  │
│          │  ┌──────────────┐ ┌──────────────────┐      │
│          │  │ Bar Chart    │ │ Table: Alert 🔴  │      │
│          │  └──────────────┘ └──────────────────┘      │
│          │                                              │
│          │  [Aktivitas Terbaru - Timeline]               │
│          │  • Admin menambah produk baru (2 min ago)    │
│          │  • Kasir membuat transaksi #142 (5 min ago)  │
│          │                                              │
└──────────┴──────────────────────────────────────────────┘
```

### Dashboard Kasir (POS)
```
┌──────────┬──────────────────────────────────────────────┐
│          │ [Header: Halo, Kasir! | Shift: Pagi]         │
│ SIDEBAR  ├──────────────────────────────────────────────┤
│          │                                              │
│ 📊 Dash  │  [Stats: Penjualan Hari Ini]                 │
│ ➕ Trans  │  ┌────────────┐ ┌────────────┐              │
│ 📋 Riwayat│  │ 💰 Rp 2.4M │ │ 📋 12 Trans│              │
│ 👥 Pelang│  │ Hari Ini   │ │ Hari Ini   │              │
│ 🧾 Nota  │  └────────────┘ └────────────┘              │
│          │                                              │
│          │  ┌──────────────────────────────────────┐    │
│          │  │  ➕ BUAT TRANSAKSI BARU               │    │
│          │  │  (Big orange button)                  │    │
│          │  └──────────────────────────────────────┘    │
│          │                                              │
│          │  [Riwayat Transaksi Hari Ini]                │
│          │  │ #142 │ Pak Budi │ Rp 350K │ ✅ Lunas │   │
│          │  │ #141 │ Bu Sari  │ Rp 1.2M │ ✅ Lunas │   │
│          │  │ #140 │ PT ABC   │ Rp 5.6M │ ⏳ Pending│   │
│          │                                              │
└──────────┴──────────────────────────────────────────────┘
```

---

## 5. PANEL ACCENT COLORS

| Panel | Primary Color | Sidebar | Filament Color Constant |
|-------|--------------|---------|------------------------|
| Admin | Orange #F97316 | Dark (slate-950) | Color::Orange |
| Manager | Blue #3B82F6 | Dark (slate-900) | Color::Blue |
| Kasir | Emerald #10B981 | Light (white) | Color::Emerald |
| Gudang | Amber #F59E0B | Light (white) | Color::Amber |
| Pembeli | Orange #F97316 | Light (white) | Color::Orange |

---

## 6. GAMBAR PALESTINA

Gambar yang dikirim user (ilustrasi anime-style: Masjid Al-Aqsa dengan dome emas, langit malam berbintang/milky way, bendera Palestina, sosok dengan keffiyeh mengangkat tanda peace, teks shalawat Arab) akan disimpan sebagai:
- `public/images/palestine-solidarity.jpg`
- Digunakan di section Donasi Palestina pada Landing Page
- Ditampilkan sebagai background/side image dengan dark overlay

---

## 7. TEKNOLOGI & DEPENDENSI

### Existing (tetap dipakai):
- Laravel 12, Filament v5.6, Firefly Blog v4.0
- Tailwind CSS (CDN di landing, compiled di Filament)
- Alpine.js

### Tidak perlu tambah package baru:
- Multi-panel = fitur bawaan Filament v5
- Widget/Chart = Filament Widgets bawaan
- Auth = Laravel built-in + Filament auth

### File gambar baru:
```
public/images/
├── palestine-solidarity.jpg    ← Gambar dari user
├── hero-construction.jpg       ← Hero landing page
├── logo-materialboys.svg       ← Logo brand
└── categories/
    ├── semen.svg
    ├── pasir.svg
    ├── batu.svg
    ├── besi.svg
    ├── cat.svg
    ├── keramik.svg
    └── peralatan.svg
```
