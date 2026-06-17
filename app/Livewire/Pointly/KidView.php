<?php

namespace App\Livewire\Pointly;

use App\Models\Completion;
use App\Models\Kid;
use App\Models\Redemption;
use App\Models\Reward;
use App\Services\BonusService;
use App\Services\RewardClaimService;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class KidView extends Component
{
    public ?Kid $kid = null;

    public string $tab = 'rewards';

    public bool $showClaimSuccess = false;

    public ?string $claimError = null;

    public function mount(?string $token = null): void
    {
        if ($token) {
            $this->kid = Kid::where('public_token', $token)
                ->whereNull('archived_at')
                ->first();
        }
    }

    public function setTab(string $tab): void
    {
        $this->tab = $tab;
    }

    public function claimReward(int $rewardId, RewardClaimService $rewardClaimService): void
    {
        if (! $this->kid) {
            return;
        }

        $this->claimError = null;
        $this->showClaimSuccess = false;

        try {
            $reward = Reward::where('household_id', $this->kid->household_id)
                ->whereNull('archived_at')
                ->findOrFail($rewardId);

            $rewardClaimService->claim($this->kid, $reward);
            $this->kid->refresh();
            $this->showClaimSuccess = true;
        } catch (ValidationException $e) {
            $this->claimError = collect($e->errors())->flatten()->first();
        }
    }

    public function render(BonusService $bonusService)
    {
        if (! $this->kid) {
            return view('livewire.pointly.kid-invalid');
        }

        $rewards = Reward::where('household_id', $this->kid->household_id)
            ->whereNull('archived_at')
            ->orderBy('point_cost')
            ->get();

        $history = collect();

        $completions = Completion::with('task')
            ->where('kid_id', $this->kid->id)
            ->whereNull('reversed_at')
            ->latest('completed_at')
            ->limit(30)
            ->get()
            ->map(fn ($c) => ['type' => 'completion', 'item' => $c, 'at' => $c->completed_at]);

        $redemptions = Redemption::with('reward')
            ->where('kid_id', $this->kid->id)
            ->whereNull('reversed_at')
            ->latest('redeemed_at')
            ->limit(30)
            ->get()
            ->map(fn ($r) => ['type' => 'redemption', 'item' => $r, 'at' => $r->redeemed_at]);

        $history = $completions->concat($redemptions)->sortByDesc('at')->take(30);

        return view('livewire.pointly.kid-view', [
            'rewards' => $rewards,
            'history' => $history,
            'weekStreak' => $bonusService->weekStreakDays($this->kid),
            'doubler' => $bonusService->todaysDoublerForKid($this->kid),
            'daysUntilDoubler' => $bonusService->daysUntilDoubler($this->kid),
        ]);
    }
}
