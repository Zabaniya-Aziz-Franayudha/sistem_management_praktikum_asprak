<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presensi_praktikan', function (Blueprint $table) {
            $table->id('id_presensi_praktikan');
            $table->foreignId('id_pertemuan')
                  ->constrained('pertemuan_praktikum', 'id_pertemuan')
                  ->cascadeOnDelete();
            $table->foreignId('id_peserta')
                  ->constrained('peserta_praktikum', 'id_peserta')
                  ->cascadeOnDelete();
            $table->enum('status_kehadiran', ['Hadir', 'Izin', 'Sakit', 'Alpa'])
                  ->default('Hadir');
            $table->dateTime('waktu_catat')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->unique(['id_pertemuan', 'id_peserta']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presensi_praktikan');
    }
};