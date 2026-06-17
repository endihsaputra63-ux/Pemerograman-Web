# Implementation Plan

## Overview
Implementasi desain lengkap sistem Material Boys: multi-panel Filament (5 role), custom login per panel, landing page dinamis, dashboard per role, fitur e-commerce pembeli, POS kasir, dan dark mode. Referensi desain: Stripe, Shopify, Linear, Notion, Vercel.

## Tasks

- [ ] 1. Fix migration roles table (tambah id_roles sebagai PK dan nama_role column), buat migration baru untuk tabel donasi, wishlist, dan keranjang, buat Model Donasi/Wishlist/Keranjang, tambah relationships di model Transaksi/Restock/LogAktivitas, dan buat seeder 5 role default (admin, manager, kasir, gudang, pembeli)
- [ ] 2. Update User model: fix $fillable (id_roles), update canAccessPanel() dengan logic multi-panel role-based, tambah helper methods isAdmin()/isManager()/isKasir()/isGudang()/isPembeli()
- [ ] 3. Setup multi-panel Filament: rename Kelompok4PanelProvider → AdminPanelProvider, buat ManagerPanelProvider (/manager, Blue), KasirPanelProvider (/kasir, Emerald), GudangPanelProvider (/gudang, Amber), PembeliPanelProvider (/pembeli, Orange) — masing-masing dengan custom login page, register provider di config
- [ ] 4. Buat custom login page per panel: split-screen modern (kiri ilustrasi konstruksi + branding, kanan form), role indicator di header form, glassmorphism effect, responsive (mobile: ilustrasi jadi background overlay), validasi role saat login
- [ ] 5. Redesign landing page (welcome.blade.php): Hero section dengan slogan "Solusi Material Bangunan Terpercaya untuk Proyek Anda", 2 CTA button, dynamic produk dari DB via LandingController, 7 kategori dengan ikon, section Tentang (Jl. Pangeran Asshogiri + statistik), testimoni slider, donasi Palestina (gambar user + progress bar), artikel dari Firefly Blog, footer lengkap
- [ ] 6. Buat Admin dashboard widgets: StatsOverview (total penjualan/produk/supplier/user/transaksi), SalesChart (line chart 30 hari), TopProductsChart (bar chart), LowStockTable, RecentActivityWidget
- [ ] 7. Buat Manager dashboard widgets: KPI cards (revenue/growth/avg order), SalesTrendChart (multi-bulan), TopProductsWidget, TopSuppliersWidget, StockAlertWidget
- [ ] 8. Buat Kasir dashboard + POS page: PenjualanHariIni widget, custom TransaksiBaru page (search produk, tambah item, auto-hitung, pilih metode bayar, simpan + kurangi stok, generate nota cetak)
- [ ] 9. Buat Gudang dashboard widgets: StokOverview, StokMenipisWidget (alert merah), BarangMasukWidget, form restock cepat
- [ ] 10. Buat Pembeli panel pages: Dashboard (pesanan aktif, wishlist count), KatalogPage (filter kategori/harga/search, tambah keranjang), KeranjangPage (list/ubah jumlah/hapus/total), CheckoutPage (buat transaksi real dari keranjang), WishlistResource, PesananResource
- [ ] 11. Polish & dark mode: enable Filament dark mode di semua panel, landing page dark/light toggle, scroll animations, loading states, toast notifications

## Notes
- Setiap panel Filament punya login page sendiri dengan branding custom
- Landing page tetap pakai Tailwind CDN + Alpine.js untuk performa
- Gambar Palestina dari user disimpan sebagai public/images/palestine-solidarity.jpg
- Produk di landing page ditarik dinamis dari database via controller
- Cart pembeli full fungsional (simpan di DB, checkout buat transaksi nyata)

## Task Dependency Graph
```
1 → 2 → 3 → 4
         3 → 6, 7, 8, 9, 10
    2 → 5
    1 → 10
    3 → 11
```
