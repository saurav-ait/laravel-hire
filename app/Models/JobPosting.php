<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobPosting extends Model
{
    public const CATEGORIES = [
        'Construction Jobs',
        'Welding Jobs',
        'Driving Jobs',
        'Hotel-Restaurant Jobs',
        'Factory Jobs',
        'Agriculture Jobs',
    ];

    public const SALARY_CURRENCIES = [
        'EUR' => ['name' => 'Euro', 'symbol' => '€'],
        'USD' => ['name' => 'US dollar', 'symbol' => '$'],
        'GBP' => ['name' => 'British pound', 'symbol' => '£'],
        'RSD' => ['name' => 'Serbian dinar', 'symbol' => 'дин.'],
        'INR' => ['name' => 'Indian rupee', 'symbol' => '₹'],
        'BDT' => ['name' => 'Bangladeshi taka', 'symbol' => '৳'],
        'AED' => ['name' => 'UAE dirham', 'symbol' => 'د.إ'],
        'CHF' => ['name' => 'Swiss franc', 'symbol' => 'CHF'],
        'CAD' => ['name' => 'Canadian dollar', 'symbol' => '$'],
        'AUD' => ['name' => 'Australian dollar', 'symbol' => '$'],
        'JPY' => ['name' => 'Japanese yen', 'symbol' => '¥'],
    ];

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'location',
        'category',
        'salary',
        'salary_currency',
        'employment_type',
        'status',
    ];

    public function getFormattedSalaryAttribute(): string
    {
        $symbol = self::SALARY_CURRENCIES[$this->salary_currency]['symbol'] ?? null;

        return $symbol ? "{$symbol} {$this->salary}" : ($this->salary ?: 'Negotiable');
    }

    public function employer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
