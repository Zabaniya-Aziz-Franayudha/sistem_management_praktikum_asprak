<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banding_nilai', function (Blueprint $table) {
            $table->id('id_banding');
            $table->foreignId('id_nilai_akhir')
                  ->constrained('nilai_akhir', 'id_nilai_akhir')
                  ->cascadeOnDelete();
            $table->text('alasan_banding');
            $table->decimal('nilai_awal', 5, 2);
            $table->decimal('nilai_revisi', 5, 2)->nullable();
            $table->enum('status_banding', ['Diajukan', 'Diproses', 'Disetujui', 'Ditolak'])
                  ->default('Diajukan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banding_nilai');
    }
};