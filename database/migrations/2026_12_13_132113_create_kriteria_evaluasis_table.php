<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kriteria_evaluasi', function (Blueprint $table) {
            $table->id('id_kriteria');
            $table->string('nama_kriteria', 100);
            $table->text('deskripsi')->nullable();
            $table->unsignedTinyInteger('skala_maksimal')->default(5);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kriteria_evaluasi');
    }
};