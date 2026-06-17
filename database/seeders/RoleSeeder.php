<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = ['admin', 'manajer', 'staff_kasir', 'staff_gudang', 'pembeli'];

        foreach ($roles as $role) {
            Role::create(['nama_role' => $role]);
        }
    }
}
