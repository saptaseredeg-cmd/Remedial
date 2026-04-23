<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ServiceSeeder::class,
        ]);
        // Buat Owner
        User::factory()->create([
            'name' => 'Owner Laundry',
            'email' => 'owner@gmail.com',
            'role' => 'owner',
            'password' => Hash::make('password'),
        ]);

        // Buat Admin
        User::factory()->create([
            'name' => 'Admin Sistem',
            'email' => 'admin@gmail.com',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        // Buat Karyawan
        User::factory()->create([
            'name' => 'Karyawan Toko',
            'email' => 'karyawan@gmail.com',
            'role' => 'karyawan',
            'password' => Hash::make('password'),
        ]);

        // Buat Pelanggan
        User::factory()->create([
            'name' => 'Pelanggan Setia',
            'email' => 'pelanggan@gmail.com',
            'role' => 'pelanggan',
            'password' => Hash::make('password'),
        ]);
    }
}