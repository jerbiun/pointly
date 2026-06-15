<?php

namespace App\Services;

use App\Models\Completion;
use App\Models\Household;
use App\Models\HouseholdTask;
use App\Models\Kid;
use Carbon\Carbon;

class InsightsService
{
    public function forHousehold(Household $household): array
    {
        $weekStart = today()->startOfWeek(Carbon::MONDAY);
        $weekEnd = today()->endOfDay();
        $prevWeekStart = $weekStart->copy()->subWeek();
        $prevWeekEnd = $weekStart->copy()->subSecond();

        $kids = $household->activeKids()->get();

        $days = collect();
        for ($i = 0; $i < 7; $i++) {
            $days->push($weekStart->copy()->addDays($i));
        }

        $chartData = $days->map(function (Carbon $day) use ($household, $kids) {
            $byKid = $kids->mapWithKeys(function (Kid $kid) use ($household, $day) {
                $count = Completion::where('household_id', $household->id)
                    ->where('kid_id', $kid->id)
                    ->whereNull('reversed_at')
                    ->whereDate('completed_at', $day)
                    ->count();

                return [$kid->id => ['kid' => $kid, 'count' => $count]];
            });

            return [
                'date' => $day,
                'is_today' => $day->isToday(),
                'label' => $day->translatedFormat('D'),
                'by_kid' => $byKid,
                'total' => $byKid->sum('count'),
            ];
        });

        $weekCompletions = Completion::where('household_id', $household->id)
            ->whereNull('reversed_at')
            ->whereBetween('completed_at', [$weekStart, $weekEnd])
            ->get();

        $prevWeekCompletions = Completion::where('household_id', $household->id)
            ->whereNull('reversed_at')
            ->whereBetween('completed_at', [$prevWeekStart, $prevWeekEnd])
            ->count();

        $kidSummaries = $kids->map(function (Kid $kid) use ($household, $weekStart, $weekEnd) {
            $completions = Completion::where('household_id', $household->id)
                ->where('kid_id', $kid->id)
                ->whereNull('reversed_at')
                ->whereBetween('completed_at', [$weekStart, $weekEnd]);

            return [
                'kid' => $kid,
                'tasks_completed' => (clone $completions)->count(),
                'points_earned' => (clone $completions)->sum('points_earned'),
                'current_streak' => $kid->current_streak,
            ];
        });

        $topTasks = Completion::query()
            ->where('household_id', $household->id)
            ->whereNull('reversed_at')
            ->whereBetween('completed_at', [$weekStart, $weekEnd])
            ->selectRaw('household_task_id, count(*) as total')
            ->groupBy('household_task_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get()
            ->map(function ($row) {
                $task = HouseholdTask::find($row->household_task_id);

                return [
                    'task' => $task,
                    'count' => $row->total,
                ];
            })
            ->filter(fn ($item) => $item['task'] !== null);

        $totalTasks = $weekCompletions->count();
        $totalPoints = $weekCompletions->sum('points_earned');

        $fourWeekAvg = $this->averageWeeklyCompletions($household, 4);

        return [
            'chart' => $chartData,
            'max_chart_value' => max(1, $chartData->max('total')),
            'total_tasks' => $totalTasks,
            'total_points' => $totalPoints,
            'kid_summaries' => $kidSummaries,
            'top_tasks' => $topTasks,
            'trend' => $this->resolveTrend($totalTasks, $prevWeekCompletions, $fourWeekAvg),
            'has_data' => $totalTasks > 0,
        ];
    }

    private function averageWeeklyCompletions(Household $household, int $weeks): float
    {
        $counts = [];
        for ($w = 1; $w <= $weeks; $w++) {
            $start = today()->startOfWeek(Carbon::MONDAY)->subWeeks($w);
            $end = $start->copy()->endOfWeek(Carbon::SUNDAY);
            $counts[] = Completion::where('household_id', $household->id)
                ->whereNull('reversed_at')
                ->whereBetween('completed_at', [$start, $end])
                ->count();
        }

        return count($counts) ? array_sum($counts) / count($counts) : 0;
    }

    private function resolveTrend(int $thisWeek, int $lastWeek, float $fourWeekAvg): string
    {
        if ($thisWeek === 0) {
            return 'quiet';
        }

        if ($fourWeekAvg > 0 && $thisWeek >= $fourWeekAvg * 1.5) {
            return 'busiest';
        }

        if ($lastWeek > 0 && $thisWeek > $lastWeek * 1.2) {
            return 'busier';
        }

        if ($fourWeekAvg > 0 && $thisWeek < $fourWeekAvg * 0.8) {
            return 'slower';
        }

        return 'normal';
    }
}
