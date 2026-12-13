<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RuangLaboratorium extends Model
{
    use HasFactory;

    protected $table = 'ruang_laboratorium';
    protected $primaryKey = 'id_lab';

    protected $fillable = [
        'nama_lab',
        'lokasi',
        'kapasitas',
    ];

    protected function casts(): array
    {
        return [
            'kapasitas' => 'integer',
        ];
    }

    public function jadwalShift()
    {
        return $this->hasMany(JadwalShift::class, 'id_lab', 'id_lab');
    }
}