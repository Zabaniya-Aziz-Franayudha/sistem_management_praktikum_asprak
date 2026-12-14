<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ruang_laboratorium', function (Blueprint $table) {
            $table->string('kode_lab', 20)->primary();
            $table->string('nama_lab', 100);
            $table->string('lokasi', 150)->nullable();
            $table->unsignedSmallInteger('kapasitas');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ruang_laboratorium');
    }
};