<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::truncate();

        // Create admin user
        User::create([
            'name' => 'Admin Peternakan',
            'email' => 'admin@peternakan.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Jl. Peternakan No. 123',
            'status' => 'active'
        ]);

        // Create peternak user
        User::create([
            'name' => 'Ahmad Sidik',
            'email' => 'ahmadsidik@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'peternak',
            'phone' => '085320774975',
            'address' => 'Sukarame-Tasikmalaya-Jawa Barat',
            'status' => 'active'
        ]);

        // Create more users
        User::create([
            'name' => 'Manager Ternak',
            'email' => 'manager@peternakan.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '081312345678',
            'address' => 'Jl. Management No. 456',
            'status' => 'active'
        ]);

        // Create inactive user
        User::create([
            'name' => 'Peternak Non Aktif',
            'email' => 'inactive@peternakan.com',
            'password' => Hash::make('password123'),
            'role' => 'peternak',
            'phone' => '081355555555',
            'address' => 'Jl. Inaktif No. 789',
            'status' => 'inactive'
        ]);

        // Create 10 random users
        User::factory(10)->create();
    }
}