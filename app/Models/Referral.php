<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Referral extends Model
{
    protected $fillable = [
        'referrer_household_id',
        'referee_household_id',
        'status',
        'signup_at',
        'credited_at',
    ];

    protected function casts(): array
    {
        return [
            'signup_at' => 'datetime',
            'credited_at' => 'datetime',
        ];
    }

    public function referrer(): BelongsTo
    {
        return $this->belongsTo(Household::class, 'referrer_household_id');
    }

    public function referee(): BelongsTo
    {
        return $this->belongsTo(Household::class, 'referee_household_id');
    }
}
