<?php

namespace App\Livewire\Pointly;

use App\Models\Household;
use App\Services\AnalyticsService;
use App\Services\InsightsService;
use Livewire\Component;

class Insights extends Component
{
    public Household $household;

    public function mount(): void
    {
        $this->household = auth()->user()->household();
    }

    public function render(InsightsService $insightsService, AnalyticsService $analyticsService)
    {
        return view('livewire.pointly.insights', [
            'data' => $insightsService->forHousehold($this->household),
            'advanced' => $analyticsService->advancedForHousehold($this->household),
        ]);
    }
}
