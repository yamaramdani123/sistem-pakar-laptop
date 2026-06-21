<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Kerusakan extends Model
{
    protected $table = 'kerusakan';

    protected $fillable = [
        'kode',
        'nama_kerusakan',
        'deskripsi',
        'solusi',
    ];

    public function basisPengetahuan(): HasMany
    {
        return $this->hasMany(BasisPengetahuan::class, 'kerusakan_id');
    }

    public function gejala(): BelongsToMany
    {
        return $this->belongsToMany(Gejala::class, 'basis_pengetahuan', 'kerusakan_id', 'gejala_id');
    }

    public function diagnosa(): HasMany
    {
        return $this->hasMany(Diagnosa::class, 'hasil_kerusakan_id');
    }
}
