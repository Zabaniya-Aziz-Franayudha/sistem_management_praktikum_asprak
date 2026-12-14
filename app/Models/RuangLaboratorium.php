<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RuangLaboratorium extends Model
{
    use HasFactory;

    protected $table = 'ruang_laboratorium';
    protected $primaryKey = 'kode_lab';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode_lab',
        'nama_lab',
        'kapasitas',
        'lokasi',
    ];

    protected function casts(): array
    {
        return [
            'kapasitas' => 'integer',
        ];
    }

    public function kelasPraktikum()
    {
        return $this->hasMany(KelasPraktikum::class, 'kode_lab', 'kode_lab');
    }
}