<div>
    <p class="mb-1 text-xs font-black uppercase tracking-[0.18em] text-slate-400">{{ $greeting }}</p>
    <x-app.heading :title="$household->name" :description="__('pointly.dashboard.description')" :border="false" />

    @if(!$setupComplete && !$checklistDismissed)
        <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 p-4">
            <div class="flex items-start justify-between gap-3">
                <p class="text-sm font-bold text-amber-900">{{ __('pointly.dashboard.setup_checklist') }}</p>
                <button wire:click="dismissSetupChecklist" class="text-xs font-semibold text-amber-700">{{ __('pointly.dashboard.dismiss_checklist') }}</button>
            </div>
            <ul class="mt-2 space-y-1 text-sm text-amber-800">
                <li>{{ $kids->count() > 0 ? '✓' : '○' }} @if($kids->count() === 0)<a href="{{ route('family-settings', ['tab' => 'household']) }}#kids" wire:navigate class="underline">@endif{{ __('pointly.dashboard.checklist_kids') }}@if($kids->count() === 0)</a>@endif</li>
                <li>{{ $household->activeTasks()->exists() ? '✓' : '○' }} @unless($household->activeTasks()->exists())<a href="{{ route('family-settings', ['tab' => 'tasks']) }}" wire:navigate class="underline">@endunless{{ __('pointly.dashboard.checklist_tasks') }}@unless($household->activeTasks()->exists())</a>@endunless</li>
                <li>
                    @if($household->activeRewards()->exists())
                        ✓ {{ __('pointly.dashboard.checklist_rewards') }}
                    @else
                        ○ <a href="{{ route('family-settings', ['tab' => 'rewards']) }}" wire:navigate class="underline">{{ __('pointly.dashboard.checklist_rewards') }}</a>
                    @endif
                </li>
                <li>○ <a href="{{ route('family-settings', ['tab' => 'referrals']) }}" wire:navigate class="underline">{{ __('pointly.dashboard.checklist_referrals') }}</a></li>
            </ul>
        </div>
    @endif

    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        <a href="{{ route('insights') }}" wire:navigate class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-teal-300">
            <div class="flex items-center justify-between">
                <p class="text-xs font-black uppercase tracking-wider text-slate-400">{{ __('pointly.dashboard.today_insight') }}</p>
                <span class="text-xs font-bold text-teal-700">{{ __('pointly.dashboard.insights_link') }} →</span>
            </div>
            <p class="mt-2 text-4xl font-black text-slate-950">{{ $todayPoints }} <span class="text-lg">{{ __('pointly.dashboard.points') }}</span></p>
            <p class="mt-1 text-sm text-slate-500">
                @if($todayPoints > $yesterdayPoints)
                    {{ __('pointly.dashboard.more_than_yesterday') }}
                @elseif($todayPoints < $yesterdayPoints)
                    {{ __('pointly.dashboard.less_than_yesterday') }}
                @else
                    {{ __('pointly.dashboard.same_as_yesterday') }}
                @endif
            </p>
            <p class="mt-1 text-xs text-slate-400">{{ $todayCompletions }} {{ __('pointly.dashboard.tasks_logged') }}</p>
            @if($insights['has_data'])
                <p class="mt-2 text-xs text-slate-500">{{ __('pointly.insights.trend.'.$insights['trend']) }}</p>
            @endif
        </a>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:col-span-2">
            <div class="flex items-center justify-between">
                <p class="text-xs font-black uppercase tracking-wider text-slate-400">{{ $household->name }}</p>
                <a href="{{ url('/log') }}" wire:navigate class="rounded-full bg-teal-600 px-4 py-2 text-xs font-black text-white">+ {{ __('pointly.dashboard.log_task') }}</a>
            </div>
            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                @foreach($kids as $kid)
                    <a href="{{ $kid->kidLink() }}" class="flex items-center gap-3 rounded-xl bg-slate-50 p-3 transition hover:bg-teal-50">
                        <span class="grid h-10 w-10 place-items-center rounded-full bg-white text-xl shadow-sm">{{ $kid->avatar_emoji }}</span>
                        <div>
                            <p class="font-bold text-slate-950">{{ $kid->name }}</p>
                            <p class="text-sm text-slate-500">{{ $kid->points_balance }} {{ __('pointly.dashboard.points') }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    @if($nextRewards->isNotEmpty())
        <div class="mb-6">
            <h2 class="mb-3 text-sm font-black uppercase tracking-wider text-slate-400">{{ __('pointly.dashboard.next_reward') }}</h2>
            <div class="grid gap-3 sm:grid-cols-2">
                @foreach($nextRewards as $item)
                    @if($item['reward'])
                        <div class="rounded-2xl border border-slate-200 bg-white p-4">
                            <div class="flex items-center justify-between">
                                <p class="font-bold">{{ $item['kid']->avatar_emoji }} {{ $item['kid']->name }}</p>
                                <p class="text-sm text-slate-500">{{ $item['reward']->emoji }} {{ $item['reward']->name }}</p>
                            </div>
                            <div class="mt-3 h-2 rounded-full bg-slate-100">
                                <div class="h-2 rounded-full bg-teal-500" style="width: {{ $item['progress'] }}%"></div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    @endif

    <div>
        <div class="mb-3 flex items-center justify-between">
            <h2 class="text-sm font-black uppercase tracking-wider text-slate-400">{{ __('pointly.dashboard.recent_activity') }}</h2>
            <select wire:model.live="filterKidId" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                <option value="">{{ __('pointly.dashboard.all_kids') }}</option>
                @foreach($kids as $kid)
                    <option value="{{ $kid->id }}">{{ $kid->name }}</option>
                @endforeach
            </select>
        </div>

        @forelse($activities as $activity)
            <div class="mb-2 flex items-center justify-between rounded-xl border border-slate-200 bg-white p-4">
                <div>
                    @if($activity['type'] === 'completion')
                        <p class="font-semibold text-slate-950">{{ $activity['item']->task->emoji }} {{ $activity['item']->task->name }}</p>
                        <p class="text-sm text-slate-500">{{ $activity['item']->kid->name }} · +{{ $activity['item']->points_earned }} {{ __('pointly.dashboard.points') }}</p>
                    @else
                        <p class="font-semibold text-slate-950">{{ $activity['item']->reward->emoji }} {{ $activity['item']->reward->name }}</p>
                        <p class="text-sm text-slate-500">{{ $activity['item']->kid->name }} · -{{ $activity['item']->points_spent }} {{ __('pointly.dashboard.points') }}</p>
                    @endif
                    <p class="text-xs text-slate-400">{{ $activity['at']->diffForHumans() }}</p>
                </div>
                <button wire:click="{{ $activity['type'] === 'completion' ? 'reverseCompletion' : 'reverseRedemption' }}({{ $activity['item']->id }})" class="text-xs font-semibold text-rose-600">{{ __('pointly.dashboard.reverse') }}</button>
            </div>
        @empty
            <p class="rounded-xl border border-dashed border-slate-300 p-8 text-center text-slate-500">{{ __('pointly.dashboard.no_activity') }}</p>
        @endforelse
    </div>
</div>
