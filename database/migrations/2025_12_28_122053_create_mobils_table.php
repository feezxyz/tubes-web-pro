<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('mobils', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string('kategori'); // SUV, MPV, Sedan, HatchBack
        $table->integer('harga');   // per hari (contoh 250000)
        $table->enum('status', ['tersedia', 'disewa'])->default('tersedia');
        $table->string('gambar')->nullable(); // nama file gambar (opsional)
        $table->text('deskripsi')->nullable(); // opsional
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mobils');
    }
};
