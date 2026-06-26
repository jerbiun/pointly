<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kid;
use App\Models\Redemption;
use App\Models\Reward;
use App\Services\ReferralService;
use App\Services\RewardClaimService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class RedemptionController extends Controller
{
    use ResolvesHousehold;

    /**
     * Recent redemptions for the household, kid-filtered.
     */
    public function index(Request $request): JsonResponse
    {
        $household = $this->household($request);
        $filterKidId = $request->integer('kid_id') ?: null;

        $redemptions = Redemption::with(['kid', 'reward'])
            ->where('household_id', $household->id)
            ->whereNull('reversed_at')
            ->when($filterKidId, fn ($q) => $q->where('kid_id', $filterKidId))
            ->latest('redeemed_at')
            ->limit(30)
            ->get()
            ->map(fn ($r) => [
                'id' => $r->id,
                'kid_id' => $r->kid_id,
                'kid_name' => $r->kid?->name,
                'kid_avatar' => $r->kid?->avatar_emoji,
                'reward_id' => $r->reward_id,
                'reward_name' => $r->reward?->name,
                'reward_emoji' => $r->reward?->emoji,
                'points_spent' => $r->points_spent,
                'redeemed_at' => $r->redeemed_at?->toIso8601String(),
            ]);

        return response()->json(['redemptions' => $redemptions]);
    }

    /**
     * Parent-logged redemption for a kid. Delegates to RewardClaimService,
     * which also triggers referral qualification.
     */
    public function store(Request $request, RewardClaimService $rewardClaimService): JsonResponse
    {
        $household = $this->household($request);

        $data = $request->validate([
            'kid_id' => ['required', 'integer'],
            'reward_id' => ['required', 'integer'],
        ]);

        $kid = Kid::where('household_id', $household->id)
            ->whereNull('archived_at')
            ->findOrFail($data['kid_id']);

        $reward = Reward::where('household_id', $household->id)
            ->whereNull('archived_at')
            ->findOrFail($data['reward_id']);

        try {
            $redemption = $rewardClaimService->claim($kid, $reward);
        } catch (ValidationException $e) {
            throw $e;
        }

        $kid = $kid->fresh();

        return response()->json([
            'redemption' => [
                'id' => $redemption->id,
                'kid_id' => $redemption->kid_id,
                'reward_id' => $redemption->reward_id,
                'points_spent' => $redemption->points_spent,
                'redeemed_at' => $redemption->redeemed_at?->toIso8601String(),
            ],
            'kid_balance' => $kid->points_balance,
            'kid_name' => $kid->name,
            'reward_name' => $reward->name,
        ], 201);
    }

    /**
     * Reverse a redemption: mark reversed, restore points.
     */
    public function destroy(Request $request, Redemption $redemption, RewardClaimService $rewardClaimService): JsonResponse
    {
        $household = $this->household($request);

        if ($redemption->household_id !== $household->id) {
            abort(404);
        }

        $rewardClaimService->reverse($redemption);

        return response()->json(null, 204);
    }
}
