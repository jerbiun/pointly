<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Completion;
use App\Models\Household;
use App\Models\Kid;
use App\Models\Reward;
use App\Services\InsightsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InsightsController extends Controller
{
    use ResolvesHousehold;

    /**
     * Weekly insights: chart, totals, per-kid summaries, top tasks, trend.
     */
    public function weekly(Request $request, InsightsService $insightsService): JsonResponse
    {
        $household = $this->household($request);
        $data = $insightsService->forHousehold($household);

        return response()->json([
            'insights' => [
                'chart' => collect($data['chart'])->map(fn ($day) => [
                    'date' => $day['date']->toDateString(),
                    'is_today' => $day['is_today'],
                    'label' => $day['label'],
                    'total' => $day['total'],
                    'by_kid' => collect($day['by_kid'])->map(fn ($entry, $kidId) => [
                        'kid_id' => (int) $kidId,
                        'kid_avatar' => $entry['kid']->avatar_emoji,
                        'kid_name' => $entry['kid']->name,
                        'count' => $entry['count'],
                    ])->values(),
                ])->values(),
                'max_chart_value' => $data['max_chart_value'],
                'total_tasks' => $data['total_tasks'],
                'total_points' => $data['total_points'],
                'kid_summaries' => collect($data['kid_summaries'])->map(fn ($summary) => [
                    'kid_id' => $summary['kid']->id,
                    'kid_name' => $summary['kid']->name,
                    'kid_avatar' => $summary['kid']->avatar_emoji,
                    'tasks_completed' => $summary['tasks_completed'],
                    'points_earned' => $summary['points_earned'],
                    'current_streak' => $summary['current_streak'],
                ])->values(),
                'top_tasks' => collect($data['top_tasks'])->map(fn ($item) => [
                    'task_id' => $item['task']->id,
                    'task_name' => $item['task']->name,
                    'task_emoji' => $item['task']->emoji,
                    'count' => $item['count'],
                ])->values(),
                'trend' => $data['trend'],
                'has_data' => $data['has_data'],
            ],
        ]);
    }

    /**
     * Aggregates for the dashboard: today's counts, next reward per kid,
     * setup checklist state, and a time-based greeting.
     */
    public function dashboard(Request $request): JsonResponse
    {
        $household = $this->household($request);
        $kids = $household->activeKids()->get();

        $todayCompletions = Completion::query()
            ->where('household_id', $household->id)
            ->whereNull('reversed_at')
            ->whereDate('completed_at', today())
            ->count();

        $todayPoints = (int) Completion::query()
            ->where('household_id', $household->id)
            ->whereNull('reversed_at')
            ->whereDate('completed_at', today())
            ->sum('points_earned');

        $yesterdayPoints = (int) Completion::query()
            ->where('household_id', $household->id)
            ->whereNull('reversed_at')
            ->whereDate('completed_at', today()->subDay())
            ->sum('points_earned');

        $nextRewards = $kids->map(function (Kid $kid) use ($household) {
            $reward = Reward::where('household_id', $household->id)
                ->whereNull('archived_at')
                ->where('point_cost', '>', $kid->points_balance)
                ->orderBy('point_cost')
                ->first();

            return [
                'kid_id' => $kid->id,
                'kid_name' => $kid->name,
                'kid_avatar' => $kid->avatar_emoji,
                'reward' => $reward ? [
                    'id' => $reward->id,
                    'name' => $reward->name,
                    'emoji' => $reward->emoji,
                    'point_cost' => $reward->point_cost,
                ] : null,
                'progress' => $reward
                    ? min(100, (int) round(($kid->points_balance / $reward->point_cost) * 100))
                    : 100,
            ];
        });

        $setupComplete = $kids->isNotEmpty()
            && $household->activeTasks()->exists()
            && $household->activeRewards()->exists();

        $hour = now()->hour;
        $greeting = match (true) {
            $hour < 12 => 'greeting_morning',
            $hour < 18 => 'greeting_afternoon',
            default => 'greeting_evening',
        };

        return response()->json([
            'dashboard' => [
                'today_completions' => $todayCompletions,
                'today_points' => $todayPoints,
                'yesterday_points' => $yesterdayPoints,
                'next_rewards' => $nextRewards,
                'setup_complete' => $setupComplete,
                'checklist_dismissed' => $request->user()->setup_checklist_dismissed_at !== null,
                'greeting' => $greeting,
                'streak_enabled' => (bool) $household->streak_enabled,
                'bonus_chore_enabled' => (bool) $household->bonus_chore_enabled,
            ],
        ]);
    }
}
