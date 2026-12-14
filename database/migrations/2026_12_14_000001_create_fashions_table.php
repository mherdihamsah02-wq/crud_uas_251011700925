<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fashions', function (Blueprint $table) {
            $table->id('id_fashion');                       // ID Fashion
            $table->string('gambar')->nullable();           // Gambar
            $table->string('nama_item');                    // Nama Item
            $table->string('ukuran', 20);                   // Ukuran
            $table->string('warna', 50);                    // Warna
            $table->string('brand', 100);                   // Brand
            // kolom pendukung (opsional)
            $table->string('kategori', 30)->default('Atasan');
            $table->string('kode_warna', 7)->default('#15130F');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fashions');
    }
};
