<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalVoting extends Model
{
    protected $table = 'jadwal_voting';
    protected $primaryKey = 'id_jadwal';

    protected $fillable = [
        'nama_pemilihan',
        'deskripsi',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'hasil_diumumkan',
    ];

    protected $casts = [
        'tanggal_mulai' => 'datetime',
        'tanggal_selesai' => 'datetime',
    ];

    public function voting()
    {
        return $this->hasMany(Voting::class, 'id_jadwal', 'id_jadwal');
    }

    public function hasilVoting()
    {
        return $this->hasMany(HasilVoting::class, 'id_jadwal', 'id_jadwal');
    }
}
