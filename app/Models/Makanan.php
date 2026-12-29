<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Makanan extends Model
{
    protected $table = 'makanans';

    protected $fillable = [
        'user_id',
        'nama_makanan',
        'nama_tempat',
        'jumlah',
        'harga',
        'batas_waktu',
        'status',
        'foto',
        'link_maps',
        'nomor_wa',
    ];

    protected $casts = [
        'batas_waktu' => 'datetime',
    ];
        public function reservasis()
    {
        return $this->hasMany(Reservasi::class);
    }
}