<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nama' => 'Admin Toko',
            'email' => 'admin@toko.com',
            'password' => Hash::make('password123'),
            'id_roles' => 1,
            'status' => 'aktif',
        ]);

        User::create([
            'nama' => 'Manager Toko',
            'email' => 'manager@toko.com',
            'password' => Hash::make('password123'),
            'id_roles' => 2,
            'status' => 'aktif',
        ]);

        User::create([
            'nama' => 'Kasir 1',
            'email' => 'kasir@toko.com',
            'password' => Hash::make('password123'),
            'id_roles' => 3,
            'status' => 'aktif',
        ]);

        User::create([
            'nama' => 'Staff Gudang',
            'email' => 'gudang@toko.com',
            'password' => Hash::make('password123'),
            'id_roles' => 4,
            'status' => 'aktif',
        ]);

        User::create([
            'nama' => 'Endih Pembeli',
            'email' => 'pembeli@gmail.com',
            'password' => Hash::make('password123'),
            'id_roles' => 5,
            'status' => 'aktif',
        ]);
    }
}
