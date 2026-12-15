<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeleksiAsprak extends Model
{
    use HasFactory;

    protected $table = 'seleksi_asprak';
    protected $primaryKey = 'id_seleksi';

    protected $fillable = [
        'nim',
        'id_lowongan',
        'tanggal_lamar',
        'file_cv',
        'file_transkrip',
        'catatan_penguji',
        'status_seleksi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lamar'   => 'date',
        ];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }

    public function lowonganAsprak()
    {
        return $this->belongsTo(LowonganAsprak::class, 'id_lowongan', 'id_lowongan');
    }
}