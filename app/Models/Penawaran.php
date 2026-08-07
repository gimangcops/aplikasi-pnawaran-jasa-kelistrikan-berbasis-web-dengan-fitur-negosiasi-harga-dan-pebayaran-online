<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penawaran extends Model
{
    protected $fillable = [
        'pengajuan_id',
        'nomor_penawaran',
        'tanggal_penawaran',
        'catatan',
        'total_harga',
        'total_disepakati',
        'status',
    ];

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }

    public function detailPenawarans()
    {
        return $this->hasMany(DetailPenawaran::class);
    }

    public function negosiasis()
    {
        return $this->hasMany(Negosiasi::class)->oldest();
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }
}
