<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Completion;
use App\Models\HouseholdTask;
use App\Models\Kid;
use App\Models\Redemption;
use App\Services\BonusService;
use App\Services\TaskLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CompletionController extends Controller
{
    use ResolvesHousehold;

    /**
     * Recent household activity (completions + redemptions), kid-filtered.
     * Mirrors Dashboard::render() activity feed.
     */
    public function index(Request $request): JsonResponse
    {
        $household = $this->household($request);
        $filterKidId = $request->integer('kid_id') ?: null;

        $completions = Completion::with(['kid', 'task', 'loggedBy'])
            ->where('household_id', $household->id)
            ->whereNull('reversed_at')
            ->when($filterKidId, fn ($q) => $q->where('kid_id', $filterKidId))
            ->latest('completed_at')
            ->limit(20)
            ->get()
            ->map(fn ($c) => $this->activityRow('completion', $c, $c->completed_at));

        $redemptions = Redemption::with(['kid', 'reward'])
            ->where('household_id', $household->id)
            ->whereNull('reversed_at')
            ->when($filterKidId, fn ($q) => $q->where('kid_id', $filterKidId))
            ->latest('redeemed_at')
            ->limit(20)
            ->get()
            ->map(fn ($r) => $this->activityRow('redemption', $r, $r->redeemed_at));

        $activities = $completions->concat($redemptions)
            ->sortByDesc('at')
            ->values();

        return response()->json(['activities' => $activities]);
    }

    /**
     * Log a completed task. Delegates to TaskLogService (applies Doubler,
     * updates streak, tracks analytics). Returns the success payload.
     */
    public function store(Request $request, TaskLogService $taskLogService, BonusService $bonusService): JsonResponse
    {
        $household = $this->household($request);
        $user = $request->user();

        $data = $request->validate([
            'kid_id' => ['required', 'integer'],
            'task_id' => ['required', 'integer'],
        ]);

        $kid = Kid::where('household_id', $household->id)
            ->whereNull('archived_at')
            ->findOrFail($data['kid_id']);

        $task = HouseholdTask::where('household_id', $household->id)
            ->whereNull('archived_at')
            ->findOrFail($data['task_id']);

        try {
            $completion = $taskLogService->log($household, $kid, $task, $user);
        } catch (ValidationException $e) {
            throw $e;
        }

        $kid = $kid->fresh();

        return response()->json([
            'completion' => $this->completionPayload($completion),
            'points_earned' => $completion->points_earned,
            'bonus_type' => $completion->bonus_type->value,
            'bonus_applied' => $completion->bonus_type->value !== 'none',
            'kid_balance' => $kid->points_balance,
            'kid_name' => $kid->name,
            'task_name' => $task->name,
            'streak' => $kid->current_streak,
            'milestone' => $bonusService->streakMilestone($kid->current_streak),
        ], 201);
    }

    /**
     * Reverse a completion (undo): mark reversed, decrement balance.
     */
    public function destroy(Request $request, Completion $completion, TaskLogService $taskLogService): JsonResponse
    {
        $household = $this->household($request);

        if ($completion->household_id !== $household->id) {
            abort(404);
        }

        $taskLogService->reverse($completion);

        return response()->json(null, 204);
    }

    private function activityRow(string $type, $item, $at): array
    {
        if ($type === 'completion') {
            return [
                'type' => 'completion',
                'id' => $item->id,
                'kid_id' => $item->kid_id,
                'kid_name' => $item->kid?->name,
                'kid_avatar' => $item->kid?->avatar_emoji,
                'task_id' => $item->household_task_id,
                'task_name' => $item->task?->name,
                'task_emoji' => $item->task?->emoji,
                'points' => $item->points_earned,
                'bonus_type' => $item->bonus_type->value,
                'logged_by' => $item->loggedBy?->name,
                'at' => $item->completed_at?->toIso8601String(),
            ];
        }

        return [
            'type' => 'redemption',
            'id' => $item->id,
            'kid_id' => $item->kid_id,
            'kid_name' => $item->kid?->name,
            'kid_avatar' => $item->kid?->avatar_emoji,
            'reward_id' => $item->reward_id,
            'reward_name' => $item->reward?->name,
            'reward_emoji' => $item->reward?->emoji,
            'points' => -$item->points_spent,
            'at' => $item->redeemed_at?->toIso8601String(),
        ];
    }

    private function completionPayload(Completion $completion): array
    {
        return [
            'id' => $completion->id,
            'kid_id' => $completion->kid_id,
            'task_id' => $completion->household_task_id,
            'points_earned' => $completion->points_earned,
            'bonus_type' => $completion->bonus_type->value,
            'completed_at' => $completion->completed_at?->toIso8601String(),
        ];
    }
}
