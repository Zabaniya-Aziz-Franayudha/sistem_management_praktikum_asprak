<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahunAkademik extends Model
{
    use HasFactory;

    protected $table = 'tahun_akademik';
    protected $primaryKey = 'id_tahun_akademik';

    protected $fillable = [
        'tahun',
        'semester',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'status_aktif' => 'boolean',
        ];
    }

    public function lowonganAsprak()
    {
        return $this->hasMany(LowonganAsprak::class, 'id_tahun_akademik', 'id_tahun_akademik');
    }

    public function kelasPraktikum()
    {
        return $this->hasMany(KelasPraktikum::class, 'id_tahun_akademik', 'id_tahun_akademik');
    }
}