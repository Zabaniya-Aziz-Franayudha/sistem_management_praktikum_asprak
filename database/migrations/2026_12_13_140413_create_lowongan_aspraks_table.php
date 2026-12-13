<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lowongan_asprak', function (Blueprint $table) {
            $table->id('id_lowongan');
            $table->string('kode_mk', 20);
            $table->foreignId('id_tahun_akademik')
                  ->constrained('tahun_akademik', 'id_tahun_akademik')
                  ->restrictOnDelete();
            $table->unsignedSmallInteger('kuota');
            $table->date('tanggal_buka');
            $table->date('tanggal_tutup');
            $table->enum('status_lowongan', ['Draft', 'Dibuka', 'Ditutup'])->default('Draft');
            $table->timestamps();

            $table->foreign('kode_mk')
                  ->references('kode_mk')->on('mata_kuliah')
                  ->cascadeOnUpdate()->restrictOnDelete();

            $table->unique(['kode_mk', 'id_tahun_akademik']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lowongan_asprak');
    }
};