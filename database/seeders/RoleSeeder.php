<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create([
            'role_name' => 'super_admin',
        ]);

        Role::create([
            'role_name' => 'admin',
        ]);
    }
}
