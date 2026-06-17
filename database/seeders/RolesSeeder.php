<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Role::insert([
            ['nama_role' => 'admin'],
            ['nama_role' => 'manajer'],
            ['nama_role' => 'staff_kasir'],
            ['nama_role' => 'staff_gudang'],
            ['nama_role' => 'pembeli'],
        ]);
    }
}
