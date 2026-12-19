<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PassportFile extends Model
{
    protected $fillable = [
        'file_type',
        'path',
        'original_name',
    ];

    public function passport(): BelongsTo
    {
        return $this->belongsTo(Passport::class);
    }
}
