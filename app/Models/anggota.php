<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class anggota extends Model
{
    protected $table = 'anggota';
    protected $primaryKey = 'id_anggota';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_telp',
        'alamat',
        'status_aktif'
    ];

    //relasi

   
    
}
