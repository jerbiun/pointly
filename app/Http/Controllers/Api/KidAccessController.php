<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Completion;
use App\Models\Kid;
use App\Models\Redemption;
use App\Models\Reward;
use App\Models\TaskBonus;
use App\Services\BonusService;
use App\Services\RewardClaimService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Passwordless kid access via unguessable public token. No JWT — these routes
 * are public and rate-limited. They only expose data for the single kid.
 */
class KidAccessController extends Controller
{
    /**
     * Kid summary: balance, streak, 7-day streak dots, doubler progress.
     */
    public function show(Request $request, string $token, BonusService $bonusService): JsonResponse
    {
        $kid = $this->resolveKid($token);

        return response()->json([
            'kid' => [
                'id' => $kid->id,
                'name' => $kid->name,
                'avatar_emoji' => $kid->avatar_emoji,
                'points_balance' => $kid->points_balance,
                'current_streak' => $kid->current_streak,
                'streak_enabled' => (bool) $kid->household->streak_enabled,
                'week_streak' => collect($bonusService->weekStreakDays($kid))->map(fn ($day) => [
                    'date' => $day['date']->toDateString(),
                    'completed' => $day['completed'],
                ]),
                'doubler' => $this->doublerPayload($bonusService->todaysDoublerForKid($kid)),
                'days_until_doubler' => $bonusService->daysUntilDoubler($kid),
                'bonus_chore_enabled' => (bool) $kid->household->bonus_chore_enabled,
            ],
        ]);
    }

    /**
     * Rewards available to claim, with a claimable flag based on balance.
     */
    public function rewards(Request $request, string $token): JsonResponse
    {
        $kid = $this->resolveKid($token);

        $rewards = Reward::where('household_id', $kid->household_id)
            ->whereNull('archived_at')
            ->orderBy('point_cost')
            ->get()
            ->map(fn ($reward) => [
                'id' => $reward->id,
                'name' => $reward->name,
                'emoji' => $reward->emoji,
                'point_cost' => $reward->point_cost,
                'claimable' => $kid->points_balance >= $reward->point_cost,
            ]);

        return response()->json([
            'balance' => $kid->points_balance,
            'rewards' => $rewards,
        ]);
    }

    /**
     * Claim a reward from the kid view.
     */
    public function redeem(Request $request, string $token, RewardClaimService $rewardClaimService): JsonResponse
    {
        $kid = $this->resolveKid($token);

        $data = $request->validate([
            'reward_id' => ['required', 'integer'],
        ]);

        $reward = Reward::where('household_id', $kid->household_id)
            ->whereNull('archived_at')
            ->findOrFail($data['reward_id']);

        try {
            $rewardClaimService->claim($kid, $reward);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => collect($e->errors())->flatten()->first(),
                'success' => false,
            ], 422);
        }

        $kid = $kid->fresh();

        return response()->json([
            'success' => true,
            'balance' => $kid->points_balance,
            'reward_name' => $reward->name,
            'reward_emoji' => $reward->emoji,
        ]);
    }

    /**
     * Merged completions + redemptions history for the kid (last 30).
     */
    public function history(Request $request, string $token): JsonResponse
    {
        $kid = $this->resolveKid($token);

        $completions = Completion::with('task')
            ->where('kid_id', $kid->id)
            ->whereNull('reversed_at')
            ->latest('completed_at')
            ->limit(30)
            ->get()
            ->map(fn ($c) => [
                'type' => 'completion',
                'id' => $c->id,
                'name' => $c->task?->name,
                'emoji' => $c->task?->emoji,
                'points' => $c->points_earned,
                'bonus_type' => $c->bonus_type->value,
                'at' => $c->completed_at?->toIso8601String(),
            ]);

        $redemptions = Redemption::with('reward')
            ->where('kid_id', $kid->id)
            ->whereNull('reversed_at')
            ->latest('redeemed_at')
            ->limit(30)
            ->get()
            ->map(fn ($r) => [
                'type' => 'redemption',
                'id' => $r->id,
                'name' => $r->reward?->name,
                'emoji' => $r->reward?->emoji,
                'points' => -$r->points_spent,
                'at' => $r->redeemed_at?->toIso8601String(),
            ]);

        $history = $completions->concat($redemptions)->sortByDesc('at')->values();

        return response()->json(['history' => $history]);
    }

    private function resolveKid(string $token): Kid
    {
        $kid = Kid::where('public_token', $token)
            ->whereNull('archived_at')
            ->first();

        if (! $kid) {
            throw new NotFoundHttpException(__('pointly.kid.invalid_link'));
        }

        return $kid;
    }

    private function doublerPayload(?TaskBonus $bonus): ?array
    {
        if (! $bonus) {
            return null;
        }

        return [
            'task_id' => $bonus->household_task_id,
            'bonus_type' => $bonus->bonus_type->value,
        ];
    }
}
