<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seleksi_asprak', function (Blueprint $table) {
            $table->id('id_seleksi');
            $table->string('nim', 20);
            $table->foreignId('id_lowongan')
                  ->constrained('lowongan_asprak', 'id_lowongan')
                  ->cascadeOnDelete();
            $table->date('tanggal_lamar');
            $table->string('file_cv');
            $table->string('file_transkrip');
            $table->decimal('nilai_tes_tulis', 5, 2)->nullable();
            $table->decimal('nilai_wawancara', 5, 2)->nullable();
            $table->decimal('nilai_akhir', 5, 2)->nullable();
            $table->text('catatan_penguji')->nullable();
            $table->enum('status_seleksi', ['Menunggu', 'Lulus Administrasi', 'Diterima', 'Ditolak'])
                  ->default('Menunggu');
            $table->timestamps();

            $table->foreign('nim')
                  ->references('nim')->on('mahasiswa')
                  ->cascadeOnUpdate()->cascadeOnDelete();

            $table->unique(['nim', 'id_lowongan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seleksi_asprak');
    }
};