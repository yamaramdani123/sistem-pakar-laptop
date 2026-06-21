<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempatServis extends Model
{
    protected $table = 'tempat_servis';

    protected $fillable = [
        'nama_toko',
        'alamat',
        'telepon',
        'maps_url',
    ];
}
