<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Cek apakah admin sudah ada
        if (!User::where('email', 'admin@email.com')->exists()) {
            User::create([
                'name' => 'Administrator',
                'email' => 'admin@email.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]);
        }
    }
}