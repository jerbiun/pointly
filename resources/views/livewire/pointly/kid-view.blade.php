<div class="mx-auto max-w-lg">
    <div class="rounded-3xl border border-slate-200 bg-gradient-to-b from-teal-50 to-white p-6 text-center shadow-sm">
        <div class="text-6xl">{{ $kid->avatar_emoji }}</div>
        <h1 class="mt-3 text-2xl font-black text-slate-950">{{ $kid->name }}</h1>
        <p class="mt-4 text-5xl font-black text-teal-700">{{ $kid->points_balance }}</p>
        <p class="text-sm font-bold text-slate-500">{{ __('pointly.kid.points') }}</p>
        @if($kid->current_streak > 0)
            <p class="mt-3 inline-flex items-center gap-1 rounded-full bg-amber-100 px-3 py-1 text-sm font-bold text-amber-800">🔥 {{ $kid->current_streak }} {{ __('pointly.kid.days') }}</p>
        @endif
        @if(isset($weekStreak))
            <div class="mt-4 flex justify-center gap-1">
                @foreach($weekStreak as $day)
                    <div class="h-3 w-3 rounded-full {{ $day['completed'] ? 'bg-teal-500' : 'bg-slate-200' }} {{ $day['date']->isToday() ? 'ring-2 ring-teal-300' : '' }}"></div>
                @endforeach
            </div>
        @endif
        @if($doubler && !$doubler->claimed_completion_id)
            <p class="mt-3 text-sm font-bold text-amber-700">✨ {{ __('pointly.kid.double_points') }}</p>
        @elseif(isset($daysUntilDoubler) && $daysUntilDoubler > 0)
            <p class="mt-3 text-sm font-semibold text-slate-600">{{ __('pointly.kid.doubler_progress', ['days' => $daysUntilDoubler]) }}</p>
        @endif
    </div>

    @if($showClaimSuccess)
        <div class="mt-4 rounded-2xl border border-teal-200 bg-teal-50 p-4 text-center font-bold text-teal-800">🎉 {{ __('pointly.kid.claim_success') }}</div>
    @endif

    @if($claimError)
        <div class="mt-4 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-center text-sm font-semibold text-rose-700">{{ $claimError }}</div>
    @endif

    <div class="mt-6 flex rounded-full border border-slate-200 bg-white p-1">
        <button wire:click="setTab('rewards')" class="flex-1 rounded-full py-2 text-sm font-bold {{ $tab === 'rewards' ? 'bg-slate-950 text-white' : 'text-slate-600' }}">{{ __('pointly.kid.rewards_tab') }}</button>
        <button wire:click="setTab('history')" class="flex-1 rounded-full py-2 text-sm font-bold {{ $tab === 'history' ? 'bg-slate-950 text-white' : 'text-slate-600' }}">{{ __('pointly.kid.history_tab') }}</button>
    </div>

    @if($tab === 'rewards')
        <div class="mt-4 space-y-3">
            @forelse($rewards as $reward)
                <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white p-4">
                    <div class="flex items-center gap-3">
                        <span class="text-3xl">{{ $reward->emoji }}</span>
                        <div>
                            <p class="font-bold text-slate-950">{{ $reward->name }}</p>
                            <p class="text-sm text-slate-500">{{ $reward->point_cost }} {{ __('pointly.kid.points') }}</p>
                        </div>
                    </div>
                    @if($kid->points_balance >= $reward->point_cost)
                        <button wire:click="claimReward({{ $reward->id }})" class="rounded-full bg-teal-600 px-4 py-2 text-xs font-black text-white">{{ __('pointly.kid.claim') }}</button>
                    @else
                        <span class="text-xs font-semibold text-slate-400">{{ __('pointly.kid.not_enough_points') }}</span>
                    @endif
                </div>
            @empty
                <div class="p-8 text-center text-slate-500">
                    <div class="text-4xl">🎁</div>
                    <p class="mt-2 font-bold">{{ __('pointly.kid.no_rewards_title') }}</p>
                    <p class="text-sm">{{ __('pointly.kid.no_rewards_hint') }}</p>
                </div>
            @endforelse
        </div>
    @else
        <div class="mt-4 space-y-2">
            @forelse($history as $entry)
                <div class="rounded-xl border border-slate-200 bg-white p-3">
                    @if($entry['type'] === 'completion')
                        <p class="font-semibold">{{ $entry['item']->task->emoji }} {{ $entry['item']->task->name }}</p>
                        <p class="text-sm text-teal-700">+{{ $entry['item']->points_earned }} pts</p>
                    @else
                        <p class="font-semibold">{{ $entry['item']->reward->emoji }} {{ $entry['item']->reward->name }}</p>
                        <p class="text-sm text-rose-600">-{{ $entry['item']->points_spent }} pts</p>
                    @endif
                    <p class="text-xs text-slate-400">{{ $entry['at']->diffForHumans() }}</p>
                </div>
            @empty
                <p class="p-8 text-center text-slate-500">{{ __('pointly.kid.no_history') }}</p>
            @endforelse
        </div>
    @endif
</div>
