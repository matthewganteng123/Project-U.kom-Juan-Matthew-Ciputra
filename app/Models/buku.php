<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class buku extends Model
{
    protected $table = 'buku';
    protected $primaryKey = 'id_buku';

    protected $fillable = [
        'judul_buku',
        'penulis',
        'penerbit',
        'tahun',
        'stok_buku'
    ];

    //relasi

 


}
