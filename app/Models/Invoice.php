<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'penawaran_id',
        'nomor_invoice',
        'tanggal_invoice',
        'total_tagihan',
        'status',
    ];

    public function penawaran()
    {
        return $this->belongsTo(Penawaran::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }
}
