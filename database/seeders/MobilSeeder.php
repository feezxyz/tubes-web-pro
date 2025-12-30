<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mobil;

class MobilSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Honda City New', 'kategori' => 'Sedan', 'harga' => 350000, 'status' => 'tersedia'],
            ['nama' => 'Avanza New', 'kategori' => 'MPV', 'harga' => 300000, 'status' => 'tersedia'],
            ['nama' => 'Toyota Fortuner', 'kategori' => 'SUV', 'harga' => 600000, 'status' => 'disewa'],
            ['nama' => 'Honda Brio', 'kategori' => 'Hatchback', 'harga' => 250000, 'status' => 'tersedia'],
            ['nama' => 'BYD Seal', 'kategori' => 'EV', 'harga' => 800000, 'status' => 'tersedia'],
            ['nama' => 'Mitsubishi Pajero Sport', 'kategori' => 'SUV', 'harga' => 650000, 'status' => 'disewa'],
            ['nama' => 'Daihatsu Ayla', 'kategori' => 'City Car', 'harga' => 200000, 'status' => 'tersedia'],
            ['nama' => 'Suzuki APV', 'kategori' => 'MPV', 'harga' => 280000, 'status' => 'tersedia'],
            ['nama' => 'Toyota Kijang Innova', 'kategori' => 'MPV', 'harga' => 450000, 'status' => 'disewa'],
        ];

        foreach ($data as $row) {
            Mobil::updateOrCreate(
                ['nama' => $row['nama']],   // key uniknya
                $row                        // data yang di-update/insert
            );
        }
    }
}
