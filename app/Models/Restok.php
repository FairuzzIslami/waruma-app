<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restok extends Model
{
    protected $table = 'restok';

    protected $fillable = [
        'barang_id',
        'users_id',
        'jumlah',
        'harga_beli_satuan',
        'total_biaya',
        'catatan',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public function operasional()
    {
        return $this->hasOne(Operasional::class, 'restok_id');
    }
}
