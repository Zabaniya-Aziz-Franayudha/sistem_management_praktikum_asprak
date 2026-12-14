<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TugasPraktikum extends Model
{
    use HasFactory;

    protected $table = 'tugas_praktikum';
    protected $primaryKey = 'id_tugas';

    protected $fillable = [
        'id_kelas',
        'judul_tugas',
        'deskripsi',
        'tenggat_waktu',
        'nilai_maksimal',
    ];

    protected function casts(): array
    {
        return [
            'tenggat_waktu'  => 'datetime',
            'nilai_maksimal' => 'decimal:2',
        ];
    }

    public function kelasPraktikum()
    {
        return $this->belongsTo(KelasPraktikum::class, 'id_kelas', 'id_kelas');
    }

    public function pengumpulanTugas()
    {
        return $this->hasMany(PengumpulanTugas::class, 'id_tugas', 'id_tugas');
    }
}