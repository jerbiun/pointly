<?php

namespace App\Livewire\Pointly;

use App\Enums\LocalPaymentMethod;
use App\Enums\LocalPaymentOrderStatus;
use App\Models\Household;
use App\Models\LocalPaymentOrder;
use App\Services\LocalPaymentService;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithFileUploads;
use Wave\Plan;

class TunisiaSubscription extends Component
{
    use WithFileUploads;

    public Household $household;

    public ?int $selectedPlanId = null;

    public string $billingCycle = 'month';

    public string $paymentMethod = '';

    public string $paymentReference = '';

    public $proof;

    public string $userNotes = '';

    public function mount(): void
    {
        $this->household = auth()->user()->household();

        $defaultPlan = Plan::where('active', true)->orderBy('sort_order')->first();
        $this->selectedPlanId = $defaultPlan?->id;
    }

    public function selectPlan(int $planId): void
    {
        $this->selectedPlanId = $planId;
    }

    public function selectMethod(string $method): void
    {
        $this->paymentMethod = $method;
    }

    public function submitPayment(LocalPaymentService $paymentService): void
    {
        if (! $this->household->isOwner(auth()->user())) {
            return;
        }

        $this->validate([
            'selectedPlanId' => 'required|integer|exists:plans,id',
            'billingCycle' => 'required|in:month,year',
            'paymentMethod' => 'required|in:d17,bank_transfer,postal_transfer',
            'paymentReference' => 'required|string|max:100',
            'proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'userNotes' => 'nullable|string|max:500',
        ]);

        try {
            $plan = Plan::findOrFail($this->selectedPlanId);

            $paymentService->submit(
                auth()->user(),
                $this->household,
                $plan,
                $this->billingCycle,
                LocalPaymentMethod::from($this->paymentMethod),
                $this->paymentReference,
                $this->proof,
                $this->userNotes ?: null,
            );
        } catch (ValidationException $e) {
            throw $e;
        }

        $this->reset(['paymentReference', 'proof', 'userNotes', 'paymentMethod']);
        session()->flash('payment_submitted', true);
    }

    public function render()
    {
        $paymentService = app(LocalPaymentService::class);
        $methods = $paymentService->enabledMethods();
        $plans = Plan::where('active', true)->orderBy('sort_order')->get();

        $selectedPlan = $this->selectedPlanId ? Plan::find($this->selectedPlanId) : null;
        $amount = ($selectedPlan && $this->billingCycle)
            ? $paymentService->amountForPlan($selectedPlan, $this->billingCycle)
            : 0;

        $pendingOrder = LocalPaymentOrder::query()
            ->where('household_id', $this->household->id)
            ->whereIn('status', [LocalPaymentOrderStatus::Pending, LocalPaymentOrderStatus::UnderReview])
            ->latest()
            ->first();

        $selectedMethodConfig = $this->paymentMethod
            ? $methods->firstWhere('slug', LocalPaymentMethod::from($this->paymentMethod))
            : null;

        return view('livewire.pointly.tunisia-subscription', [
            'plans' => $plans,
            'methods' => $methods,
            'selectedPlan' => $selectedPlan,
            'amount' => $amount,
            'pendingOrder' => $pendingOrder,
            'selectedMethodConfig' => $selectedMethodConfig,
            'isOwner' => $this->household->isOwner(auth()->user()),
            'tunisiaEnabled' => config('pointly.payments.tunisia_enabled', true) && $methods->isNotEmpty(),
        ]);
    }
}
