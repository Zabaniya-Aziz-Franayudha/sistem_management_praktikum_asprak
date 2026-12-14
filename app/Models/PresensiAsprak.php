<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresensiAsprak extends Model
{
    use HasFactory;

    protected $table = 'presensi_asprak';
    protected $primaryKey = 'id_presensi_asprak';

    protected $fillable = [
        'id_pertemuan',
        'nim',
        'jam_masuk',
        'jam_keluar',
        'status_validasi',
    ];

    public function pertemuanPraktikum()
    {
        return $this->belongsTo(PertemuanPraktikum::class, 'id_pertemuan', 'id_pertemuan');
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }
}