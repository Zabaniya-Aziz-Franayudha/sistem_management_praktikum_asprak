<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dosen_koordinator', function (Blueprint $table) {
            $table->string('nip', 30)->primary();
            $table->foreignId('id_user')
                  ->unique()
                  ->constrained('pengguna', 'id_user')
                  ->cascadeOnDelete();
            $table->string('nama_dosen', 100);
            $table->string('email', 100)->unique();
            $table->string('no_hp', 20)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dosen_koordinator');
    }
};