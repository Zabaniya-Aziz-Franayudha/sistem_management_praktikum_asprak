<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai_akhir', function (Blueprint $table) {
            $table->id('id_nilai_akhir');
            $table->foreignId('id_peserta')
                  ->unique()
                  ->constrained('peserta_praktikum', 'id_peserta')
                  ->cascadeOnDelete();
            $table->decimal('total_angka', 5, 2);
            $table->string('nilai_huruf', 5);
            $table->enum('status_kelulusan', ['Lulus', 'Tidak Lulus', 'Belum Final'])
                  ->default('Belum Final');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_akhir');
    }
};