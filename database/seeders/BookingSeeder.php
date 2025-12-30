<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;
use App\Models\Mobil;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $m1 = Mobil::where('nama', 'Avanza New')->first();
        $m2 = Mobil::where('nama', 'Honda City New')->first();

        $data = [
            ['nama' => 'Satria', 'mobil_id' => $m1?->id, 'tanggal' => now()->toDateString(), 'status' => 'menunggu'],
            ['nama' => 'Iqbal',  'mobil_id' => $m2?->id, 'tanggal' => now()->toDateString(), 'status' => 'aktif'],
        ];

        foreach ($data as $row) {
            if (!$row['mobil_id']) continue;

            Booking::updateOrCreate(
                [
                    'nama' => $row['nama'],
                    'mobil_id' => $row['mobil_id'],
                    'tanggal' => $row['tanggal'],
                ],
                ['status' => $row['status']]
            );
        }
    }
}
