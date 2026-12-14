<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengumpulanTugas extends Model
{
    use HasFactory;

    protected $table = 'pengumpulan_tugas';
    protected $primaryKey = 'id_pengumpulan';

    protected $fillable = [
        'id_tugas',
        'id_peserta',
        'waktu_kumpul',
        'file_jawaban',
        'nilai_mentah',
        'catatan_koreksi',
    ];

    protected function casts(): array
    {
        return [
            'waktu_kumpul' => 'datetime',
            'nilai_mentah' => 'decimal:2',
        ];
    }

    public function tugasPraktikum()
    {
        return $this->belongsTo(TugasPraktikum::class, 'id_tugas', 'id_tugas');
    }

    public function pesertaPraktikum()
    {
        return $this->belongsTo(PesertaPraktikum::class, 'id_peserta', 'id_peserta');
    }
}