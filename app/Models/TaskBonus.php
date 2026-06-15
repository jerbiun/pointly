<?php

namespace App\Models;

use App\Enums\BonusType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskBonus extends Model
{
    protected $fillable = [
        'household_id',
        'kid_id',
        'household_task_id',
        'bonus_type',
        'date',
        'pinned',
        'claimed_completion_id',
    ];

    protected function casts(): array
    {
        return [
            'bonus_type' => BonusType::class,
            'date' => 'date',
            'pinned' => 'boolean',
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
}
