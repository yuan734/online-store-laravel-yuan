<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@tokoyuan.com'], // Mencegah error duplikat jika dijalankan ulang
            [
                'name' => 'Admin Toko Yuan',
                'password' => Hash::make('password123'), // Ganti dengan password dummy yang diinginkan
                'role' => 'admin', // Sesuaikan jika kolom di tabel users berbeda (misal: 'is_admin' => true)
            ]
        );
    }
}
