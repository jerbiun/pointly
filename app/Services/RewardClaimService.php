<?php

namespace App\Services;

use App\Models\Kid;
use App\Models\Redemption;
use App\Models\Reward;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RewardClaimService
{
    public function claim(Kid $kid, Reward $reward): Redemption
    {
        if ($reward->household_id !== $kid->household_id || $reward->archived_at) {
            throw ValidationException::withMessages([
                'reward' => [__('pointly.errors.invalid_reward')],
            ]);
        }

        if ($kid->points_balance < $reward->point_cost) {
            throw ValidationException::withMessages([
                'reward' => [__('pointly.errors.not_enough_points')],
            ]);
        }

        return DB::transaction(function () use ($kid, $reward) {
            $kid->decrement('points_balance', $reward->point_cost);

            $redemption = Redemption::create([
                'household_id' => $kid->household_id,
                'kid_id' => $kid->id,
                'reward_id' => $reward->id,
                'points_spent' => $reward->point_cost,
                'redeemed_at' => now(),
            ]);

            $household = $kid->household;

            app(AnalyticsService::class)->track('reward_claimed', $household, null, $kid, [
                'reward_id' => $reward->id,
                'points' => $reward->point_cost,
            ]);

            app(WhatsAppService::class)->notifyRewardClaimed($household, $kid->name, $reward->name, $reward->point_cost);

            app(ReferralService::class)->creditQualifyingReferral($household->fresh());

            return $redemption;
        });
    }

    public function reverse(Redemption $redemption): void
    {
        if ($redemption->isReversed()) {
            return;
        }

        DB::transaction(function () use ($redemption) {
            $redemption->update(['reversed_at' => now()]);
            $redemption->kid->increment('points_balance', $redemption->points_spent);
        });
    }
}
