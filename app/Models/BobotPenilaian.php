<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BobotPenilaian extends Model
{
    use HasFactory;

    protected $table = 'bobot_penilaian';
    protected $primaryKey = 'id_bobot';

    protected $fillable = [
        'id_kelas',
        'nama_komponen',
        'persentase_bobot',
    ];

    protected function casts(): array
    {
        return [
            'persentase_bobot' => 'decimal:2',
        ];
    }

    public function kelasPraktikum()
    {
        return $this->belongsTo(KelasPraktikum::class, 'id_kelas', 'id_kelas');
    }
}