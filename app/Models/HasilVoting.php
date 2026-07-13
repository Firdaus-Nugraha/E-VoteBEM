<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilVoting extends Model
{
    protected $table = 'hasil_voting';
    protected $primaryKey = 'id_hasil';

    protected $fillable = [
        'id_kandidat',
        'id_jadwal',
        'jumlah_suara',
        'persentase',
    ];

    protected $casts = [
        'jumlah_suara' => 'integer',
        'persentase' => 'float',
    ];

    public function kandidat()
    {
        return $this->belongsTo(Kandidat::class, 'id_kandidat', 'id_kandidat');
    }

    public function jadwalVoting()
    {
        return $this->belongsTo(JadwalVoting::class, 'id_jadwal', 'id_jadwal');
    }
}
