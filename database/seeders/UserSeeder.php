<?php

namespace Database\Seeders; // Pastikan ini sesuai

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'email' => 'nadila@gmail.com',
            'password' => bcrypt('nadila123'),
            'role' => 'GUEST',
        ]);

        User::create([
            'email' => 'staff@gmail.com',
            'password' => bcrypt('staff123'),
            'role' => 'STAFF',
        ]);

        User::create([
            'email' => 'headstaff@gmail.com',
            'password' => bcrypt('headstaff123'),
            'role' => 'HEAD_STAFF',
        ]);
    }
}
