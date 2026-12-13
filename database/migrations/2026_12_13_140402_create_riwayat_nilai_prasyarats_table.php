<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_nilai_prasyarat', function (Blueprint $table) {
            $table->id('id_riwayat_nilai');
            $table->string('nim', 20);
            $table->string('kode_mk', 20);
            $table->string('nilai_huruf', 5);
            $table->decimal('nilai_angka', 4, 2);
            $table->string('semester_ambil', 20); // Contoh: 2025/2026 Ganjil
            $table->timestamps();

            $table->foreign('nim')
                  ->references('nim')->on('mahasiswa')
                  ->cascadeOnUpdate()->cascadeOnDelete();

            $table->foreign('kode_mk')
                  ->references('kode_mk')->on('mata_kuliah')
                  ->cascadeOnUpdate()->restrictOnDelete();

            $table->unique(['nim', 'kode_mk', 'semester_ambil']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_nilai_prasyarat');
    }
};