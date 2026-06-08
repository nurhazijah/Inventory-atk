<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
     

    protected $table = 'kategori';

    protected $fillable = [
        'kategori_id',
        'nama_kategori',
    ];

     public function barang()
    {
        return $this->belongsTo(Barang::class, 'kategori_id', 'kategori_id');
    }
}
