<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';

    // Nonaktifkan updated_at karena di migration hanya ada created_at
    public $timestamps = false;

    protected $fillable = [
        'nama_kategori',
        'parent_id',
    ];

    public function parent()
    {
        return $this->belongsTo(Kategori::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Kategori::class, 'parent_id');
    }

    public function barang()
    {
        return $this->hasMany(Barang::class, 'kategori_id');
    }
}
