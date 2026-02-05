<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // users таблицасын тазалаймыз
        User::truncate();

        // Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('123456'),
            'role' => 'admin',
        ]);

        // Manager
        User::create([
            'name' => 'Manager',
            'email' => 'manager@test.com',
            'password' => Hash::make('123456'),
            'role' => 'manager',
        ]);

        // User
        User::create([
            'name' => 'User',
            'email' => 'user@test.com',
            'password' => Hash::make('123456'),
            'role' => 'user',
        ]);
    }
}
