<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';
    protected $primaryKey = 'nim';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nim',
        'id_user',
        'kode_prodi',
        'nama',
        'angkatan',
        'email',
        'is_asprak',
        'status_asprak',
        'nama_bank',
        'no_rekening',
    ];

    protected function casts(): array
    {
        return [
            'angkatan'  => 'integer',
            'is_asprak' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class, 'kode_prodi', 'kode_prodi');
    }

    public function riwayatNilaiPrasyarat()
    {
        return $this->hasMany(RiwayatNilaiPrasyarat::class, 'nim', 'nim');
    }

    // Relasi Many-to-Many dengan LowonganAsprak melalui tabel seleksi_asprak
    public function lowonganDilamar()
    {
        return $this->belongsToMany(
            LowonganAsprak::class,
            'seleksi_asprak',
            'nim',
            'id_lowongan'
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

    public function seleksiAsprak()
    {
        return $this->hasMany(SeleksiAsprak::class, 'nim', 'nim');
    }

    public function penugasanAsprak()
    {
        return $this->hasMany(PenugasanAsprak::class, 'nim', 'nim');
    }

    public function pesertaPraktikum()
    {
        return $this->hasMany(PesertaPraktikum::class, 'nim', 'nim');
    }

    public function presensiAsprak()
    {
        return $this->hasMany(PresensiAsprak::class, 'nim', 'nim');
    }

    public function sertifikatAsprak()
    {
        return $this->hasMany(SertifikatAsprak::class, 'nim', 'nim');
    }

    public function pengajuanInhal()
    {
        return $this->hasMany(PengajuanInhal::class, 'nim', 'nim');
    }
}