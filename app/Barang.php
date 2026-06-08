<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori_id',
        'satuan',
        'stok',
        'stok_minimum',
    ];

    public function kategori()
{
    return $this->belongsTo(Kategori::class, 'kategori_id');
}
}