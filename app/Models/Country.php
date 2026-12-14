<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    public const ACTIVE = 'active';

    public const INACTIVE = 'inactive';

    protected $fillable = [
        'name',
        'status',
    ];
}
