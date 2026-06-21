<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Diagnosa extends Model
{
    protected $table = 'diagnosa';

    protected $fillable = [
        'hasil_kerusakan_id',
        'nilai_cf',
        'persentase',
    ];

    public function kerusakan(): BelongsTo
    {
        return $this->belongsTo(Kerusakan::class, 'hasil_kerusakan_id');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DiagnosaDetail::class, 'diagnosa_id');
    }
}
