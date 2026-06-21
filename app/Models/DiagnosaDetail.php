<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiagnosaDetail extends Model
{
    protected $table = 'diagnosa_detail';

    protected $fillable = [
        'diagnosa_id',
        'gejala_id',
        'cf_user',
        'cf_hasil',
    ];

    public function diagnosa(): BelongsTo
    {
        return $this->belongsTo(Diagnosa::class, 'diagnosa_id');
    }

    public function gejala(): BelongsTo
    {
        return $this->belongsTo(Gejala::class, 'gejala_id');
    }
}
