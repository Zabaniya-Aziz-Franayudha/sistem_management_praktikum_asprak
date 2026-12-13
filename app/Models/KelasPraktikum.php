<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KelasPraktikum extends Model
{
    use HasFactory;

    protected $table = 'kelas_praktikum';
    protected $primaryKey = 'id_kelas';

    protected $fillable = [
        'kode_mk',
        'id_tahun_akademik',
        'nip',
        'nama_kelas',
        'kuota_kelas',
    ];

    protected function casts(): array
    {
        return [
            'kuota_kelas' => 'integer',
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

    public function dosenKoordinator()
    {
        return $this->belongsTo(DosenKoordinator::class, 'nip', 'nip');
    }

    public function jadwalShift()
    {
        return $this->hasMany(JadwalShift::class, 'id_kelas', 'id_kelas');
    }

    public function modulPraktikum()
    {
        return $this->hasMany(ModulPraktikum::class, 'id_kelas', 'id_kelas');
    }

    public function bobotPenilaian()
    {
        return $this->hasMany(BobotPenilaian::class, 'id_kelas', 'id_kelas');
    }

    public function tugasPraktikum()
    {
        return $this->hasMany(TugasPraktikum::class, 'id_kelas', 'id_kelas');
    }
}