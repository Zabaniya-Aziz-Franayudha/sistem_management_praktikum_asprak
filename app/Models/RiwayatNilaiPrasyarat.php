<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatNilaiPrasyarat extends Model
{
    use HasFactory;

    protected $table = 'riwayat_nilai_prasyarat';
    protected $primaryKey = 'id_riwayat_nilai';

    protected $fillable = [
        'nim',
        'kode_mk',
        'nilai_huruf',
        'nilai_angka',
        'semester_ambil',
    ];

    protected function casts(): array
    {
        return [
            'nilai_angka' => 'decimal:2',
        ];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class, 'kode_mk', 'kode_mk');
    }
}