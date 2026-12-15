<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->string('nim', 20)->primary();
            $table->foreignId('id_user')
                  ->unique()
                  ->constrained('pengguna', 'id_user')
                  ->cascadeOnDelete();
            $table->string('kode_prodi', 20);
            $table->string('nama', 100);
            $table->year('angkatan');
            $table->string('email', 100)->unique();
            $table->timestamps();

            $table->foreign('kode_prodi')
                  ->references('kode_prodi')->on('program_studi')
                  ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswa');
    }
};