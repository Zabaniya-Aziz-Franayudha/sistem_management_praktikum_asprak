<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanInhal extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_inhal';
    protected $primaryKey = 'id_inhal';

    protected $fillable = [
        'nim',
        'id_pertemuan',
        'alasan',
        'file_bukti_izin',
        'tanggal_pengajuan',
        'status_persetujuan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengajuan' => 'date',
        ];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }

    public function pertemuanPraktikum()
    {
        return $this->belongsTo(PertemuanPraktikum::class, 'id_pertemuan', 'id_pertemuan');
    }
}