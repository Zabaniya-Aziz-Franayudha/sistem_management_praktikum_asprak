<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mahasiswa', function (Blueprint $table) {
            if (! Schema::hasColumn('mahasiswa', 'nama_bank')) {
                $table->string('nama_bank', 50)->nullable()->after('is_asprak');
            }
            if (! Schema::hasColumn('mahasiswa', 'nomor_rekening')) {
                $table->string('nomor_rekening', 40)->nullable()->after('nama_bank');
            }
            if (! Schema::hasColumn('mahasiswa', 'atas_nama_rekening')) {
                $table->string('atas_nama_rekening', 100)->nullable()->after('nomor_rekening');
            }
        });
    }

    public function down(): void
    {
        Schema::table('mahasiswa', function (Blueprint $table) {$table->dropColumn(['nama_bank', 'nomor_rekening', 'atas_nama_rekening']);
        });
    }
};