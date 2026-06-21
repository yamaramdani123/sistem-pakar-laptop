<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Gejala extends Model
{
    protected $table = 'gejala';

    protected $fillable = [
        'kode',
        'nama_gejala',
        'cf_pakar',
    ];

    public function basisPengetahuan(): HasMany
    {
        return $this->hasMany(BasisPengetahuan::class, 'gejala_id');
    }

    public function kerusakan(): BelongsToMany
    {
        return $this->belongsToMany(Kerusakan::class, 'basis_pengetahuan', 'gejala_id', 'kerusakan_id');
    }

    public function diagnosaDetail(): HasMany
    {
        return $this->hasMany(DiagnosaDetail::class, 'gejala_id');
    }
}
