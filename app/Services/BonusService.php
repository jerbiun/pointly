<?php

namespace App\Services;

use App\Enums\BonusType;
use App\Models\Household;
use App\Models\HouseholdTask;
use App\Models\Kid;
use App\Models\TaskBonus;

class BonusService
{
    public function pinDoublerTask(Household $household, int $taskId): void
    {
        if (! $household->isPro()) {
            return;
        }

        $task = HouseholdTask::where('household_id', $household->id)
            ->whereNull('archived_at')
            ->findOrFail($taskId);

        TaskBonus::where('household_id', $household->id)
            ->where('date', today())
            ->where('pinned', true)
            ->delete();

        TaskBonus::create([
            'household_id' => $household->id,
            'household_task_id' => $task->id,
            'bonus_type' => BonusType::PinnedDoubler,
            'date' => today(),
            'pinned' => true,
        ]);
    }

    public function todaysPinnedTask(Household $household): ?HouseholdTask
    {
        $bonus = TaskBonus::where('household_id', $household->id)
            ->where('date', today())
            ->where('pinned', true)
            ->first();

        return $bonus?->task;
    }

    public function todaysDoublerForKid(Kid $kid): ?TaskBonus
    {
        return TaskBonus::where('household_id', $kid->household_id)
            ->where('kid_id', $kid->id)
            ->where('date', today())
            ->whereNull('claimed_completion_id')
            ->first();
    }

    public function streakMilestone(int $streak): ?int
    {
        $milestones = config('pointly.streak_milestones', [3, 7, 14, 30]);

        return in_array($streak, $milestones, true) ? $streak : null;
    }

    public function weekStreakDays(Kid $kid): array
    {
        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = today()->subDays($i);
            $hasCompletion = $kid->completions()
                ->whereNull('reversed_at')
                ->whereDate('completed_at', $date)
                ->exists();
            $days[] = ['date' => $date, 'completed' => $hasCompletion];
        }

        return $days;
    }
}
