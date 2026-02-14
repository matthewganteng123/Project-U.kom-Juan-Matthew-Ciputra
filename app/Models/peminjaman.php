<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_peminjaman';

    protected $fillable = [
        'id_peminjaman',
        'judul_buku',
        'tanggal_pinjam',
        'tanggal_kembali'
    ];

    //relasi

}
