<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensi';

    protected $fillable = [
        'user_id',
        'jadwal_id',
        'tanggal',

        // Presensi datang
        'jam_masuk',
        'foto',
        'longitude',
        'latitude',
        'akurasi',
        'menit_terlambat',
        'status',

        // Presensi pulang
        'jam_pulang',
        'foto_pulang',
        'latitude_pulang',
        'longitude_pulang',
        'akurasi_pulang',
        'alasan_pulang',
        'keterangan_pulang',
        'status_pulang',

        // Verifikasi kepulangan
        'status_verifikasi_pulang',
        'diverifikasi_pulang_oleh',
        'diverifikasi_pulang_pada',
        'catatan_verifikasi_pulang',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jam_masuk' => 'datetime:H:i:s',
            'jam_pulang' => 'datetime:H:i:s',
            'akurasi' => 'decimal:2',
            'akurasi_pulang' => 'decimal:2',
            'menit_terlambat' => 'integer',
            'diverifikasi_pulang_pada' => 'datetime',
        ];
    }

    // Relasi dengan peserta magang
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi dengan jadwal
    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'jadwal_id');
    }

    // Admin yang memverifikasi kepulangan
    public function verifikatorPulang()
    {
        return $this->belongsTo(
            User::class,
            'diverifikasi_pulang_oleh'
        );
    }
}
