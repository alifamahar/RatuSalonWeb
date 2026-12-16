<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@ratusalon.com'],
            [
                'name'     => 'Admin Salon',
                'role'     => 'admin',
                'phone'    => '081234567890',
                'password' => Hash::make('admin123'),
            ]
        );

        // Contoh user biasa
        User::updateOrCreate(
            ['email' => 'user@ratusalon.com'],
            [
                'name'     => 'Alifa Maha',
                'role'     => 'user',
                'phone'    => '081298765432',
                'password' => Hash::make('user123'),
            ]
        );

        $this->call([ServiceSeeder::class, ModelRambutSeeder::class]);
    }
}
