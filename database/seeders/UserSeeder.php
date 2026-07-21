<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat Akun Khusus Admin
        User::create([
            'name' => 'Super Admin Pustakita',
            'email' => 'admin@pustakita.com',
            'password' => Hash::make('admin123'), 
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Ipul User',
            'email' => 'user@pustakita.com',
            'password' => Hash::make('user123'), 
            'role' => 'user',
        ]);
    }
}