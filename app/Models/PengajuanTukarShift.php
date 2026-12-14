<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanTukarShift extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_tukar_shift';
    protected $primaryKey = 'id_tukar_shift';

    protected $fillable = [
        'nim_pengaju',
        'nim_pengganti',
        'id_kelas_asal',
        'id_kelas_tujuan',
        'jenis_tukar',
        'alasan',
        'tanggal_pengajuan',
        'status_persetujuan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengajuan' => 'date',
        ];
    }

    public function pengaju()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim_pengaju', 'nim');
    }

    public function pengganti()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim_pengganti', 'nim');
    }

    public function kelasAsal()
    {
        return $this->belongsTo(KelasPraktikum::class, 'id_kelas_asal', 'id_kelas');
    }

    public function kelasTujuan()
    {
        return $this->belongsTo(KelasPraktikum::class, 'id_kelas_tujuan', 'id_kelas');
    }
}