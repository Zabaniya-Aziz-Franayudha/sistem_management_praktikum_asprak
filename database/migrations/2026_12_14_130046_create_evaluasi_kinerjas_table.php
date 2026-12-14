<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluasi_kinerja', function (Blueprint $table) {
            $table->id('id_evaluasi');
            $table->string('nim', 20);
            $table->string('nip', 30);
            $table->foreignId('id_kelas')
                  ->constrained('kelas_praktikum', 'id_kelas')
                  ->cascadeOnDelete();
            $table->date('tanggal_evaluasi');
            $table->text('komentar_umum')->nullable();
            $table->timestamps();

            $table->foreign('nim')
                  ->references('nim')->on('mahasiswa')
                  ->cascadeOnUpdate()->restrictOnDelete();

            $table->foreign('nip')
                  ->references('nip')->on('dosen_koordinator')
                  ->cascadeOnUpdate()->restrictOnDelete();

            $table->unique(['nim', 'nip', 'id_kelas']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluasi_kinerja');
    }
};