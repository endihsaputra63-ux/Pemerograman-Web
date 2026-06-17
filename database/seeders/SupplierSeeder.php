<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        Supplier::insert([
            ['nama_supplier' => 'PT Besi Jaya', 'no_telepon' => '081234567890', 'alamat' => 'Jakarta'],
            ['nama_supplier' => 'UD Pasir Makmur', 'no_telepon' => '089876543210', 'alamat' => 'Bandung'],
        ]);
    }
}