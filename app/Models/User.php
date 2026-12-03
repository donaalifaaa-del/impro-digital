<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\FaceRegistration;
use App\Models\Absensi;
use App\Models\Laporan;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'password',
    'peran',
    'foto',
    'asal_sekolah',
    'jurusan',
    'nis_nim',
    'no_hp',
    'alamat',
    'tanggal_lahir',
    'mulai_magang',
    'selesai_magang',
])]
#[Hidden([
    'password',
    'remember_token',
])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'user_id');
    }

    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'user_id');
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'tanggal_lahir' => 'date',
            'mulai_magang' => 'date',
            'selesai_magang' => 'date',
        ];
    }

    public function jadwalIntern(): HasMany
{
    return $this->hasMany(JadwalIntern::class);
}

public function faceRegistration()
{
    return $this->hasOne(FaceRegistration::class, 'user_id');
}
}