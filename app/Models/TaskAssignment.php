<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskAssignment extends Model
{
    protected $fillable = [
        'household_id',
        'household_task_id',
        'kid_id',
    ];

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(HouseholdTask::class, 'household_task_id');
    }

    public function kid(): BelongsTo
    {
        return $this->belongsTo(Kid::class);
    }
}
