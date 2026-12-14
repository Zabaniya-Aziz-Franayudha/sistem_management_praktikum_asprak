<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_evaluasi', function (Blueprint $table) {
            $table->id('id_detail_evaluasi');
            $table->foreignId('id_evaluasi')
                  ->constrained('evaluasi_kinerja', 'id_evaluasi')
                  ->cascadeOnDelete();
            $table->foreignId('id_kriteria')
                  ->constrained('kriteria_evaluasi', 'id_kriteria')
                  ->restrictOnDelete();
            $table->unsignedTinyInteger('skor');
            $table->text('komentar')->nullable();
            $table->timestamps();

            $table->unique(['id_evaluasi', 'id_kriteria']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_evaluasi');
    }
};