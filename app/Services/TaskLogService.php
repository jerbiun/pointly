<?php

namespace App\Services;

use App\Enums\BonusType;
use App\Models\Completion;
use App\Models\Household;
use App\Models\HouseholdTask;
use App\Models\Kid;
use App\Models\TaskBonus;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TaskLogService
{
    public function log(Household $household, Kid $kid, HouseholdTask $task, ?User $loggedBy = null): Completion
    {
        if ($kid->household_id !== $household->id || $task->household_id !== $household->id) {
            throw ValidationException::withMessages([
                'task' => [__('pointly.errors.invalid_task')],
            ]);
        }

        if (in_array($task->id, $kid->completedTodayTaskIds(), true)) {
            throw ValidationException::withMessages([
                'task' => [__('pointly.errors.already_completed_today')],
            ]);
        }

        return DB::transaction(function () use ($household, $kid, $task, $loggedBy) {
            $bonusType = BonusType::None;
            $points = $task->points;

            if ($household->bonus_chore_enabled) {
                $dailyBonus = $this->resolveDailyBonus($household, $kid, $task);

                if ($dailyBonus) {
                    $bonusType = $dailyBonus;
                    $points *= 2;
                }
            }

            $completion = Completion::create([
                'household_id' => $household->id,
                'kid_id' => $kid->id,
                'household_task_id' => $task->id,
                'points_earned' => $points,
                'logged_by_user_id' => $loggedBy?->id,
                'bonus_type' => $bonusType,
                'completed_at' => now(),
            ]);

            if ($bonusType !== BonusType::None) {
                TaskBonus::where('household_id', $household->id)
                    ->where('kid_id', $kid->id)
                    ->where('date', today())
                    ->where('bonus_type', $bonusType)
                    ->update(['claimed_completion_id' => $completion->id]);
            }

            $kid->increment('points_balance', $points);

            if ($household->streak_enabled) {
                $this->updateStreak($kid);
            }

            app(AnalyticsService::class)->track('task_completed', $household, $loggedBy, $kid, [
                'task_id' => $task->id,
                'points' => $points,
                'bonus_type' => $bonusType->value,
            ]);

            app(WhatsAppService::class)->notifyTaskCompleted($household, $kid->name, $task->name, $points);

            return $completion->load(['task', 'kid']);
        });
    }

    public function reverse(Completion $completion): void
    {
        if ($completion->isReversed()) {
            return;
        }

        DB::transaction(function () use ($completion) {
            $completion->update(['reversed_at' => now()]);
            $completion->kid->decrement('points_balance', $completion->points_earned);
        });
    }

    private function resolveDailyBonus(Household $household, Kid $kid, HouseholdTask $task): ?BonusType
    {
        $existing = TaskBonus::where('household_id', $household->id)
            ->where('kid_id', $kid->id)
            ->where('date', today())
            ->whereNull('claimed_completion_id')
            ->first();

        if ($existing) {
            return $existing->household_task_id === $task->id ? $existing->bonus_type : null;
        }

        if ($household->isPro()) {
            $pinned = TaskBonus::where('household_id', $household->id)
                ->where('date', today())
                ->where('pinned', true)
                ->whereNull('claimed_completion_id')
                ->first();

            if ($pinned) {
                TaskBonus::create([
                    'household_id' => $household->id,
                    'kid_id' => $kid->id,
                    'household_task_id' => $pinned->household_task_id,
                    'bonus_type' => BonusType::PinnedDoubler,
                    'date' => today(),
                ]);

                return $pinned->household_task_id === $task->id ? BonusType::PinnedDoubler : null;
            }
        }

        $tasks = $household->activeTasks()->get();

        if ($tasks->isEmpty()) {
            return null;
        }

        $chosen = $tasks->random();

        TaskBonus::create([
            'household_id' => $household->id,
            'kid_id' => $kid->id,
            'household_task_id' => $chosen->id,
            'bonus_type' => BonusType::DailyDoubler,
            'date' => today(),
        ]);

        return $chosen->id === $task->id ? BonusType::DailyDoubler : null;
    }

    private function updateStreak(Kid $kid): void
    {
        $today = today();
        $lastDate = $kid->last_completion_date;

        if ($lastDate && $lastDate->isSameDay($today)) {
            return;
        }

        if ($lastDate && $lastDate->isSameDay($today->copy()->subDay())) {
            $kid->increment('current_streak');
        } else {
            $kid->update(['current_streak' => 1]);
        }

        $kid->update(['last_completion_date' => $today]);
    }
}
