<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_tukar_shift', function (Blueprint $table) {
            $table->id('id_tukar_shift');
            $table->string('nim_pengaju', 20);
            $table->string('nim_pengganti', 20)->nullable();
            $table->foreignId('id_kelas_asal')
                  ->constrained('kelas_praktikum', 'id_kelas')
                  ->cascadeOnDelete();
            $table->foreignId('id_kelas_tujuan')
                  ->nullable()
                  ->constrained('kelas_praktikum', 'id_kelas')
                  ->nullOnDelete();
            $table->enum('jenis_tukar', ['Tukar Permanen', 'Tukar Sementara / Pengganti'])
                  ->default('Tukar Sementara / Pengganti');
            $table->text('alasan');
            $table->date('tanggal_pengajuan');
            $table->enum('status_persetujuan', ['Menunggu', 'Disetujui', 'Ditolak'])
                  ->default('Menunggu');
            $table->timestamps();

            $table->foreign('nim_pengaju')
                  ->references('nim')->on('mahasiswa')
                  ->cascadeOnUpdate()->cascadeOnDelete();

            $table->foreign('nim_pengganti')
                  ->references('nim')->on('mahasiswa')
                  ->cascadeOnUpdate()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_tukar_shift');
    }
};