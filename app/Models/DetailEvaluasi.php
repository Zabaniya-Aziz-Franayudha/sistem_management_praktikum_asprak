<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailEvaluasi extends Model
{
    use HasFactory;

    protected $table = 'detail_evaluasi';
    protected $primaryKey = 'id_detail_evaluasi';

    protected $fillable = [
        'id_evaluasi',
        'id_kriteria',
        'skor',
        'komentar',
    ];

    protected function casts(): array
    {
        return [
            'skor' => 'integer',
        ];
    }

    public function evaluasiKinerja()
    {
        return $this->belongsTo(EvaluasiKinerja::class, 'id_evaluasi', 'id_evaluasi');
    }

    public function kriteriaEvaluasi()
    {
        return $this->belongsTo(KriteriaEvaluasi::class, 'id_kriteria', 'id_kriteria');
    }
}