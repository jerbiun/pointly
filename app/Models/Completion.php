<?php

namespace App\Models;

use App\Enums\BonusType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Completion extends Model
{
    protected $fillable = [
        'household_id',
        'kid_id',
        'household_task_id',
        'points_earned',
        'logged_by_user_id',
        'bonus_type',
        'completed_at',
        'reversed_at',
    ];

    protected function casts(): array
    {
        return [
            'points_earned' => 'integer',
            'bonus_type' => BonusType::class,
            'completed_at' => 'datetime',
            'reversed_at' => 'datetime',
        ];
    }

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    public function kid(): BelongsTo
    {
        return $this->belongsTo(Kid::class);
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(HouseholdTask::class, 'household_task_id');
    }

    public function loggedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'logged_by_user_id');
    }

    public function isReversed(): bool
    {
        return $this->reversed_at !== null;
    }
}
