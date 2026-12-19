<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Makanan extends Model
{
    protected $table = 'makanans';

        protected $fillable = [
        'nama_makanan', 'nama_tempat', 'jumlah',
        'harga', 'batas_waktu', 'status', 'foto', 'user_id',
    ];

    protected $casts = [
        'batas_waktu' => 'datetime',
    ];
}