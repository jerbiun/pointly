<?php

namespace App\Services;

use App\Models\Completion;
use App\Models\Household;
use App\Models\Redemption;
use App\Models\Referral;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReferralService
{
    public function recordSignup(Household $refereeHousehold, ?Household $referrerHousehold): ?Referral
    {
        if (! $referrerHousehold || $referrerHousehold->id === $refereeHousehold->id) {
            return null;
        }

        $existing = Referral::where('referee_household_id', $refereeHousehold->id)->first();

        if ($existing) {
            return $existing;
        }

        return Referral::create([
            'referrer_household_id' => $referrerHousehold->id,
            'referee_household_id' => $refereeHousehold->id,
            'status' => 'pending',
            'signup_at' => now(),
        ]);
    }

    public function creditQualifyingReferral(Household $refereeHousehold): void
    {
        $referral = Referral::where('referee_household_id', $refereeHousehold->id)
            ->where('status', 'pending')
            ->first();

        if (! $referral || ! $this->meetsQualification($refereeHousehold)) {
            return;
        }

        $this->creditBothHouseholds($referral);
    }

    /** @deprecated Use creditQualifyingReferral() */
    public function creditQualifyingSignup(Household $refereeHousehold): void
    {
        $this->creditQualifyingReferral($refereeHousehold);
    }

    /** @deprecated Use creditBothHouseholds() */
    public function creditReferrer(Referral $referral): void
    {
        if ($referral->status !== 'pending') {
            return;
        }

        if ($this->meetsQualification($referral->referee)) {
            $this->creditBothHouseholds($referral);
        }
    }

    public function meetsQualification(Household $refereeHousehold): bool
    {
        $minRedemptions = config('pointly.referral_qualification.min_redemptions', 2);
        $minActiveDays = config('pointly.referral_qualification.min_active_days', 3);

        $redemptionCount = Redemption::where('household_id', $refereeHousehold->id)
            ->whereNull('reversed_at')
            ->count();

        if ($redemptionCount < $minRedemptions) {
            return false;
        }

        return $this->activeDaysCount($refereeHousehold) >= $minActiveDays;
    }

    public function creditBothHouseholds(Referral $referral): void
    {
        if ($referral->status === 'credited') {
            return;
        }

        $referrer = $referral->referrer;
        $referee = $referral->referee;

        if (! $referrer || ! $referee) {
            return;
        }

        $creditedCount = Referral::where('referrer_household_id', $referrer->id)
            ->where('status', 'credited')
            ->count();

        if ($creditedCount >= config('pointly.referral_max_months', 12)) {
            $referral->update(['status' => 'cap_reached']);

            return;
        }

        DB::transaction(function () use ($referral, $referrer, $referee) {
            $this->addProMonthToOwner($referrer->owner);
            $this->addProMonthToOwner($referee->owner);

            $referral->update([
                'status' => 'credited',
                'credited_at' => now(),
            ]);
        });
    }

    public function addProMonthToOwner(?User $owner): void
    {
        if (! $owner) {
            return;
        }

        $trialEnd = $owner->trial_ends_at && $owner->trial_ends_at->isFuture()
            ? $owner->trial_ends_at->copy()->addMonth()
            : now()->addMonth();

        $owner->update(['trial_ends_at' => $trialEnd]);
        $owner->clearUserCache();
    }

    public function activeDaysCount(Household $household): int
    {
        $completionDays = Completion::query()
            ->where('household_id', $household->id)
            ->whereNull('reversed_at')
            ->selectRaw('DATE(completed_at) as activity_date');

        $redemptionDays = Redemption::query()
            ->where('household_id', $household->id)
            ->whereNull('reversed_at')
            ->selectRaw('DATE(redeemed_at) as activity_date');

        return DB::query()
            ->fromSub($completionDays->union($redemptionDays), 'activity_days')
            ->distinct()
            ->count('activity_date');
    }

    public function historyFor(Household $household): array
    {
        $sent = Referral::with('referee')
            ->where('referrer_household_id', $household->id)
            ->latest('signup_at')
            ->get()
            ->map(fn ($r) => [
                'type' => 'sent',
                'household' => $r->referee,
                'status' => $r->status,
                'date' => $r->signup_at,
            ]);

        $received = null;
        if ($household->referred_by_household_id) {
            $ref = Referral::with('referrer')
                ->where('referee_household_id', $household->id)
                ->first();

            if ($ref) {
                $received = [
                    'type' => 'received',
                    'household' => $ref->referrer,
                    'status' => $ref->status,
                    'date' => $ref->signup_at,
                ];
            }
        }

        return [
            'sent' => $sent,
            'received' => $received,
            'referral_link' => url('/?ref='.$household->referral_code),
            'referral_code' => $household->referral_code,
            'referral_page_name' => $household->referral_page_name,
            'credited_months' => Referral::where('referrer_household_id', $household->id)
                ->where('status', 'credited')
                ->count(),
            'max_months' => config('pointly.referral_max_months', 12),
        ];
    }
}
