<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prasyarat_mk', function (Blueprint $table) {
            $table->id('id_prasyarat');
            $table->string('kode_mk', 20);
            $table->string('kode_mk_prasyarat', 20);
            $table->string('nilai_minimum', 5); // Contoh: B, BC, C
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('kode_mk')
                  ->references('kode_mk')->on('mata_kuliah')
                  ->cascadeOnUpdate()->cascadeOnDelete();

            $table->foreign('kode_mk_prasyarat')
                  ->references('kode_mk')->on('mata_kuliah')
                  ->cascadeOnUpdate()->restrictOnDelete();

            $table->unique(['kode_mk', 'kode_mk_prasyarat']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prasyarat_mk');
    }
};