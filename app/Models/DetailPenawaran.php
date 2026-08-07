<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenawaran extends Model
{
    protected $fillable = [
        'penawaran_id',
        'nama_pekerjaan',
        'deskripsi',
        'harga_satuan',
        'jumlah',
        'total_harga',
    ];

    public function penawaran()
    {
        return $this->belongsTo(Penawaran::class);
    }
}
