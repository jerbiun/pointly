<?php

namespace App\Livewire\Pointly;

use App\Services\OnboardingService;
use Livewire\Component;

class Onboarding extends Component
{
    public int $step = 1;

    public string $householdName = '';

    public array $kids = [
        ['name' => '', 'avatar_emoji' => '🧒', 'age_group' => '5-8'],
    ];

    public array $selectedTasks = [0, 1, 4, 6, 8];

    public function addKid(): void
    {
        $limit = config('pointly.free_limits.kids', 2);

        if (! auth()->user()->subscriber() && ! auth()->user()->onTrial() && count($this->kids) >= $limit) {
            return;
        }

        $this->kids[] = ['name' => '', 'avatar_emoji' => '🧒', 'age_group' => '5-8'];
    }

    public function removeKid(int $index): void
    {
        if (count($this->kids) > 1) {
            unset($this->kids[$index]);
            $this->kids = array_values($this->kids);
        }
    }

    public function nextStep(): void
    {
        if ($this->step === 1) {
            $this->validate(['householdName' => 'required|string|max:100']);
        }

        if ($this->step === 2) {
            $this->validate([
                'kids' => 'required|array|min:1',
                'kids.*.name' => 'required|string|max:50',
            ]);
        }

        $this->step = min(3, $this->step + 1);
    }

    public function previousStep(): void
    {
        $this->step = max(1, $this->step - 1);
    }

    public function complete(OnboardingService $onboardingService): void
    {
        $isPro = auth()->user()->subscriber() || auth()->user()->onTrial();
        $kidLimit = $isPro ? null : config('pointly.free_limits.kids', 2);
        $taskLimit = $isPro ? null : config('pointly.free_limits.tasks', 5);

        $this->validate([
            'householdName' => 'required|string|max:100',
            'kids' => ['required', 'array', 'min:1', $kidLimit ? 'max:'.$kidLimit : 'nullable'],
            'kids.*.name' => 'required|string|max:50',
            'selectedTasks' => ['required', 'array', 'min:1', $taskLimit ? 'max:'.$taskLimit : 'nullable'],
        ]);

        $referralCode = session('referral_code');

        $onboardingService->complete(
            auth()->user(),
            $this->householdName,
            $this->kids,
            $this->selectedTasks,
            $referralCode,
        );

        $this->redirect(route('dashboard'), navigate: true);
    }

    public function render()
    {
        return view('livewire.pointly.onboarding', [
            'starterTasks' => config('pointly.starter_tasks'),
        ]);
    }
}
