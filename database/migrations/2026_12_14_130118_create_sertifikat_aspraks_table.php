<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sertifikat_asprak', function (Blueprint $table) {
            $table->id('id_sertifikat');
            $table->string('nim', 20);
            $table->foreignId('id_tahun_akademik')
                  ->constrained('tahun_akademik', 'id_tahun_akademik')
                  ->restrictOnDelete();
            $table->string('nomor_sertifikat', 100)->unique();
            $table->date('tanggal_terbit');
            $table->string('predikat_kinerja', 50);
            $table->string('file_sertifikat')->nullable();
            $table->timestamps();

            $table->foreign('nim')
                  ->references('nim')->on('mahasiswa')
                  ->cascadeOnUpdate()->cascadeOnDelete();

            $table->unique(['nim', 'id_tahun_akademik']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sertifikat_asprak');
    }
};