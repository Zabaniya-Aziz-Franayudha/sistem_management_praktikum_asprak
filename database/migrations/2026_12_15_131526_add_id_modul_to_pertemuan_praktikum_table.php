<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pertemuan_praktikum', function (Blueprint $table) {
            $table->foreignId('id_modul')
                  ->nullable()
                  ->after('id_kelas')
                  ->constrained('modul_praktikum', 'id_modul')
                  ->nullOnDelete();

            $table->string('judul_modul', 150)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('pertemuan_praktikum', function (Blueprint $table) {
            $table->dropForeign(['id_modul']);
            $table->dropColumn('id_modul');
        });
    }
};