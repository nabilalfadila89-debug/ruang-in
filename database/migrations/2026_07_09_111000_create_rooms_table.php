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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('nama_ruangan');
            $table->string('gedung'); // Contoh: Gedung E, Gedung D, Gedung Teknik
            $table->integer('kapasitas'); // Jumlah kapasitas orang
            $table->text('fasilitas')->nullable(); // Tempat menyimpan list fasilitas (AC, Wi-Fi, dll)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
