<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesertaPraktikum extends Model
{
    use HasFactory;

    protected $table = 'peserta_praktikum';
    protected $primaryKey = 'id_peserta';

    protected $fillable = [
        'nim',
        'id_kelas',
        'tanggal_daftar',
        'status_keaktifan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_daftar' => 'date',
        ];
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status_keaktifan', 'Aktif');
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }

    public function kelasPraktikum()
    {
        return $this->belongsTo(KelasPraktikum::class, 'id_kelas', 'id_kelas');
    }

    public function presensiPraktikan()
    {
        return $this->hasMany(PresensiPraktikan::class, 'id_peserta', 'id_peserta');
    }

    public function pengumpulanTugas()
    {
        return $this->hasMany(PengumpulanTugas::class, 'id_peserta', 'id_peserta');
    }

    public function nilaiAkhir()
    {
        return $this->hasOne(NilaiAkhir::class, 'id_peserta', 'id_peserta');
    }
}