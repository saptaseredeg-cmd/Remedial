<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Cuci Biasa',
                'price' => 10000,
                'description' => 'Pencucian standar untuk pakaian sehari-hari'
            ],
            [
                'name' => 'Cuci Kering (Dry Cleaning)',
                'price' => 25000,
                'description' => 'Untuk pakaian yang memerlukan perawatan khusus'
            ],
            [
                'name' => 'Cuci + Setrika',
                'price' => 15000,
                'description' => 'Pencucian dengan layanan setrika lengkap'
            ],
            [
                'name' => 'Cuci Sepatu',
                'price' => 20000,
                'description' => 'Layanan pembersihan dan perawatan sepatu'
            ],
            [
                'name' => 'Cuci Bedcover & Selimut',
                'price' => 30000,
                'description' => 'Khusus untuk bedcover dan selimut berukuran besar'
            ],
            [
                'name' => 'Cuci Express (Same Day)',
                'price' => 20000,
                'description' => 'Layanan kilat selesai dalam 1 hari kerja'
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
