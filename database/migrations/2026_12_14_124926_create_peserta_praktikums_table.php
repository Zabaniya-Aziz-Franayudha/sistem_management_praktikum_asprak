<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peserta_praktikum', function (Blueprint $table) {
            $table->id('id_peserta');
            $table->string('nim', 20);
            $table->foreignId('id_kelas')
                  ->constrained('kelas_praktikum', 'id_kelas')
                  ->cascadeOnDelete();
            $table->date('tanggal_daftar');
            $table->enum('status_keaktifan', ['Aktif', 'Mengundurkan Diri', 'Lulus', 'Tidak Lulus'])
                  ->default('Aktif');
            $table->timestamps();

            $table->foreign('nim')
                  ->references('nim')->on('mahasiswa')
                  ->cascadeOnUpdate()->cascadeOnDelete();

            $table->unique(['nim', 'id_kelas']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peserta_praktikum');
    }
};