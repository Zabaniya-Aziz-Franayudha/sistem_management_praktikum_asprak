<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pertemuan_praktikum', function (Blueprint $table) {
            $table->id('id_pertemuan');
            $table->foreignId('id_kelas')
                  ->constrained('kelas_praktikum', 'id_kelas')
                  ->cascadeOnDelete();
            $table->unsignedTinyInteger('pertemuan_ke');
            $table->string('judul_modul', 150);
            $table->string('file_modul')->nullable();
            $table->date('tanggal_pelaksanaan')->nullable();
            $table->text('berita_acara')->nullable();
            $table->enum('status_validasi', ['Belum Terlaksana', 'Menunggu Validasi', 'Tervalidasi', 'Revisi'])
                  ->default('Belum Terlaksana');
            $table->timestamps();

            $table->unique(['id_kelas', 'pertemuan_ke']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pertemuan_praktikum');
    }
};