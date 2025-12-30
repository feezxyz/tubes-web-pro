<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Database\Seeders\MobilSeeder;
use Database\Seeders\BookingSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Administrator',
                'password' => bcrypt('12345678'),
                'role' => 'admin',
            ]
        );

        $this->call([
            MobilSeeder::class,
            BookingSeeder::class,
        ]);
    }
}
