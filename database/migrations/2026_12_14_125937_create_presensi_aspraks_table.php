<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presensi_asprak', function (Blueprint $table) {
            $table->id('id_presensi_asprak');
            $table->foreignId('id_pertemuan')
                  ->constrained('pertemuan_praktikum', 'id_pertemuan')
                  ->cascadeOnDelete();
            $table->string('nim', 20);
            $table->time('jam_masuk')->nullable();
            $table->time('jam_keluar')->nullable();
            $table->enum('status_validasi', ['Menunggu', 'Valid', 'Ditolak'])
                  ->default('Menunggu');
            $table->timestamps();

            $table->foreign('nim')
                  ->references('nim')->on('mahasiswa')
                  ->cascadeOnUpdate()->restrictOnDelete();

            $table->unique(['id_pertemuan', 'nim']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presensi_asprak');
    }
};