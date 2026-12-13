<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DosenKoordinator extends Model
{
    use HasFactory;

    protected $table = 'dosen_koordinator';
    protected $primaryKey = 'nip';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nip',
        'id_user',
        'nama_dosen',
        'email',
        'no_hp',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function kelasPraktikum()
    {
        return $this->hasMany(KelasPraktikum::class, 'nip', 'nip');
    }

    public function evaluasiKinerja()
    {
        return $this->hasMany(EvaluasiKinerja::class, 'nip', 'nip');
    }
}