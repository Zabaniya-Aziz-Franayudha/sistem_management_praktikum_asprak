<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    use HasFactory;

    protected $table = 'mata_kuliah';
    protected $primaryKey = 'kode_mk';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode_mk',
        'kode_prodi',
        'nama_mk',
        'sks',
        'semester_paket',
    ];

    protected function casts(): array
    {
        return [
            'sks' => 'integer',
            'semester_paket' => 'integer',
        ];
    }

    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class, 'kode_prodi', 'kode_prodi');
    }

    public function prasyarat()
    {
        return $this->belongsToMany(
            MataKuliah::class,
            'prasyarat_mk',
            'kode_mk',
            'kode_mk_prasyarat'
        )->withPivot('id_prasyarat', 'nilai_minimum', 'keterangan')->withTimestamps();
    }

    public function menjadiPrasyaratUntuk()
    {
        return $this->belongsToMany(
            MataKuliah::class,
            'prasyarat_mk',
            'kode_mk_prasyarat',
            'kode_mk'
        )->withPivot('id_prasyarat', 'nilai_minimum', 'keterangan')->withTimestamps();
    }

    public function riwayatNilaiPrasyarat()
    {
        return $this->hasMany(RiwayatNilaiPrasyarat::class, 'kode_mk', 'kode_mk');
    }

    public function lowonganAsprak()
    {
        return $this->hasMany(LowonganAsprak::class, 'kode_mk', 'kode_mk');
    }

    public function kelasPraktikum()
    {
        return $this->hasMany(KelasPraktikum::class, 'kode_mk', 'kode_mk');
    }
}