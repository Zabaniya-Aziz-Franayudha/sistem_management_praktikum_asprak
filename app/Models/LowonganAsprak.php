<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LowonganAsprak extends Model
{
    use HasFactory;

    protected $table = 'lowongan_asprak';
    protected $primaryKey = 'id_lowongan';

    protected $fillable = [
        'kode_mk',
        'id_tahun_akademik',
        'kuota',
        'tanggal_buka',
        'tanggal_tutup',
        'status_lowongan',
    ];

    protected function casts(): array
    {
        return [
            'kuota'         => 'integer',
            'tanggal_buka'  => 'date',
            'tanggal_tutup' => 'date',
        ];
    }

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class, 'kode_mk', 'kode_mk');
    }

    public function tahunAkademik()
    {
        return $this->belongsTo(TahunAkademik::class, 'id_tahun_akademik', 'id_tahun_akademik');
    }

    public function seleksiAsprak()
    {
        return $this->hasMany(SeleksiAsprak::class, 'id_lowongan', 'id_lowongan');
    }

    public function pelamar()
    {
        return $this->belongsToMany(
            Mahasiswa::class,
            'seleksi_asprak',
            'id_lowongan',
            'nim'
        )->withPivot([
            'id_seleksi',
            'tanggal_lamar',
            'file_cv',
            'file_transkrip',
            'nilai_tes_tulis',
            'nilai_wawancara',
            'nilai_akhir',
            'catatan_penguji',
            'status_seleksi',
        ])->withTimestamps();
    }
}