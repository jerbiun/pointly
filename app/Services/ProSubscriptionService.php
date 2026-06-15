<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Wave\Plan;
use Wave\Subscription;

class ProSubscriptionService
{
    public function extend(User $user, int $months, string $vendorSlug = 'reward_card'): void
    {
        $planName = config('pointly.reward_cards.pro_plan_name', 'Pro');
        $plan = Plan::getByName($planName) ?? Plan::where('active', true)->orderByDesc('id')->first();

        if (! $plan) {
            throw ValidationException::withMessages([
                'plan' => [__('pointly.payments.no_pro_plan')],
            ]);
        }

        $subscription = $user->subscriptions()
            ->where('status', 'active')
            ->whereIn('vendor_slug', ['reward_card', 'tunisia_d17', 'tunisia_bank', 'tunisia_postal'])
            ->first();

        $baseDate = now();

        if ($subscription && $subscription->ends_at && $subscription->ends_at->isFuture()) {
            $baseDate = $subscription->ends_at;
        }

        $endsAt = $baseDate->copy()->addMonths($months);

        if ($subscription) {
            $subscription->update([
                'ends_at' => $endsAt,
                'vendor_slug' => $vendorSlug,
                'plan_id' => $plan->id,
            ]);
        } else {
            Subscription::create([
                'billable_type' => 'user',
                'billable_id' => $user->id,
                'plan_id' => $plan->id,
                'vendor_slug' => $vendorSlug,
                'vendor_subscription_id' => 'tn_'.Str::uuid(),
                'cycle' => $months >= 12 ? 'year' : 'month',
                'status' => 'active',
                'ends_at' => $endsAt,
            ]);
        }

        $user->switchPlans($plan);
        $user->clearUserCache();
    }
}
