<?php

namespace App\Services;

use App\Enums\HouseholdRole;
use App\Models\Household;
use App\Models\HouseholdMember;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class HouseholdService
{
    public function __construct(
        private ReferralService $referralService,
    ) {}

    public function createForUser(User $user, string $name, ?string $referralCode = null): Household
    {
        return DB::transaction(function () use ($user, $name, $referralCode) {
            $referredBy = null;

            if ($referralCode) {
                $referredBy = Household::where('referral_code', strtoupper($referralCode))->first();
            }

            $household = Household::create([
                'name' => $name,
                'owner_user_id' => $user->id,
                'referred_by_household_id' => $referredBy?->id,
            ]);

            HouseholdMember::create([
                'household_id' => $household->id,
                'user_id' => $user->id,
                'role' => HouseholdRole::Owner,
                'display_name' => $user->name,
                'avatar_emoji' => $user->avatar_emoji ?? '👤',
            ]);

            $this->referralService->recordSignup($household, $referredBy);

            return $household;
        });
    }

    public function forUser(User $user): ?Household
    {
        return $user->household();
    }
}
