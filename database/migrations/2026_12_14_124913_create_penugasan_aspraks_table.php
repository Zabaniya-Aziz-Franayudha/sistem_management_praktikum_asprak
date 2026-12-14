<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penugasan_asprak', function (Blueprint $table) {
            $table->id('id_penugasan');
            $table->string('nim', 20);
            $table->foreignId('id_kelas')
                  ->constrained('kelas_praktikum', 'id_kelas')
                  ->cascadeOnDelete();
            $table->enum('peran_asisten', ['Koordinator Asprak', 'Asisten Pendamping'])
                  ->default('Asisten Pendamping');
            $table->enum('status_tugas', ['Aktif', 'Selesai', 'Digantikan'])
                  ->default('Aktif');
            $table->timestamps();

            $table->foreign('nim')
                  ->references('nim')->on('mahasiswa')
                  ->cascadeOnUpdate()->restrictOnDelete();

            $table->unique(['nim', 'id_kelas']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penugasan_asprak');
    }
};