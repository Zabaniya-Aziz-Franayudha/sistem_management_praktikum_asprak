<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModulPraktikum extends Model
{
    use HasFactory;

    protected $table = 'modul_praktikum';
    protected $primaryKey = 'id_modul';

    protected $fillable = [
        'id_kelas',
        'pertemuan_ke',
        'judul_modul',
        'deskripsi',
        'file_modul',
    ];

    protected function casts(): array
    {
        return [
            'pertemuan_ke' => 'integer',
        ];
    }

    public function kelasPraktikum()
    {
        return $this->belongsTo(KelasPraktikum::class, 'id_kelas', 'id_kelas');
    }

    public function pertemuanPraktikum()
    {
        return $this->hasMany(PertemuanPraktikum::class, 'id_modul', 'id_modul');
    }
}