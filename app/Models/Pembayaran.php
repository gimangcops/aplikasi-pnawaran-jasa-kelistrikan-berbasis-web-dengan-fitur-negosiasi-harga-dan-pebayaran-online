<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [
        'invoice_id',
        'bukti_transfer',
        'nama_pengirim',
        'bank_pengirim',
        'tanggal_bayar',
        'jumlah_bayar',
        'status',
        'catatan_admin',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
