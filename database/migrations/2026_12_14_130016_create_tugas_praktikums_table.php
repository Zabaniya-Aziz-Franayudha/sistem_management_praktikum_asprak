<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tugas_praktikum', function (Blueprint $table) {
            $table->id('id_tugas');
            $table->foreignId('id_kelas')
                  ->constrained('kelas_praktikum', 'id_kelas')
                  ->cascadeOnDelete();
            $table->string('judul_tugas', 150);
            $table->text('deskripsi')->nullable();
            $table->dateTime('tenggat_waktu');
            $table->decimal('nilai_maksimal', 5, 2)->default(100.00);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tugas_praktikum');
    }
};