<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatBarang extends Model
{
    protected $table = 'riwayat_barang';

    protected $fillable = [
        'barang_id',
        'nama_barang_snapshot',
        'jenis',
        'jumlah',
        'harga_beli_satuan',
        'total_biaya',
        'catatan',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}
