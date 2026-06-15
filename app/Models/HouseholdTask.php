<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HouseholdTask extends Model
{
    protected $fillable = [
        'household_id',
        'name',
        'emoji',
        'points',
        'recurring',
        'sort_order',
        'archived_at',
    ];

    protected function casts(): array
    {
        return [
            'points' => 'integer',
            'recurring' => 'boolean',
            'sort_order' => 'integer',
            'archived_at' => 'datetime',
        ];
    }

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(TaskAssignment::class);
    }

    public function completions(): HasMany
    {
        return $this->hasMany(Completion::class);
    }

    public function isAssignedToAllKids(): bool
    {
        return $this->assignments()->count() === 0;
    }
}
