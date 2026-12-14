<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenugasanAsprak extends Model
{
    use HasFactory;

    protected $table = 'penugasan_asprak';
    protected $primaryKey = 'id_penugasan';

    protected $fillable = [
        'nim',
        'id_kelas',
        'peran_asisten',
        'status_tugas',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }

    public function kelasPraktikum()
    {
        return $this->belongsTo(KelasPraktikum::class, 'id_kelas', 'id_kelas');
    }
}