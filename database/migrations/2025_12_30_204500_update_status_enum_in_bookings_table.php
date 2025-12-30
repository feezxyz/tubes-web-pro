<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Modify status column to include 'ditolak'
            $table->enum('status', ['menunggu', 'aktif', 'selesai', 'ditolak'])->default('menunggu')->change();
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('status', ['menunggu', 'aktif', 'selesai'])->default('menunggu')->change();
        });
    }
};
