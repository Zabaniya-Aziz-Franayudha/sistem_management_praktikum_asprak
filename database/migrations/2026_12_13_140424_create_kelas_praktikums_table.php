<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas_praktikum', function (Blueprint $table) {
            $table->id('id_kelas');
            $table->string('kode_mk', 20);
            $table->foreignId('id_tahun_akademik')
                  ->constrained('tahun_akademik', 'id_tahun_akademik')
                  ->restrictOnDelete();
            $table->string('nip', 30);
            $table->string('nama_kelas', 50);
            $table->unsignedSmallInteger('kuota_kelas');
            $table->timestamps();

            $table->foreign('kode_mk')
                  ->references('kode_mk')->on('mata_kuliah')
                  ->cascadeOnUpdate()->restrictOnDelete();

            $table->foreign('nip')
                  ->references('nip')->on('dosen_koordinator')
                  ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas_praktikum');
    }
};