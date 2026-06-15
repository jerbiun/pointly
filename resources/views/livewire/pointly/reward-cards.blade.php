<div>
    <x-app.heading :title="__('pointly.reward_cards.title')" :description="__('pointly.reward_cards.description')" :border="false" />

    <div class="mb-6 flex flex-wrap gap-2">
        @foreach(['shop' => __('pointly.reward_cards.tab_shop'), 'orders' => __('pointly.reward_cards.tab_orders'), 'activate' => __('pointly.reward_cards.tab_activate')] as $key => $label)
            <button wire:click="setView('{{ $key }}')" @class([
                'rounded-full px-4 py-2 text-sm font-bold',
                $view === $key ? 'bg-slate-950 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200',
            ])>{{ $label }}</button>
        @endforeach
    </div>

    @if(!$isOwner)
        <p class="rounded-xl bg-amber-50 p-4 text-sm text-amber-800">{{ __('pointly.reward_cards.owner_only') }}</p>
    @else
        @if($view === 'shop')
            <div class="grid gap-4 lg:grid-cols-2">
                @forelse($products as $product)
                    <div class="rounded-2xl border border-slate-200 bg-white p-6">
                        <h3 class="text-lg font-black text-slate-900">{{ $product->title }}</h3>
                        @if($product->description)
                            <p class="mt-2 text-sm text-slate-600">{{ $product->description }}</p>
                        @endif
                        <p class="mt-3 text-2xl font-black text-teal-700">{{ number_format($product->price_tnd, 3) }} TND</p>
                        <p class="text-xs text-slate-500">{{ __('pointly.reward_cards.pro_months', ['months' => $product->pro_duration_months]) }}</p>
                        <p class="mt-1 text-xs text-slate-400">{{ __('pointly.reward_cards.delivery_included') }}</p>

                        <div class="mt-4 flex items-center gap-3">
                            <button wire:click="decrement({{ $product->id }})" class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-lg font-bold">−</button>
                            <span class="min-w-[2rem] text-center text-lg font-black">{{ $cart[$product->id] ?? 0 }}</span>
                            <button wire:click="increment({{ $product->id }})" class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-950 text-lg font-bold text-white">+</button>
                        </div>
                    </div>
                @empty
                    <p class="col-span-full text-sm text-slate-500">{{ __('pointly.reward_cards.no_products') }}</p>
                @endforelse
            </div>

            @if($cartCount > 0)
                <div class="mt-8 rounded-2xl border border-teal-200 bg-teal-50 p-6">
                    <h2 class="text-sm font-black uppercase tracking-wider text-teal-800">{{ __('pointly.reward_cards.checkout_title') }}</h2>
                    <p class="mt-2 text-sm text-teal-900">{{ __('pointly.reward_cards.cod_notice', ['total' => number_format($cartTotal, 3)]) }}</p>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="text-xs font-bold text-slate-500">{{ __('pointly.reward_cards.recipient_name') }}</label>
                            <input wire:model="recipientName" type="text" class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3">
                            @error('recipientName') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-500">{{ __('pointly.reward_cards.phone') }}</label>
                            <input wire:model="phone" type="text" placeholder="+216..." class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3">
                            @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-500">{{ __('pointly.reward_cards.governorate') }}</label>
                            <select wire:model="governorate" class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3">
                                <option value="">{{ __('pointly.reward_cards.select_governorate') }}</option>
                                @foreach($governorates as $gov)
                                    <option value="{{ $gov }}">{{ $gov }}</option>
                                @endforeach
                            </select>
                            @error('governorate') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-500">{{ __('pointly.reward_cards.city') }}</label>
                            <input wire:model="city" type="text" class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3">
                            @error('city') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label class="text-xs font-bold text-slate-500">{{ __('pointly.reward_cards.address') }}</label>
                            <input wire:model="addressLine" type="text" class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3">
                            @error('addressLine') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label class="text-xs font-bold text-slate-500">{{ __('pointly.reward_cards.notes') }}</label>
                            <textarea wire:model="notes" rows="2" class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3"></textarea>
                        </div>
                    </div>

                    @error('cart') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror

                    <button wire:click="placeOrder" class="mt-6 rounded-full bg-teal-600 px-8 py-3 text-sm font-black text-white">
                        {{ __('pointly.reward_cards.place_order') }} — {{ number_format($cartTotal, 3) }} TND
                    </button>
                </div>
            @endif
        @endif

        @if($view === 'success')
            <div class="rounded-2xl border border-teal-200 bg-teal-50 p-6">
                <h2 class="text-lg font-black text-teal-900">{{ __('pointly.reward_cards.order_success') }}</h2>
                <p class="mt-2 text-sm text-teal-800">{{ __('pointly.reward_cards.order_success_body', ['id' => $lastOrderId]) }}</p>
                <button wire:click="setView('orders')" class="mt-4 rounded-full bg-slate-950 px-6 py-2 text-sm font-black text-white">{{ __('pointly.reward_cards.view_orders') }}</button>
            </div>
        @endif

        @if($view === 'orders')
            <div class="space-y-4">
                @forelse($orders as $order)
                    <div class="rounded-2xl border border-slate-200 bg-white p-5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="font-black text-slate-900">#{{ $order->id }}</p>
                            <span @class([
                                'rounded-full px-3 py-1 text-xs font-bold',
                                match($order->status->value) {
                                    'pending' => 'bg-amber-100 text-amber-800',
                                    'shipped' => 'bg-blue-100 text-blue-800',
                                    'delivered' => 'bg-teal-100 text-teal-800',
                                    'cancelled' => 'bg-red-100 text-red-800',
                                    default => 'bg-slate-100 text-slate-600',
                                },
                            ])>{{ __('pointly.reward_cards.status.'.$order->status->value) }}</span>
                        </div>
                        <p class="mt-2 text-sm text-slate-600">{{ number_format($order->total_tnd, 3) }} TND — {{ $order->created_at->format('d/m/Y') }}</p>
                        <ul class="mt-2 text-sm text-slate-500">
                            @foreach($order->items as $item)
                                <li>{{ $item->quantity }}× {{ $item->product_title }}</li>
                            @endforeach
                        </ul>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">{{ __('pointly.reward_cards.no_orders') }}</p>
                @endforelse
            </div>
        @endif

        @if($view === 'activate')
            <div class="max-w-lg rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="text-sm font-black uppercase tracking-wider text-slate-400">{{ __('pointly.reward_cards.activate_title') }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ __('pointly.reward_cards.activate_help') }}</p>

                @if(session('reward_card_activated'))
                    <p class="mt-4 rounded-xl bg-teal-50 p-3 text-sm font-bold text-teal-800">{{ __('pointly.reward_cards.activated_success') }}</p>
                @endif

                <div class="mt-4">
                    <label class="text-xs font-bold text-slate-500">{{ __('pointly.reward_cards.code_label') }}</label>
                    <input wire:model="activationCode" type="text" placeholder="PLT-XXXX-XXXX" class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3 font-mono uppercase">
                    @error('activationCode') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    @error('code') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <button wire:click="activateCode" class="mt-4 rounded-full bg-slate-950 px-6 py-3 text-sm font-black text-white">
                    {{ __('pointly.reward_cards.activate_button') }}
                </button>
            </div>
        @endif
    @endif
</div>
