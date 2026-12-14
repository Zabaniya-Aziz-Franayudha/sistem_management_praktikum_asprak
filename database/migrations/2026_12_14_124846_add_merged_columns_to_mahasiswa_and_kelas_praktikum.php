<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->boolean('is_asprak')->default(false)->after('email');
            $table->enum('status_asprak', ['Aktif', 'Nonaktif'])->nullable()->after('is_asprak');
            $table->string('nama_bank', 50)->nullable()->after('status_asprak');
            $table->string('no_rekening', 50)->nullable()->after('nama_bank');
        });

        Schema::table('kelas_praktikum', function (Blueprint $table) {
            $table->foreignId('id_lab')
                  ->nullable()
                  ->after('nip')
                  ->constrained('ruang_laboratorium', 'id_lab')
                  ->restrictOnDelete();
            $table->enum('hari', ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'])
                  ->nullable()
                  ->after('nama_kelas');
            $table->time('jam_mulai')->nullable()->after('hari');
            $table->time('jam_selesai')->nullable()->after('jam_mulai');
        });
    }

    public function down(): void
    {
        Schema::table('kelas_praktikum', function (Blueprint $table) {
            $table->dropForeign(['id_lab']);
            $table->dropColumn(['id_lab', 'hari', 'jam_mulai', 'jam_selesai']);
        });

        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->dropColumn(['is_asprak', 'status_asprak', 'nama_bank', 'no_rekening']);
        });
    }
};