<?php

namespace App\Services;

use App\Models\Household;
use App\Models\Referral;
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

    public function creditQualifyingSignup(Household $refereeHousehold): void
    {
        $referral = Referral::where('referee_household_id', $refereeHousehold->id)
            ->where('status', 'pending')
            ->first();

        if (! $referral) {
            return;
        }

        $this->creditReferrer($referral);
    }

    public function creditReferrer(Referral $referral): void
    {
        if ($referral->status === 'credited') {
            return;
        }

        $referrer = $referral->referrer;
        $owner = $referrer?->owner;

        if (! $owner) {
            return;
        }

        $creditedCount = Referral::where('referrer_household_id', $referrer->id)
            ->where('status', 'credited')
            ->count();

        if ($creditedCount >= config('pointly.referral_max_months', 12)) {
            $referral->update(['status' => 'cap_reached']);

            return;
        }

        DB::transaction(function () use ($referral, $owner) {
            $trialEnd = $owner->trial_ends_at && $owner->trial_ends_at->isFuture()
                ? $owner->trial_ends_at->copy()->addMonth()
                : now()->addMonth();

            $owner->update(['trial_ends_at' => $trialEnd]);

            $referral->update([
                'status' => 'credited',
                'credited_at' => now(),
            ]);
        });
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
        ];
    }
}
