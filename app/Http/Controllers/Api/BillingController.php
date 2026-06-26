<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Notifications\UpgradeRequestNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    use ResolvesHousehold;

    /**
     * Billing status: Pro/trial state, plan info, owner flag.
     * The mobile app renders the billing tab from this payload.
     * Actual Stripe checkout is handled in the web app, not here.
     */
    public function index(Request $request): JsonResponse
    {
        $household = $this->household($request);
        $user = $request->user();
        $isOwner = $household->isOwner($user);

        $subscription = $user->latestSubscription();

        return response()->json([
            'billing' => [
                'is_pro' => $household->isPro(),
                'is_owner' => $isOwner,
                'plan_name' => $subscription?->plan?->name,
                'plan_interval' => $subscription?->cycle,
                'trial_ends_at' => $user->trial_ends_at?->toIso8601String(),
                'on_trial' => $user->onTrial(),
                'trial_days_remaining' => $user->trial_ends_at && !$user->subscriber()
                    ? max(0, now()->diffInDays($user->trial_ends_at))
                    : null,
                'billing_config' => config('pointly.billing'),
            ],
        ]);
    }

    /**
     * Co-parent requests the owner to upgrade. Owner-only billing management
     * is enforced — non-owners just send a notification.
     */
    public function requestUpgrade(Request $request): JsonResponse
    {
        $household = $this->household($request);
        $user = $request->user();

        if ($household->isOwner($user)) {
            return response()->json([
                'message' => __('pointly.billing.owner_manage'),
            ], 422);
        }

        $owner = $household->owner;
        $owner?->notify(new UpgradeRequestNotification($user, $household->name));

        return response()->json([
            'requested' => true,
        ]);
    }
}
