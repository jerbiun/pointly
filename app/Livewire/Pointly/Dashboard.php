<?php

namespace App\Livewire\Pointly;

use App\Models\Completion;
use App\Models\Household;
use App\Models\Kid;
use App\Models\Redemption;
use App\Models\Reward;
use App\Services\InsightsService;
use App\Services\RewardClaimService;
use App\Services\TaskLogService;
use Livewire\Component;

class Dashboard extends Component
{
    public ?int $filterKidId = null;

    public function mount(): void
    {
        $this->household = auth()->user()->household();
    }

    public Household $household;

    public function reverseCompletion(int $id, TaskLogService $taskLogService): void
    {
        $completion = Completion::where('household_id', $this->household->id)->findOrFail($id);
        $taskLogService->reverse($completion);
    }

    public function reverseRedemption(int $id, RewardClaimService $rewardClaimService): void
    {
        $redemption = Redemption::where('household_id', $this->household->id)->findOrFail($id);
        $rewardClaimService->reverse($redemption);
    }

    public function dismissSetupChecklist(): void
    {
        auth()->user()->update(['setup_checklist_dismissed_at' => now()]);
    }

    public function render(InsightsService $insightsService)
    {
        $kids = $this->household->activeKids()->get();

        $todayCompletions = Completion::query()
            ->where('household_id', $this->household->id)
            ->whereNull('reversed_at')
            ->whereDate('completed_at', today())
            ->count();

        $todayPoints = Completion::query()
            ->where('household_id', $this->household->id)
            ->whereNull('reversed_at')
            ->whereDate('completed_at', today())
            ->sum('points_earned');

        $yesterdayPoints = Completion::query()
            ->where('household_id', $this->household->id)
            ->whereNull('reversed_at')
            ->whereDate('completed_at', today()->subDay())
            ->sum('points_earned');

        $activities = collect();

        $completions = Completion::with(['kid', 'task', 'loggedBy'])
            ->where('household_id', $this->household->id)
            ->whereNull('reversed_at')
            ->when($this->filterKidId, fn ($q) => $q->where('kid_id', $this->filterKidId))
            ->latest('completed_at')
            ->limit(15)
            ->get()
            ->map(fn ($c) => ['type' => 'completion', 'item' => $c, 'at' => $c->completed_at]);

        $redemptions = Redemption::with(['kid', 'reward'])
            ->where('household_id', $this->household->id)
            ->whereNull('reversed_at')
            ->when($this->filterKidId, fn ($q) => $q->where('kid_id', $this->filterKidId))
            ->latest('redeemed_at')
            ->limit(15)
            ->get()
            ->map(fn ($r) => ['type' => 'redemption', 'item' => $r, 'at' => $r->redeemed_at]);

        $activities = $completions->concat($redemptions)->sortByDesc('at')->take(20);

        $nextRewards = $kids->map(function (Kid $kid) {
            $reward = Reward::where('household_id', $this->household->id)
                ->whereNull('archived_at')
                ->where('point_cost', '>', $kid->points_balance)
                ->orderBy('point_cost')
                ->first();

            return [
                'kid' => $kid,
                'reward' => $reward,
                'progress' => $reward
                    ? min(100, (int) round(($kid->points_balance / $reward->point_cost) * 100))
                    : 100,
            ];
        });

        $setupComplete = $kids->isNotEmpty()
            && $this->household->activeTasks()->exists()
            && $this->household->activeRewards()->exists();

        $checklistDismissed = auth()->user()->setup_checklist_dismissed_at !== null;
        $insights = $insightsService->forHousehold($this->household);

        $hour = now()->hour;
        $greeting = match (true) {
            $hour < 12 => __('pointly.dashboard.greeting_morning'),
            $hour < 18 => __('pointly.dashboard.greeting_afternoon'),
            default => __('pointly.dashboard.greeting_evening'),
        };

        return view('livewire.pointly.dashboard', [
            'kids' => $kids,
            'todayCompletions' => $todayCompletions,
            'todayPoints' => $todayPoints,
            'yesterdayPoints' => $yesterdayPoints,
            'activities' => $activities,
            'nextRewards' => $nextRewards,
            'setupComplete' => $setupComplete,
            'checklistDismissed' => $checklistDismissed,
            'insights' => $insights,
            'greeting' => $greeting,
        ]);
    }
}
