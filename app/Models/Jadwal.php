<?php

namespace App\Models;

use App\Models\Absensi;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwal';

    protected $fillable = [
        'hari',
        'shift',
        'jam_mulai',
        'jam_selesai',
    ];

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'jadwal_id');
    }

    public function jadwalIntern()
    {
        return $this->hasMany(JadwalIntern::class);
    }
}