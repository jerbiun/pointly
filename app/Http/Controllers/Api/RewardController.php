<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Household;
use App\Models\Reward;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Validation\ValidationException;

class RewardController extends Controller
{
    use ResolvesHousehold;

    /**
     * Active rewards ordered by cost, with an approximate "tasks needed" estimate.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $household = $this->household($request);

        $avgPoints = (float) ($household->activeTasks()->avg('points') ?: 5);

        return RewardResource::collection(
            $household->activeRewards()->orderBy('point_cost')->get()
        )->additional([
            'meta' => [
                'avg_points_per_task' => $avgPoints,
                'quick_starts' => config('pointly.quick_start_rewards'),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $household = $this->household($request);

        if (! $household->canAdd('rewards')) {
            throw ValidationException::withMessages([
                'rewards' => [__('pointly.errors.limit_reached')],
            ]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'emoji' => ['nullable', 'string', 'max:10'],
            'point_cost' => ['required', 'integer', 'min:1', 'max:9999'],
        ]);

        $reward = Reward::create([
            'household_id' => $household->id,
            'name' => $data['name'],
            'emoji' => $data['emoji'] ?? '🎁',
            'point_cost' => $data['point_cost'],
        ]);

        return (new RewardResource($reward))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Reward $reward): JsonResource
    {
        $household = $this->household($request);
        $this->authorizeReward($household, $reward);

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:100'],
            'emoji' => ['sometimes', 'string', 'max:10'],
            'point_cost' => ['sometimes', 'required', 'integer', 'min:1', 'max:9999'],
        ]);

        $reward->update($data);

        return new RewardResource($reward->fresh());
    }

    /**
     * Archive a reward; historical redemptions are preserved.
     */
    public function destroy(Request $request, Reward $reward): JsonResponse
    {
        return $this->archive($request, $reward);
    }

    public function archive(Request $request, Reward $reward): JsonResponse
    {
        $household = $this->household($request);
        $this->authorizeReward($household, $reward);

        $reward->update(['archived_at' => now()]);

        return response()->json(null, 204);
    }

    public function restore(Request $request, Reward $reward): JsonResource
    {
        $household = $this->household($request);
        $this->authorizeReward($household, $reward);

        $reward->update(['archived_at' => null]);

        return new RewardResource($reward->fresh());
    }

    /**
     * One-tap create from the preset quick-start list.
     */
    public function quickStart(Request $request, int $index): JsonResource
    {
        $household = $this->household($request);
        $preset = config("pointly.quick_start_rewards.{$index}");

        if (! $preset || ! $household->canAdd('rewards')) {
            throw ValidationException::withMessages([
                'rewards' => [__('pointly.errors.limit_reached')],
            ]);
        }

        $reward = Reward::create([
            'household_id' => $household->id,
            'name' => $preset['name'],
            'emoji' => $preset['emoji'],
            'point_cost' => $preset['point_cost'],
        ]);

        return new RewardResource($reward);
    }

    private function authorizeReward($household, Reward $reward): void
    {
        if ($reward->household_id !== $household->id) {
            abort(404);
        }
    }
}

class RewardResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'emoji' => $this->emoji,
            'point_cost' => $this->point_cost,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
