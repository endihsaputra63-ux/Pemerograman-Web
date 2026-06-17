<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolesSeeder::class,
            UsersSeeder::class,
            KategoriProdukSeeder::class, // Tambahkan ini
            SupplierSeeder::class, // Tambahkan ini
            ProdukSeeder::class, // Tambahkan ini
        ]);
    }
}