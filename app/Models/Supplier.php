<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'supplier';
    protected $primaryKey = 'id_supplier';
    
    // PASTIKAN ADA NO_TELEPON DI SINI!
    protected $fillable = [
        'nama_supplier',
        'no_telepon', // TAMBAHKAN INI!
        'alamat',
    ];
}