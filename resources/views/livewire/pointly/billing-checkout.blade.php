<div>
    @if($plan)
        <div class="mt-4 space-y-2">
            <label class="flex cursor-pointer items-center justify-between rounded-xl border p-4 {{ $billingInterval === 'monthly' ? 'border-teal-500 bg-teal-50' : 'border-slate-200 bg-white' }}">
                <span class="flex items-center gap-2">
                    <input type="radio" wire:model.live="billingInterval" value="monthly">
                    <span class="font-bold">{{ __('pointly.payments.monthly') }}</span>
                </span>
                <span class="font-black">
                    {{ $plan->currency }}{{ $plan->monthly_price }}
                    <span class="text-sm font-semibold text-slate-500">/ {{ __('pointly.billing.per_month') }}</span>
                </span>
            </label>
            @if($plan->yearly_price_id || $plan->yearly_price)
                <label class="flex cursor-pointer items-center justify-between rounded-xl border p-4 {{ $billingInterval === 'yearly' ? 'border-teal-500 bg-teal-50' : 'border-slate-200 bg-white' }}">
                    <span class="flex items-center gap-2">
                        <input type="radio" wire:model.live="billingInterval" value="yearly">
                        <span class="font-bold">{{ __('pointly.payments.yearly') }}</span>
                        <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-bold text-amber-800">{{ config('pointly.billing.annual_savings') }}</span>
                    </span>
                    <span class="font-black">
                        {{ $plan->currency }}{{ $plan->yearly_price }}
                        <span class="text-sm font-semibold text-slate-500">/ {{ __('pointly.billing.per_year') }}</span>
                    </span>
                </label>
            @endif
        </div>

        @error('billing')
            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
        @enderror

        @if($isOwner)
            <button wire:click="subscribe" class="mt-4 inline-flex rounded-full bg-slate-950 px-6 py-3 text-sm font-black text-white">
                {{ __('pointly.billing.subscribe') }}
            </button>
        @endif

        <p class="mt-4 text-xs text-slate-500">
            <a href="{{ route('terms') }}" wire:navigate class="underline">{{ __('pointly.billing.terms') }}</a>.
            {{ __('pointly.billing.renewal_notice') }}
        </p>

        @if($tunisiaEnabled && $billingProvider === 'stripe')
            <div class="mt-6 border-t border-slate-200 pt-6">
                <p class="mb-3 text-sm font-bold text-slate-600">{{ __('pointly.payments.or_local') }}</p>
                <livewire:pointly.tunisia-subscription />
            </div>
        @endif
    @else
        <p class="text-sm text-amber-800">{{ __('pointly.payments.no_pro_plan') }}</p>
        <a href="{{ route('settings.subscription') }}" wire:navigate class="mt-3 inline-flex text-sm font-bold text-teal-700">{{ __('pointly.nav.billing') }} →</a>
    @endif
</div>
