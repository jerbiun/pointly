<div>
    @if(!$isOwner)
        <p class="rounded-xl bg-amber-50 p-4 text-sm text-amber-800">{{ __('pointly.payments.owner_only') }}</p>
    @elseif(!$tunisiaEnabled)
        <p class="rounded-xl bg-slate-100 p-4 text-sm text-slate-600">{{ __('pointly.payments.not_configured') }}</p>
    @elseif($pendingOrder)
        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-6">
            <h2 class="text-lg font-black text-amber-900">{{ __('pointly.payments.pending_title') }}</h2>
            <p class="mt-2 text-sm text-amber-800">{{ __('pointly.payments.pending_body', ['id' => $pendingOrder->id]) }}</p>
            <p class="mt-2 text-sm text-amber-700">{{ number_format($pendingOrder->amount_tnd, 3) }} TND — {{ __('pointly.payments.status.'.$pendingOrder->status->value) }}</p>
        </div>
    @else
        @if(session('payment_submitted'))
            <div class="mb-6 rounded-2xl border border-teal-200 bg-teal-50 p-6">
                <h2 class="text-lg font-black text-teal-900">{{ __('pointly.payments.submitted_title') }}</h2>
                <p class="mt-2 text-sm text-teal-800">{{ __('pointly.payments.submitted_body') }}</p>
            </div>
        @endif

        <div class="space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="text-sm font-black uppercase tracking-wider text-slate-400">{{ __('pointly.payments.choose_plan') }}</h2>

                <div class="mt-4 flex gap-2">
                    <button wire:click="$set('billingCycle', 'month')" @class([
                        'rounded-full px-4 py-2 text-sm font-bold',
                        $billingCycle === 'month' ? 'bg-slate-950 text-white' : 'bg-slate-100 text-slate-600',
                    ])>{{ __('pointly.payments.monthly') }}</button>
                    <button wire:click="$set('billingCycle', 'year')" @class([
                        'rounded-full px-4 py-2 text-sm font-bold',
                        $billingCycle === 'year' ? 'bg-slate-950 text-white' : 'bg-slate-100 text-slate-600',
                    ])>{{ __('pointly.payments.yearly') }}</button>
                </div>

                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    @foreach($plans as $plan)
                        <button wire:click="selectPlan({{ $plan->id }})" @class([
                            'rounded-xl border p-4 text-left transition',
                            $selectedPlanId === $plan->id ? 'border-teal-500 bg-teal-50' : 'border-slate-200 hover:border-slate-300',
                        ])>
                            <p class="font-black text-slate-900">{{ $plan->name }}</p>
                            <p class="mt-1 text-sm text-slate-600">{{ $plan->description }}</p>
                            <p class="mt-2 text-xl font-black text-teal-700">
                                {{ $billingCycle === 'year' ? $plan->yearly_price : $plan->monthly_price }} TND
                            </p>
                        </button>
                    @endforeach
                </div>
            </div>

            @if($selectedPlan)
                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-sm font-black uppercase tracking-wider text-slate-400">{{ __('pointly.payments.choose_method') }}</h2>
                    <div class="mt-4 grid gap-3 sm:grid-cols-3">
                        @foreach($methods as $method)
                            <button wire:click="selectMethod('{{ $method->slug->value }}')" @class([
                                'rounded-xl border p-4 text-left text-sm font-bold',
                                $paymentMethod === $method->slug->value ? 'border-teal-500 bg-teal-50' : 'border-slate-200',
                            ])>{{ $method->name }}</button>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($selectedMethodConfig && $amount > 0)
                <div class="rounded-2xl border border-teal-200 bg-teal-50 p-6">
                    <h2 class="text-sm font-black uppercase tracking-wider text-teal-800">{{ __('pointly.payments.instructions_title') }}</h2>
                    <p class="mt-2 text-2xl font-black text-teal-900">{{ number_format($amount, 3) }} TND</p>

                    <dl class="mt-4 space-y-2 text-sm text-teal-900">
                        @if($selectedMethodConfig->slug === \App\Enums\LocalPaymentMethod::D17)
                            @if($selectedMethodConfig->setting('d17_number'))
                                <div><dt class="font-bold">{{ __('pointly.payments.d17_number') }}</dt><dd class="font-mono">{{ $selectedMethodConfig->setting('d17_number') }}</dd></div>
                            @endif
                            @if($selectedMethodConfig->setting('account_name'))
                                <div><dt class="font-bold">{{ __('pointly.payments.account_name') }}</dt><dd>{{ $selectedMethodConfig->setting('account_name') }}</dd></div>
                            @endif
                        @endif
                        @if($selectedMethodConfig->slug === \App\Enums\LocalPaymentMethod::BankTransfer)
                            @if($selectedMethodConfig->setting('bank_name'))
                                <div><dt class="font-bold">{{ __('pointly.payments.bank_name') }}</dt><dd>{{ $selectedMethodConfig->setting('bank_name') }}</dd></div>
                            @endif
                            @if($selectedMethodConfig->setting('rib'))
                                <div><dt class="font-bold">RIB</dt><dd class="font-mono">{{ $selectedMethodConfig->setting('rib') }}</dd></div>
                            @endif
                            @if($selectedMethodConfig->setting('account_holder'))
                                <div><dt class="font-bold">{{ __('pointly.payments.account_holder') }}</dt><dd>{{ $selectedMethodConfig->setting('account_holder') }}</dd></div>
                            @endif
                        @endif
                        @if($selectedMethodConfig->slug === \App\Enums\LocalPaymentMethod::PostalTransfer)
                            @if($selectedMethodConfig->setting('ccp'))
                                <div><dt class="font-bold">CCP</dt><dd class="font-mono">{{ $selectedMethodConfig->setting('ccp') }}</dd></div>
                            @endif
                            @if($selectedMethodConfig->setting('rib'))
                                <div><dt class="font-bold">RIB</dt><dd class="font-mono">{{ $selectedMethodConfig->setting('rib') }}</dd></div>
                            @endif
                            @if($selectedMethodConfig->setting('account_holder'))
                                <div><dt class="font-bold">{{ __('pointly.payments.account_holder') }}</dt><dd>{{ $selectedMethodConfig->setting('account_holder') }}</dd></div>
                            @endif
                        @endif
                    </dl>

                    @if($selectedMethodConfig->instructions())
                        <p class="mt-4 text-sm text-teal-800">{{ $selectedMethodConfig->instructions() }}</p>
                    @endif
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h2 class="text-sm font-black uppercase tracking-wider text-slate-400">{{ __('pointly.payments.confirm_payment') }}</h2>

                    <div class="mt-4 space-y-4">
                        <div>
                            <label class="text-xs font-bold text-slate-500">{{ __('pointly.payments.reference_label') }}</label>
                            <input wire:model="paymentReference" type="text" class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3" placeholder="{{ __('pointly.payments.reference_placeholder') }}">
                            @error('paymentReference') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-500">{{ __('pointly.payments.proof_label') }}</label>
                            <input wire:model="proof" type="file" accept="image/*,.pdf" class="mt-1 w-full text-sm">
                            @error('proof') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-500">{{ __('pointly.payments.notes') }}</label>
                            <textarea wire:model="userNotes" rows="2" class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3"></textarea>
                        </div>
                        @error('payment') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                        @error('payment_method') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <button wire:click="submitPayment" class="mt-6 rounded-full bg-teal-600 px-8 py-3 text-sm font-black text-white">
                        {{ __('pointly.payments.submit') }}
                    </button>
                </div>
            @endif
        </div>
    @endif
</div>
