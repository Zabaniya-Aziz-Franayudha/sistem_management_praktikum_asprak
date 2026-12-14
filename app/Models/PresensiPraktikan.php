<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresensiPraktikan extends Model
{
    use HasFactory;

    protected $table = 'presensi_praktikan';
    protected $primaryKey = 'id_presensi_praktikan';

    protected $fillable = [
        'id_pertemuan',
        'id_peserta',
        'status_kehadiran',
        'waktu_catat',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_catat' => 'datetime',
        ];
    }

    public function pertemuanPraktikum()
    {
        return $this->belongsTo(PertemuanPraktikum::class, 'id_pertemuan', 'id_pertemuan');
    }

    public function pesertaPraktikum()
    {
        return $this->belongsTo(PesertaPraktikum::class, 'id_peserta', 'id_peserta');
    }
}