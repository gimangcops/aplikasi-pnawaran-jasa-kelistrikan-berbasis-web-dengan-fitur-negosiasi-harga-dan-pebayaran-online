<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Negosiasi extends Model
{
    protected $fillable = [
        'penawaran_id',
        'user_id',
        'harga_usulan',
        'catatan',
        'is_kesepakatan',
    ];

    protected $casts = [
        'is_kesepakatan' => 'boolean',
    ];

    public function penawaran()
    {
        return $this->belongsTo(Penawaran::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
