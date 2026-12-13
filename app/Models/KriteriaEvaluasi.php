<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KriteriaEvaluasi extends Model
{
    use HasFactory;

    protected $table = 'kriteria_evaluasi';
    protected $primaryKey = 'id_kriteria';

    protected $fillable = [
        'nama_kriteria',
        'deskripsi',
        'skala_maksimal',
    ];

    protected function casts(): array
    {
        return [
            'skala_maksimal' => 'integer',
        ];
    }

    public function detailEvaluasi()
    {
        return $this->hasMany(DetailEvaluasi::class, 'id_kriteria', 'id_kriteria');
    }
}