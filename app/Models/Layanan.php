<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $fillable = [
        'nama_layanan',
        'deskripsi',
        'foto',
        'harga_mulai',
    ];

    public function pengajuans()
    {
        return $this->hasMany(Pengajuan::class);
    }
}
