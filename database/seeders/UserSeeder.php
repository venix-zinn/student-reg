<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Khaing Thazinn',
            'email' => 'ktz@gmail.com',
            'password' => bcrypt('password'),

            'role_id' => 1,
        ]);

        User::factory()->create([
            'name' => 'Kay Kay',
            'email' => 'kk@gmail.com',
            'password' => bcrypt('123456'),

            'role_id' => 2,
        ]);

        User::factory()->create([
            'name' => 'Saung Nyi',
            'email' => 'sn@gmail.com',
            'password' => bcrypt('234567'),

            'role_id' => 2,
        ]);

        User::factory()->create([
            'name' => 'Lai Lai',
            'email' => 'lail@gmail.com',
            'password' => bcrypt('345678'),

            'role_id' => 2,
        ]);
    }
}
