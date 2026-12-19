<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PassportVideoLink extends Model
{
    protected $fillable = [
        'url',
    ];

    public function passport(): BelongsTo
    {
        return $this->belongsTo(Passport::class);
    }
}
