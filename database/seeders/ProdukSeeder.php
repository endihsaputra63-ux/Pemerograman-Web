<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        Produk::insert([
            ['nama_produk' => 'Semen Gresik 50 Kg', 'id_kategori' => 1, 'satuan' => 'Sak', 'harga_jual' => 73500, 'stok' => 200, 'stok_minimum' => 50, 'id_supplier' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_produk' => 'Semen Tiga Roda 40 Kg', 'id_kategori' => 1, 'satuan' => 'Sak', 'harga_jual' => 65000, 'stok' => 150, 'stok_minimum' => 30, 'id_supplier' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_produk' => 'Pasir Cor Merapi', 'id_kategori' => 2, 'satuan' => 'Kubik', 'harga_jual' => 350000, 'stok' => 80, 'stok_minimum' => 20, 'id_supplier' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['nama_produk' => 'Pasir Pasang Halus', 'id_kategori' => 2, 'satuan' => 'Kubik', 'harga_jual' => 300000, 'stok' => 60, 'stok_minimum' => 15, 'id_supplier' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['nama_produk' => 'Batu Split 2/3', 'id_kategori' => 3, 'satuan' => 'Kubik', 'harga_jual' => 450000, 'stok' => 40, 'stok_minimum' => 10, 'id_supplier' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['nama_produk' => 'Batu Bata Merah', 'id_kategori' => 3, 'satuan' => 'Buah', 'harga_jual' => 1200, 'stok' => 5000, 'stok_minimum' => 1000, 'id_supplier' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['nama_produk' => 'Besi Beton D10 12m', 'id_kategori' => 4, 'satuan' => 'Batang', 'harga_jual' => 95000, 'stok' => 300, 'stok_minimum' => 50, 'id_supplier' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_produk' => 'Besi Beton D12 12m', 'id_kategori' => 4, 'satuan' => 'Batang', 'harga_jual' => 124000, 'stok' => 250, 'stok_minimum' => 50, 'id_supplier' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_produk' => 'Cat Avian 5 Kg Putih', 'id_kategori' => 5, 'satuan' => 'Pail', 'harga_jual' => 160000, 'stok' => 3, 'stok_minimum' => 10, 'id_supplier' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_produk' => 'Cat Dulux 2.5L Cream', 'id_kategori' => 5, 'satuan' => 'Kaleng', 'harga_jual' => 185000, 'stok' => 5, 'stok_minimum' => 8, 'id_supplier' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_produk' => 'Keramik 40x40 Putih', 'id_kategori' => 6, 'satuan' => 'Dus', 'harga_jual' => 55000, 'stok' => 100, 'stok_minimum' => 20, 'id_supplier' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['nama_produk' => 'Keramik 60x60 Granit', 'id_kategori' => 6, 'satuan' => 'Dus', 'harga_jual' => 95000, 'stok' => 50, 'stok_minimum' => 15, 'id_supplier' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['nama_produk' => 'Palu Bodem 5 Kg', 'id_kategori' => 7, 'satuan' => 'Buah', 'harga_jual' => 175000, 'stok' => 15, 'stok_minimum' => 5, 'id_supplier' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_produk' => 'Sekop Pacul Besar', 'id_kategori' => 7, 'satuan' => 'Buah', 'harga_jual' => 85000, 'stok' => 20, 'stok_minimum' => 5, 'id_supplier' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
