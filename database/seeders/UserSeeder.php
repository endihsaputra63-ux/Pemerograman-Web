<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'nama' => 'Admin Toko',
                'email' => 'admin@toko.com',
                'password' => Hash::make('password123'),
                'nama_role' => 'admin',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Manager Toko',
                'email' => 'manager@toko.com',
                'password' => Hash::make('password123'),
                'nama_role' => 'manajer',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Kasir 1',
                'email' => 'kasir@toko.com',
                'password' => Hash::make('password123'),
                'nama_role' => 'staff_kasir',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Staff Gudang',
                'email' => 'gudang@toko.com',
                'password' => Hash::make('password123'),
                'nama_role' => 'staff_gudang',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Pembeli Biasa',
                'email' => 'pembeli@gmail.com',
                'password' => Hash::make('password123'),
                'nama_role' => 'pembeli',
                'status' => 'aktif',
            ],
        ];

        foreach ($users as $userData) {
            $role = Role::where('nama_role', $userData['nama_role'])->first();

            User::create([
                'nama' => $userData['nama'],
                'email' => $userData['email'],
                'password' => $userData['password'],
                'id_roles' => $role->id_roles,
                'status' => $userData['status'],
            ]);
        }
    }
}
