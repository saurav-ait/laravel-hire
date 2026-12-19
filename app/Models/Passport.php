<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Passport extends Model
{
    public const MARITAL_STATUSES = [
        'Single',
        'Married',
        'Widow',
        'Divorced',
    ];

    public const GENDERS = [
        'Male',
        'Female',
    ];

    protected $fillable = [
        'passport_number',
        'familyname',
        'givenname',
        'father_name',
        'mother_name',
        'date_of_birth',
        'place_of_birth',
        'gender',
        'nationality',
        'marital_status',
        'spouse_name',
        'occupation',
        'issue_date',
        'expiry_date',
        'place_of_issue',
        'address',
        'phone',
        'email',
        'country_id',
        'is_public',
        'profile_photo_path',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'issue_date' => 'date',
            'expiry_date' => 'date',
            'is_public' => 'boolean',
        ];
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function interestedJobTypes(): HasMany
    {
        return $this->hasMany(PassportJobInterest::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(PassportFile::class);
    }

    public function videoLinks(): HasMany
    {
        return $this->hasMany(PassportVideoLink::class);
    }
}
