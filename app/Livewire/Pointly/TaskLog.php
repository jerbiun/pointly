<?php

namespace App\Livewire\Pointly;

use App\Models\Completion;
use App\Models\Household;
use App\Models\HouseholdTask;
use App\Models\Kid;
use App\Services\BonusService;
use App\Services\TaskLogService;
use Livewire\Component;

class TaskLog extends Component
{
    public ?int $selectedKidId = null;

    public ?int $selectedTaskId = null;

    public bool $showSuccess = false;

    public ?array $successData = null;

    public ?int $lastCompletionId = null;

    public Household $household;

    public function mount(): void
    {
        $this->household = auth()->user()->household();
    }

    public function selectKid(int $kidId): void
    {
        $this->selectedKidId = $kidId;
        $this->selectedTaskId = null;
        $this->showSuccess = false;
    }

    public function selectTask(int $taskId): void
    {
        $this->selectedTaskId = $taskId;
    }

    public function logTask(TaskLogService $taskLogService): void
    {
        $this->validate([
            'selectedKidId' => 'required|integer',
            'selectedTaskId' => 'required|integer',
        ]);

        $kid = Kid::where('household_id', $this->household->id)->findOrFail($this->selectedKidId);
        $task = HouseholdTask::where('household_id', $this->household->id)->findOrFail($this->selectedTaskId);

        $completion = $taskLogService->log($this->household, $kid, $task, auth()->user());
        $this->lastCompletionId = $completion->id;
        $kid = $kid->fresh();
        $milestone = app(BonusService::class)->streakMilestone($kid->current_streak);

        $this->successData = [
            'kid' => $kid->name,
            'points' => $completion->points_earned,
            'balance' => $kid->points_balance,
            'bonus' => $completion->bonus_type->value !== 'none',
            'streak' => $kid->current_streak,
            'milestone' => $milestone,
        ];

        $this->showSuccess = true;
        $this->selectedTaskId = null;
    }

    public function logAnother(): void
    {
        $this->showSuccess = false;
        $this->successData = null;
        $this->selectedTaskId = null;
        $this->lastCompletionId = null;
    }

    public function changeKid(): void
    {
        $this->selectedKidId = null;
        $this->selectedTaskId = null;
        $this->showSuccess = false;
        $this->successData = null;
        $this->lastCompletionId = null;
    }

    public function undoLast(TaskLogService $taskLogService): void
    {
        if (! $this->lastCompletionId) {
            return;
        }

        $completion = Completion::where('household_id', $this->household->id)
            ->find($this->lastCompletionId);

        if ($completion && ! $completion->reversed_at) {
            $taskLogService->reverse($completion);
        }

        $this->changeKid();
    }

    public function render(BonusService $bonusService)
    {
        $kids = $this->household->activeKids()->get();

        $selectedKid = $this->selectedKidId
            ? $kids->firstWhere('id', $this->selectedKidId)
            : null;

        $tasks = $selectedKid ? $selectedKid->assignedTasks() : collect();
        $completedToday = $selectedKid ? $selectedKid->completedTodayTaskIds() : [];
        $doublerTaskId = $selectedKid?->id ? $bonusService->todaysDoublerForKid($selectedKid)?->household_task_id : null;

        return view('livewire.pointly.task-log', [
            'kids' => $kids,
            'selectedKid' => $selectedKid,
            'tasks' => $tasks,
            'completedToday' => $completedToday,
            'doublerTaskId' => $doublerTaskId,
        ]);
    }
}
