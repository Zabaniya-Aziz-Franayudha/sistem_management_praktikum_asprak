<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiAkhir extends Model
{
    use HasFactory;

    protected $table = 'nilai_akhir';
    protected $primaryKey = 'id_nilai_akhir';

    protected $fillable = [
        'id_peserta',
        'total_angka',
        'nilai_huruf',
        'status_kelulusan',
    ];

    protected function casts(): array
    {
        return [
            'total_angka' => 'decimal:2',
        ];
    }

    public function pesertaPraktikum()
    {
        return $this->belongsTo(PesertaPraktikum::class, 'id_peserta', 'id_peserta');
    }

    public function bandingNilai()
    {
        return $this->hasMany(BandingNilai::class, 'id_nilai_akhir', 'id_nilai_akhir');
    }
}