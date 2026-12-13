<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tahun_akademik', function (Blueprint $table) {
            $table->id('id_tahun_akademik');
            $table->string('tahun', 9); // Contoh: 2026/2027
            $table->enum('semester', ['Ganjil', 'Genap', 'Pendek']);
            $table->boolean('status_aktif')->default(false);
            $table->timestamps();

            $table->unique(['tahun', 'semester']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tahun_akademik');
    }
};