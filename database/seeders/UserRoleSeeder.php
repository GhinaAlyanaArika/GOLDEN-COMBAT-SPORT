<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin / Mitra
        User::updateOrCreate(
            ['email' => 'admin@goldencombat.com'],
            [
                'name' => 'Admin Mitra GCS',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // Akun Orang Tua
        User::updateOrCreate(
            ['email' => 'ortu@goldencombat.com'],
            [
                'name' => 'Orang Tua Siswa',
                'password' => Hash::make('password123'),
                'role' => 'parent',
            ]
        );
    }
}