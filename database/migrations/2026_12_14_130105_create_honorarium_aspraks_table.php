<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('honorarium_asprak', function (Blueprint $table) {
            $table->id('id_honor');
            $table->string('nim', 20);
            $table->foreignId('id_tahun_akademik')
                  ->constrained('tahun_akademik', 'id_tahun_akademik')
                  ->restrictOnDelete();
            $table->unsignedTinyInteger('bulan');
            $table->year('tahun');
            $table->unsignedSmallInteger('total_pertemuan');
            $table->decimal('tarif_per_sesi', 12, 2);
            $table->decimal('total_honor', 14, 2);
            $table->enum('status_pencairan', ['Draft', 'Diajukan', 'Dicairkan'])
                  ->default('Draft');
            $table->timestamps();

            $table->foreign('nim')
                  ->references('nim')->on('mahasiswa')
                  ->cascadeOnUpdate()->restrictOnDelete();

            $table->unique(['nim', 'id_tahun_akademik', 'bulan', 'tahun'], 'honor_asprak_periode_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('honorarium_asprak');
    }
};