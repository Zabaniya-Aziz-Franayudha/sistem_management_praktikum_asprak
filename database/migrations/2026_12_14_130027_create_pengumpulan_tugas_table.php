<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumpulan_tugas', function (Blueprint $table) {
            $table->id('id_pengumpulan');
            $table->foreignId('id_tugas')
                  ->constrained('tugas_praktikum', 'id_tugas')
                  ->cascadeOnDelete();
            $table->foreignId('id_peserta')
                  ->constrained('peserta_praktikum', 'id_peserta')
                  ->cascadeOnDelete();
            $table->dateTime('waktu_kumpul');
            $table->string('file_jawaban');
            $table->decimal('nilai_mentah', 5, 2)->nullable();
            $table->text('catatan_koreksi')->nullable();
            $table->timestamps();

            $table->unique(['id_tugas', 'id_peserta']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumpulan_tugas');
    }
};