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
    ];

    protected function casts(): array
    {
        return [
            'angkatan' => 'integer',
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

    public function lamaranAsprak()
    {
        return $this->hasMany(LamaranAsprak::class, 'nim', 'nim');
    }

    public function asistenPraktikum()
    {
        return $this->hasOne(AsistenPraktikum::class, 'nim', 'nim');
    }

    public function pesertaPraktikum()
    {
        return $this->hasMany(PesertaPraktikum::class, 'nim', 'nim');
    }
}