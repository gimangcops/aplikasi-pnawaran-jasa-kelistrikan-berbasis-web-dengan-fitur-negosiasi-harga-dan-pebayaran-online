<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    protected $fillable = [
        'user_id',
        'layanan_id',
        'deskripsi_kebutuhan',
        'alamat_lokasi',
        'tanggal_pengajuan',
        'no_hp',
        'lampiran',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }

    public function penawaran()
    {
        return $this->hasOne(Penawaran::class);
    }

    public function komentars()
    {
        return $this->hasMany(Komentar::class)->latest();
    }
}
