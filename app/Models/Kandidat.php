<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kandidat extends Model
{
    protected $table = 'kandidat';
    protected $primaryKey = 'id_kandidat';

    protected $fillable = [
        'nama_ketua',
        'nama_wakil',
        'visi',
        'misi',
        'foto',
        'nomor_urut',
    ];

    public function voting()
    {
        return $this->hasMany(Voting::class, 'id_kandidat', 'id_kandidat');
    }

    public function hasilVoting()
    {
        return $this->hasMany(HasilVoting::class, 'id_kandidat', 'id_kandidat');
    }
}
