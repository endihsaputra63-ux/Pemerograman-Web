<?php

namespace Database\Seeders;

use App\Models\KategoriProduk;
use Illuminate\Database\Seeder;

class KategoriProdukSeeder extends Seeder
{
    public function run(): void
    {
        KategoriProduk::insert([
            ['nama_kategori' => 'Semen', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Pasir', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Batu', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Besi', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Cat', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Keramik', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Peralatan Bangunan', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
