<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Mobil;

class PaketSeeder extends Seeder
{
    public function run()
    {
        // 1. Ensure 'Paket' category exists
        Category::firstOrCreate(['name' => 'Paket']);

        // 2. Add Paket Nikahan
        Mobil::firstOrCreate(
            ['nama' => 'Paket Nikahan'],
            [
                'kategori' => 'Paket',
                'harga' => 1500000,
                'status' => 'tersedia',
                'gambar' => 'images/o1.jpg',
                'deskripsi' => 'Paket sewa mobil untuk pernikahan, include dekorasi pita dan supir.',
            ]
        );

        // 3. Add Paket Liburan
        Mobil::firstOrCreate(
            ['nama' => 'Paket Liburan'],
            [
                'kategori' => 'Paket',
                'harga' => 2000000,
                'status' => 'tersedia',
                'gambar' => 'images/o2.png',
                'deskripsi' => 'Paket liburan keluarga 3 hari 2 malam (mobil + supir).',
            ]
        );
    }
}
