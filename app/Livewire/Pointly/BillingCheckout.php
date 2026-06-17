<?php

namespace App\Livewire\Pointly;

use Livewire\Component;
use Stripe\StripeClient;
use Wave\Plan;

class BillingCheckout extends Component
{
    public string $billingInterval = 'monthly';

    public function mount(): void
    {
        $interval = request()->query('interval', 'monthly');
        $this->billingInterval = in_array($interval, ['monthly', 'yearly'], true) ? $interval : 'monthly';
    }

    public function subscribe()
    {
        $household = auth()->user()->household();

        if (! $household || ! $household->isOwner(auth()->user())) {
            return;
        }

        $plan = Plan::getByName(config('pointly.reward_cards.pro_plan_name', 'Pro'))
            ?? Plan::getActivePlans()->first();

        if (! $plan) {
            $this->addError('billing', __('pointly.payments.no_pro_plan'));

            return;
        }

        if (config('wave.billing_provider') === 'stripe' && config('wave.stripe.secret_key')) {
            return $this->redirectToStripe($plan);
        }

        return $this->redirect(route('settings.subscription', ['interval' => $this->billingInterval]));
    }

    private function redirectToStripe(Plan $plan)
    {
        $cycle = $this->billingInterval === 'yearly' ? 'year' : 'month';
        $priceId = $cycle === 'month' ? $plan->monthly_price_id : $plan->yearly_price_id;

        if (empty($priceId)) {
            return $this->redirect(route('settings.subscription', ['interval' => $this->billingInterval]));
        }

        $stripe = new StripeClient(config('wave.stripe.secret_key'));

        $checkoutSession = $stripe->checkout->sessions->create([
            'line_items' => [[
                'price' => $priceId,
                'quantity' => 1,
            ]],
            'metadata' => [
                'billable_type' => 'user',
                'billable_id' => auth()->user()->id,
                'plan_id' => $plan->id,
                'billing_cycle' => $cycle,
            ],
            'mode' => 'subscription',
            'success_url' => url('subscription/welcome'),
            'cancel_url' => url('settings/family?tab=billing'),
        ]);

        return redirect()->to($checkoutSession->url);
    }

    public function render()
    {
        $plan = Plan::getByName(config('pointly.reward_cards.pro_plan_name', 'Pro'))
            ?? Plan::getActivePlans()->first();

        return view('livewire.pointly.billing-checkout', [
            'plan' => $plan,
            'tunisiaEnabled' => config('pointly.payments.tunisia_enabled'),
            'billingProvider' => config('wave.billing_provider'),
            'isOwner' => auth()->user()->household()?->isOwner(auth()->user()) ?? false,
        ]);
    }
}
