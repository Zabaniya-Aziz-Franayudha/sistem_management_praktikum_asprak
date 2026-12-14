<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PertemuanPraktikum extends Model
{
    use HasFactory;

    protected $table = 'pertemuan_praktikum';
    protected $primaryKey = 'id_pertemuan';

    protected $fillable = [
        'id_kelas',
        'pertemuan_ke',
        'judul_modul',
        'file_modul',
        'tanggal_pelaksanaan',
        'berita_acara',
        'status_validasi',
    ];

    protected function casts(): array
    {
        return [
            'pertemuan_ke'        => 'integer',
            'tanggal_pelaksanaan' => 'date',
        ];
    }

    public function kelasPraktikum()
    {
        return $this->belongsTo(KelasPraktikum::class, 'id_kelas', 'id_kelas');
    }

    public function presensiPraktikan()
    {
        return $this->hasMany(PresensiPraktikan::class, 'id_pertemuan', 'id_pertemuan');
    }

    public function presensiAsprak()
    {
        return $this->hasMany(PresensiAsprak::class, 'id_pertemuan', 'id_pertemuan');
    }

    public function pengajuanInhal()
    {
        return $this->hasMany(PengajuanInhal::class, 'id_pertemuan', 'id_pertemuan');
    }
}