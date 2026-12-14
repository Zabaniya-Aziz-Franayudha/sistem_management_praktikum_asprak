<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SertifikatAsprak extends Model
{
    use HasFactory;

    protected $table = 'sertifikat_asprak';
    protected $primaryKey = 'id_sertifikat';

    protected $fillable = [
        'nim',
        'id_tahun_akademik',
        'nomor_sertifikat',
        'tanggal_terbit',
        'predikat_kinerja',
        'file_sertifikat',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_terbit' => 'date',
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