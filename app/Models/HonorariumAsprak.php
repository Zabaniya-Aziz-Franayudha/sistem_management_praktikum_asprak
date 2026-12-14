<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HonorariumAsprak extends Model
{
    use HasFactory;

    protected $table = 'honorarium_asprak';
    protected $primaryKey = 'id_honor';

    protected $fillable = [
        'nim',
        'id_tahun_akademik',
        'bulan',
        'tahun',
        'total_pertemuan',
        'tarif_per_sesi',
        'total_honor',
        'status_pencairan',
    ];

    protected function casts(): array
    {
        return [
            'bulan'           => 'integer',
            'tahun'           => 'integer',
            'total_pertemuan' => 'integer',
            'tarif_per_sesi'  => 'decimal:2',
            'total_honor'     => 'decimal:2',
        ];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }

    public function tahunAkademik()
    {
        return $this->belongsTo(TahunAkademik::class, 'id_tahun_akademik', 'id_tahun_akademik');
    }
}