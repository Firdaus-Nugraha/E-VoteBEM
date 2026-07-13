<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voting extends Model
{
    protected $table = 'voting';
    protected $primaryKey = 'id_voting';

    protected $fillable = [
        'nim',
        'id_kandidat',
        'id_jadwal',
        'waktu_voting',
    ];

    protected $casts = [
        'waktu_voting' => 'datetime',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }

    public function kandidat()
    {
        return $this->belongsTo(Kandidat::class, 'id_kandidat', 'id_kandidat');
    }

    public function jadwalVoting()
    {
        return $this->belongsTo(JadwalVoting::class, 'id_jadwal', 'id_jadwal');
    }
}
