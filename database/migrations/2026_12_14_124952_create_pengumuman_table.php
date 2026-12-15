<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumuman', function (Blueprint $table) {
            $table->id('id_pengumuman');
            $table->foreignId('id_user')
                  ->constrained('pengguna', 'id_user')
                  ->cascadeOnDelete();
            $table->string('judul', 150);
            $table->text('isi_informasi');
            $table->dateTime('tanggal_posting');
            $table->enum('target_peran', ['Semua', 'Dosen', 'Asprak', 'Mahasiswa'])
                  ->default('Semua');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumuman');
    }
};