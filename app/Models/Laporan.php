<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';

    protected $fillable = [
        'user_id',
        'tanggal',
        'judul',
        'deskripsi',
        'status',
        'durasi',
        'file',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}