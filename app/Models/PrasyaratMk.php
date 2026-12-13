<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrasyaratMk extends Model
{
    use HasFactory;

    protected $table = 'prasyarat_mk';
    protected $primaryKey = 'id_prasyarat';

    protected $fillable = [
        'kode_mk',
        'kode_mk_prasyarat',
        'nilai_minimum',
        'keterangan',
    ];

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class, 'kode_mk', 'kode_mk');
    }

    public function mataKuliahPrasyarat()
    {
        return $this->belongsTo(MataKuliah::class, 'kode_mk_prasyarat', 'kode_mk');
    }
}