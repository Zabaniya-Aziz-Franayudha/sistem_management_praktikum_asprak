<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BandingNilai extends Model
{
    use HasFactory;

    protected $table = 'banding_nilai';
    protected $primaryKey = 'id_banding';

    protected $fillable = [
        'id_nilai_akhir',
        'alasan_banding',
        'nilai_awal',
        'nilai_revisi',
        'status_banding',
    ];

    protected function casts(): array
    {
        return [
            'nilai_awal'   => 'decimal:2',
            'nilai_revisi' => 'decimal:2',
        ];
    }

    public function nilaiAkhir()
    {
        return $this->belongsTo(NilaiAkhir::class, 'id_nilai_akhir', 'id_nilai_akhir');
    }
}