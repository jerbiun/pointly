<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Household extends Model
{
    protected $fillable = [
        'name',
        'owner_user_id',
        'referral_code',
        'referral_page_name',
        'referred_by_household_id',
        'streak_enabled',
        'bonus_chore_enabled',
        'onboarding_completed',
        'whatsapp_number',
        'whatsapp_notifications',
        'calendar_token',
    ];

    protected function casts(): array
    {
        return [
            'streak_enabled' => 'boolean',
            'bonus_chore_enabled' => 'boolean',
            'onboarding_completed' => 'boolean',
            'whatsapp_notifications' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Household $household) {
            if (empty($household->referral_code)) {
                do {
                    $code = Str::upper(Str::random(8));
                } while (self::where('referral_code', $code)->exists());

                $household->referral_code = $code;
            }
        });
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(HouseholdMember::class);
    }

    public function kids(): HasMany
    {
        return $this->hasMany(Kid::class);
    }

    public function activeKids(): HasMany
    {
        return $this->kids()->whereNull('archived_at');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(HouseholdTask::class);
    }

    public function activeTasks(): HasMany
    {
        return $this->tasks()->whereNull('archived_at');
    }

    public function rewards(): HasMany
    {
        return $this->hasMany(Reward::class);
    }

    public function activeRewards(): HasMany
    {
        return $this->rewards()->whereNull('archived_at');
    }

    public function completions(): HasMany
    {
        return $this->hasMany(Completion::class);
    }

    public function redemptions(): HasMany
    {
        return $this->hasMany(Redemption::class);
    }

    public function invites(): HasMany
    {
        return $this->hasMany(HouseholdInvite::class);
    }

    public function shortcutTokens(): HasMany
    {
        return $this->hasMany(ShortcutToken::class);
    }

    public function analyticsEvents(): HasMany
    {
        return $this->hasMany(AnalyticsEvent::class);
    }

    public function referralsSent(): HasMany
    {
        return $this->hasMany(Referral::class, 'referrer_household_id');
    }

    public function referralReceived(): HasMany
    {
        return $this->hasMany(Referral::class, 'referee_household_id');
    }

    public function referredBy(): BelongsTo
    {
        return $this->belongsTo(Household::class, 'referred_by_household_id');
    }

    public function isPro(): bool
    {
        $owner = $this->owner;

        if (! $owner) {
            return false;
        }

        return $owner->subscriber() || $owner->onTrial();
    }

    public function limit(string $key): ?int
    {
        if ($this->isPro()) {
            return null;
        }

        return config("pointly.free_limits.{$key}");
    }

    /**
     * Check if a user can create another household (before a Household
     * instance exists). Pro users are unlimited.
     */
    public static function userCanCreateHousehold(User $user): bool
    {
        if ($user->subscriber() || $user->onTrial()) {
            return true;
        }

        $limit = config('pointly.free_limits.households');

        if ($limit === null) {
            return true;
        }

        return $user->ownsHousehold()->count() < $limit;
    }

    public function canAdd(string $resource): bool
    {
        $limit = $this->limit($resource);

        if ($limit === null) {
            return true;
        }

        return match ($resource) {
            'households' => $this->owner && $this->owner->ownsHousehold()->count() < $limit,
            'kids' => $this->activeKids()->count() < $limit,
            'tasks' => $this->activeTasks()->count() < $limit,
            'rewards' => $this->activeRewards()->count() < $limit,
            default => true,
        };
    }

    public function isOwner(User $user): bool
    {
        return $this->owner_user_id === $user->id;
    }

    public function hasMember(User $user): bool
    {
        return $this->members()->where('user_id', $user->id)->exists();
    }

    public function memberFor(User $user): ?HouseholdMember
    {
        return $this->members()->where('user_id', $user->id)->first();
    }
}
