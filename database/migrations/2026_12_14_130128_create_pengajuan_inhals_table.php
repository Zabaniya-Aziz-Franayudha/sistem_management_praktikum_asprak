<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_inhal', function (Blueprint $table) {
            $table->id('id_inhal');
            $table->string('nim', 20);
            $table->foreignId('id_pertemuan')
                  ->constrained('pertemuan_praktikum', 'id_pertemuan')
                  ->cascadeOnDelete();
            $table->text('alasan');
            $table->string('file_bukti_izin')->nullable();
            $table->date('tanggal_pengajuan');
            $table->enum('status_persetujuan', ['Menunggu', 'Disetujui', 'Ditolak'])
                  ->default('Menunggu');
            $table->timestamps();

            $table->foreign('nim')
                  ->references('nim')->on('mahasiswa')
                  ->cascadeOnUpdate()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_inhal');
    }
};