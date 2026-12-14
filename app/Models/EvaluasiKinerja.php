<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluasiKinerja extends Model
{
    use HasFactory;

    protected $table = 'evaluasi_kinerja';
    protected $primaryKey = 'id_evaluasi';

    protected $fillable = [
        'nim',
        'nip',
        'id_kelas',
        'tanggal_evaluasi',
        'komentar_umum',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_evaluasi' => 'date',
        ];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }

    public function dosenKoordinator()
    {
        return $this->belongsTo(DosenKoordinator::class, 'nip', 'nip');
    }

    public function kelasPraktikum()
    {
        return $this->belongsTo(KelasPraktikum::class, 'id_kelas', 'id_kelas');
    }

    public function detailEvaluasi()
    {
        return $this->hasMany(DetailEvaluasi::class, 'id_evaluasi', 'id_evaluasi');
    }
}