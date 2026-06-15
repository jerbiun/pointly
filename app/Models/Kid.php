<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Kid extends Model
{
    protected $fillable = [
        'household_id',
        'name',
        'avatar_emoji',
        'age_group',
        'public_token',
        'points_balance',
        'current_streak',
        'last_completion_date',
        'archived_at',
    ];

    protected function casts(): array
    {
        return [
            'points_balance' => 'integer',
            'current_streak' => 'integer',
            'last_completion_date' => 'date',
            'archived_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Kid $kid) {
            if (empty($kid->public_token)) {
                do {
                    $token = Str::random(48);
                } while (self::where('public_token', $token)->exists());

                $kid->public_token = $token;
            }
        });
    }

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    public function completions(): HasMany
    {
        return $this->hasMany(Completion::class);
    }

    public function redemptions(): HasMany
    {
        return $this->hasMany(Redemption::class);
    }

    public function taskAssignments(): HasMany
    {
        return $this->hasMany(TaskAssignment::class);
    }

    public function regenerateToken(): void
    {
        do {
            $token = Str::random(48);
        } while (self::where('public_token', $token)->exists());

        $this->update(['public_token' => $token]);
    }

    public function kidLink(): string
    {
        return url('/kid?id='.$this->public_token);
    }

    public function assignedTasks()
    {
        return HouseholdTask::query()
            ->where('household_id', $this->household_id)
            ->whereNull('archived_at')
            ->where(function ($query) {
                $query->whereDoesntHave('assignments')
                    ->orWhereHas('assignments', fn ($q) => $q->where('kid_id', $this->id));
            })
            ->orderBy('sort_order')
            ->get();
    }

    public function completedTodayTaskIds(): array
    {
        return $this->completions()
            ->whereNull('reversed_at')
            ->whereDate('completed_at', today())
            ->pluck('household_task_id')
            ->all();
    }
}
