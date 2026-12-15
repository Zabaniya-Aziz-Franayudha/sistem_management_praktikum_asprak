<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modul_praktikum', function (Blueprint $table) {
            $table->id('id_modul');$table->foreignId('id_kelas')
                  ->constrained('kelas_praktikum', 'id_kelas')
                  ->cascadeOnDelete();
            $table->unsignedTinyInteger('pertemuan_ke');
            $table->string('judul_modul', 150);$table->text('deskripsi')->nullable();
            $table->string('file_modul', 255);$table->timestamps();

            $table->unique(['id_kelas', 'pertemuan_ke']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modul_praktikum');
    }
};