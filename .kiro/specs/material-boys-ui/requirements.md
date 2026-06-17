# Material Boys - Desain Sistem Lengkap
## Requirements Document

---

## 1. IDENTITAS BRAND

| Aspek | Detail |
|-------|--------|
| Nama | Material Boys |
| Bidang | Toko Material & Bangunan |
| Karakter | Profesional, Modern, Cepat, Terpercaya, Ramah |
| Alamat | Jl. Pangeran Asshogiri |

### Sistem Warna

| Kategori | Warna | Hex |
|----------|-------|-----|
| Primary | Orange | #F97316 |
| Dark | Hitam | #111827 |
| Light | Putih | #FFFFFF |
| Neutral | Abu Modern | #6B7280 |
| Info | Biru Muda | #3B82F6 |
| Success | Hijau | #10B981 |
| Danger | Merah | #EF4444 |
| Warning | Amber | #F59E0B |

### Typography
- Heading: Space Grotesk (bold, extrabold)
- Body: Inter (regular, medium)
- Mono/Code: JetBrains Mono

### Ikon & Ilustrasi
- Heroicons (outline & solid)
- Tema: Material bangunan, gudang modern, proyek konstruksi, pekerja profesional, truk pengangkut, peralatan modern

---

## 2. SITEMAP LENGKAP

```
materialboys.co.id/
├── / ................................. Landing Page (Public)
├── /login ........................... Halaman Login (Role Selector)
├── /register ........................ Registrasi Pembeli
├── /blog ............................ Artikel & Blog (Firefly)
├── /blog/{slug} ..................... Detail Artikel
│
├── /admin/ .......................... Panel Admin (Filament)
│   ├── dashboard .................... Dashboard Admin
│   ├── users ........................ Kelola User
│   ├── roles ........................ Kelola Role
│   ├── produks ...................... Kelola Produk
│   ├── kategori-produks ............. Kelola Kategori
│   ├── suppliers .................... Kelola Supplier
│   ├── transaksis ................... Kelola Transaksi
│   ├── restocks ..................... Kelola Restock/Gudang
│   ├── log-aktivitas ................ Log Aktivitas
│   ├── blog ......................... Kelola Blog
│   ├── donasi ....................... Kelola Donasi
│   └── laporan ...................... Laporan & Pengaturan
│
├── /manager/ ........................ Panel Manager (Filament)
│   ├── dashboard .................... Dashboard KPI
│   ├── laporan ...................... Laporan Penjualan
│   ├── monitoring-stok .............. Monitoring Stok
│   ├── monitoring-penjualan ......... Monitoring Penjualan
│   └── approval .................... Approval
│
├── /kasir/ .......................... Panel Kasir (Filament)
│   ├── dashboard .................... Dashboard POS
│   ├── transaksi-baru ............... Input Transaksi Cepat
│   ├── riwayat ...................... Riwayat Penjualan
│   └── pelanggan .................... Data Pelanggan
│
├── /gudang/ ......................... Panel Gudang (Filament)
│   ├── dashboard .................... Dashboard Stok
│   ├── barang-masuk ................. Restock / Barang Masuk
│   ├── barang-keluar ................ Barang Keluar
│   ├── stok ......................... Monitoring Persediaan
│   └── suppliers .................... Data Supplier
│
└── /pembeli/ ........................ Panel Pembeli (Filament)
    ├── dashboard .................... Dashboard Pembeli
    ├── katalog ...................... Katalog Produk
    ├── keranjang .................... Keranjang Belanja
    ├── checkout ..................... Checkout
    ├── pesanan ...................... Riwayat Pesanan
    ├── wishlist ..................... Wishlist
    └── profil ....................... Profil Saya
```

---

## 3. USER FLOW

### Flow Login
```
[Landing Page] → [Klik "Portal Sistem" / "Login"]
       ↓
[Halaman Login - Pilih Role]
       ↓
[Select Role: Admin/Manager/Kasir/Gudang/Pembeli]
       ↓
[Input Email + Password]
       ↓
[Validasi: cocokkan role user di DB dengan role yang dipilih]
       ↓
[Redirect ke Dashboard sesuai role]
```

### Flow Pembeli (Belanja)
```
[Landing Page] → [Lihat Produk] → [Tambah Keranjang]
       ↓
[Keranjang] → [Checkout] → [Pilih Metode Bayar]
       ↓
[Transaksi Pending] → [Kasir Konfirmasi] → [Status: Lunas]
       ↓
[Riwayat Pesanan di Dashboard Pembeli]
```

### Flow Kasir (POS)
```
[Login Kasir] → [Dashboard: Penjualan Hari Ini]
       ↓
[Input Transaksi Baru] → [Scan/Pilih Produk] → [Hitung Total]
       ↓
[Pilih Metode Bayar] → [Konfirmasi] → [Cetak Struk/Nota]
       ↓
[Stok otomatis berkurang]
```

### Flow Gudang (Restock)
```
[Login Gudang] → [Dashboard: Stok Menipis Alert]
       ↓
[Restock: Pilih Produk + Supplier] → [Input Jumlah]
       ↓
[Konfirmasi Barang Masuk] → [Stok bertambah]
       ↓
[Log Aktivitas tercatat]
```

### Flow Manager (Monitoring)
```
[Login Manager] → [Dashboard KPI]
       ↓
[Lihat Grafik Penjualan] → [Lihat Tren] → [Export Laporan]
       ↓
[Monitoring Stok] → [Approval jika diperlukan]
```

---

## 4. HAK AKSES PER ROLE

| Fitur | Admin | Manager | Kasir | Gudang | Pembeli |
|-------|:-----:|:-------:|:-----:|:------:|:-------:|
| Kelola User | ✅ | ❌ | ❌ | ❌ | ❌ |
| Kelola Role | ✅ | ❌ | ❌ | ❌ | ❌ |
| Kelola Produk | ✅ | 👁️ | ❌ | ✅ | 👁️ |
| Kelola Kategori | ✅ | ❌ | ❌ | ❌ | ❌ |
| Kelola Supplier | ✅ | 👁️ | ❌ | ✅ | ❌ |
| Input Transaksi | ✅ | ❌ | ✅ | ❌ | ✅ |
| Cetak Nota | ✅ | ❌ | ✅ | ❌ | ❌ |
| Kelola Stok | ✅ | 👁️ | ❌ | ✅ | ❌ |
| Restock | ✅ | 👁️ | ❌ | ✅ | ❌ |
| Laporan | ✅ | ✅ | ❌ | ❌ | ❌ |
| Grafik/KPI | ✅ | ✅ | ❌ | ❌ | ❌ |
| Kelola Blog | ✅ | ❌ | ❌ | ❌ | ❌ |
| Kelola Donasi | ✅ | ❌ | ❌ | ❌ | ❌ |
| Keranjang/Checkout | ❌ | ❌ | ❌ | ❌ | ✅ |
| Wishlist | ❌ | ❌ | ❌ | ❌ | ✅ |
| Pengaturan Sistem | ✅ | ❌ | ❌ | ❌ | ❌ |

---

## 5. REQUIREMENTS PER HALAMAN

### REQ-01: Halaman Login
- [ ] Split screen: kiri ilustrasi (gambar konstruksi premium), kanan form
- [ ] Role selector (5 tombol/card visual) sebelum form muncul
- [ ] Glassmorphism pada form container
- [ ] Validasi: user hanya bisa login ke role yang sesuai di database
- [ ] Error message jika role tidak cocok
- [ ] Link "Daftar sebagai Pembeli" di bawah form
- [ ] Responsive: di mobile, ilustrasi jadi background overlay
- [ ] Animasi transisi halus saat pilih role

### REQ-02: Landing Page
- [ ] Navbar sticky glassmorphism + logo Material Boys
- [ ] Hero section: slogan "Solusi Material Bangunan Terpercaya untuk Proyek Anda", 2 CTA button
- [ ] Section Kategori: 7 kategori (Semen, Pasir, Batu, Besi, Cat, Keramik, Peralatan) dengan ikon
- [ ] Section Produk Unggulan: card modern, hover animation, rating bintang, harga, tombol beli
- [ ] Section Tentang: profil perusahaan, alamat Jl. Pangeran Asshogiri, statistik (10+ tahun, 5000+ pelanggan, dll)
- [ ] Section Testimoni: slider/carousel dengan foto, nama, role pelanggan
- [ ] Section Donasi Palestina: banner elegan, gambar Al-Aqsa (dari user), progress bar, jumlah terkumpul/target, tombol donasi
- [ ] Section Blog: 3-4 card artikel terbaru dari Firefly Blog
- [ ] Footer: kontak, sosial media, alamat, jam operasional (Senin-Sabtu 07:00-17:00)

### REQ-03: Dashboard Admin
- [ ] Widget stats: Total Penjualan, Total Produk, Total Supplier, Total User, Total Transaksi
- [ ] Grafik penjualan (line chart, 7 hari / 30 hari)
- [ ] Grafik produk terlaris (bar chart)
- [ ] Tabel stok menipis (produk dengan stok < stok_minimum)
- [ ] Aktivitas terbaru (dari log_aktivitas)
- [ ] Navigation: Semua menu CRUD + Blog + Donasi + Laporan

### REQ-04: Dashboard Manager
- [ ] KPI cards: Revenue bulan ini, Growth %, Transaksi bulan ini, Rata-rata order
- [ ] Grafik tren penjualan (multi-bulan)
- [ ] Top 5 produk terlaris
- [ ] Top 3 supplier terbaik (by volume)
- [ ] Alert stok menipis
- [ ] Export laporan ke PDF/Excel

### REQ-05: Dashboard Kasir (POS)
- [ ] Widget: Penjualan Hari Ini (jumlah & nominal)
- [ ] Quick Action: "Buat Transaksi Baru" button prominent
- [ ] Form transaksi: pilih produk (search), jumlah, auto-hitung subtotal & total
- [ ] Pilih metode bayar (Tunai, QRIS, Transfer)
- [ ] Tombol cetak struk/nota (PDF generate)
- [ ] Tabel riwayat transaksi hari ini

### REQ-06: Dashboard Gudang
- [ ] Widget: Total Produk, Stok Menipis, Restock Bulan Ini
- [ ] Tabel barang masuk (restock) terbaru
- [ ] Tabel stok menipis (alert merah)
- [ ] Form restock cepat: pilih produk, supplier, jumlah
- [ ] Monitoring persediaan (semua produk + status stok)

### REQ-07: Dashboard Pembeli
- [ ] Widget: Pesanan Aktif, Total Belanja, Wishlist items
- [ ] Pesanan terbaru (status: pending, diproses, selesai)
- [ ] Wishlist produk
- [ ] Rekomendasi produk / promo
- [ ] Link ke katalog belanja

### REQ-08: Sistem Multi-Panel Filament
- [ ] Panel Admin: /admin (full access)
- [ ] Panel Manager: /manager (read-only + laporan)
- [ ] Panel Kasir: /kasir (transaksi focus)
- [ ] Panel Gudang: /gudang (stok focus)
- [ ] Panel Pembeli: /pembeli (e-commerce focus)
- [ ] Setiap panel punya warna aksen berbeda
- [ ] canAccessPanel() validasi role user

---

## 6. NAVIGATION MENU PER ROLE

### Admin Sidebar
```
📊 Dashboard
👥 Kelola User
🔑 Kelola Role
📦 Produk
   ├── Semua Produk
   └── Kategori
🏭 Supplier
💰 Transaksi
🏗️ Gudang & Restock
📝 Blog
🇵🇸 Donasi Palestina
📈 Laporan
📋 Log Aktivitas
⚙️ Pengaturan
```

### Manager Sidebar
```
📊 Dashboard KPI
📈 Laporan Penjualan
📦 Monitoring Stok
💰 Monitoring Transaksi
🏭 Data Supplier
✅ Approval
```

### Kasir Sidebar
```
📊 Dashboard
➕ Transaksi Baru
📋 Riwayat Penjualan
👥 Data Pelanggan
🧾 Cetak Nota
```

### Gudang Sidebar
```
📊 Dashboard
📥 Barang Masuk (Restock)
📤 Barang Keluar
📦 Monitoring Stok
🏭 Supplier
```

### Pembeli Sidebar
```
📊 Dashboard
🛒 Katalog Produk
🛍️ Keranjang
📋 Pesanan Saya
❤️ Wishlist
👤 Profil
```

---

## 7. KOMPONEN UI REUSABLE

| Komponen | Deskripsi |
|----------|-----------|
| StatCard | Card statistik (ikon, label, angka, trend %) |
| ProductCard | Card produk (gambar, nama, harga, rating, tombol beli) |
| ChartWidget | Container grafik (line/bar/pie) |
| AlertBadge | Badge stok menipis / status transaksi |
| GlassPanel | Container glassmorphism |
| RoleSelector | Card pilihan role di halaman login |
| ProgressBar | Bar progress donasi |
| TestimonialSlider | Carousel testimoni |
| CategoryIcon | Ikon + label kategori |
| QuickActionButton | Tombol aksi cepat (POS, Restock) |

---

## 8. DESAIN UI SPECIFICATIONS

### Card Style
- Border radius: 1.5rem (rounded-3xl)
- Shadow: shadow-sm hover:shadow-xl
- Border: 1px solid slate-100
- Padding: 1.5rem
- Transition: all 300ms ease

### Button Style
- Primary: bg-orange-600 text-white rounded-2xl px-6 py-3 font-bold
- Secondary: bg-slate-950 text-white rounded-2xl
- Ghost: border border-slate-200 text-slate-600 rounded-xl
- Hover: scale-[1.02] + shadow increase

### Dashboard Layout
- Sidebar: 280px fixed, dark (slate-950) untuk Admin/Manager, light untuk Kasir/Gudang/Pembeli
- Content: padding 2rem, max-width sesuai Filament
- Header: sticky, nama user + avatar + notifikasi bell

### Responsive Breakpoints
- Mobile: < 768px (sidebar jadi hamburger)
- Tablet: 768px - 1024px
- Desktop: > 1024px

### Dark Mode
- Background: slate-950
- Card: slate-900 border-slate-800
- Text: slate-100 / slate-300
- Accent tetap orange-500
