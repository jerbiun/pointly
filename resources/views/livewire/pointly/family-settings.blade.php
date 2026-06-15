<div>
    <x-app.heading :title="__('pointly.settings.title')" :border="false" />

    <div class="mb-6 flex flex-wrap gap-2">
        @foreach(['household', 'kids', 'tasks', 'rewards', 'invites', 'referrals', 'billing'] as $t)
            <button wire:click="setTab('{{ $t }}')" class="rounded-full px-4 py-2 text-sm font-bold {{ $tab === $t ? 'bg-slate-950 text-white' : 'bg-slate-100 text-slate-600' }}">
                {{ __('pointly.nav.' . ($t === 'household' ? 'household' : ($t === 'billing' ? 'billing' : ($t === 'invites' ? 'invites' : ($t === 'referrals' ? 'referrals' : $t))))) }}
            </button>
        @endforeach
    </div>

    @if($tab === 'household')
        <div class="max-w-xl space-y-6 rounded-2xl border border-slate-200 bg-white p-6">
            <div>
                <label class="block text-sm font-bold">{{ __('pointly.settings.household_name') }}</label>
                <input wire:model="householdName" type="text" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3">
            </div>
            <div>
                <label class="block text-sm font-bold">{{ __('pointly.settings.display_name') }}</label>
                <input wire:model="displayName" type="text" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3">
            </div>
            <div>
                <label class="block text-sm font-bold">{{ __('pointly.settings.email') }}</label>
                <p class="mt-2 text-slate-600">{{ auth()->user()->email }}</p>
            </div>
            <div class="flex gap-3">
                <label class="flex items-center gap-2"><input type="checkbox" wire:model="streakEnabled"> {{ __('pointly.settings.streak_enabled') }}</label>
                <label class="flex items-center gap-2"><input type="checkbox" wire:model="bonusEnabled"> {{ __('pointly.settings.bonus_enabled') }}</label>
            </div>
            <div>
                <p class="text-sm font-bold">{{ __('pointly.settings.language') }}</p>
                <div class="mt-2 flex gap-2">
                    <button wire:click="setLocale('fr')" class="rounded-full border px-4 py-2 text-sm font-bold {{ app()->getLocale() === 'fr' ? 'border-teal-500 bg-teal-50' : '' }}">Français</button>
                    <button wire:click="setLocale('ar')" class="rounded-full border px-4 py-2 text-sm font-bold {{ app()->getLocale() === 'ar' ? 'border-teal-500 bg-teal-50' : '' }}">العربية</button>
                </div>
            </div>
            <button wire:click="saveHousehold" class="rounded-full bg-slate-950 px-6 py-2 text-sm font-black text-white">{{ __('pointly.settings.save') }}</button>
            <button wire:click="saveGamification" class="ms-2 rounded-full border border-slate-300 px-6 py-2 text-sm font-bold">{{ __('pointly.settings.save') }} (gamification)</button>

            <div class="border-t pt-4">
                <p class="text-sm font-bold">{{ __('pointly.settings.members') }}</p>
                @foreach($members as $member)
                    <p class="mt-2 text-sm text-slate-600">{{ $member->display_name ?? $member->user->name }} — {{ $member->isOwner() ? __('pointly.settings.owner') : __('pointly.settings.parent') }}</p>
                @endforeach
            </div>

            @if(!$isPro)
                <p class="rounded-xl bg-amber-50 p-3 text-sm text-amber-800">{{ __('pointly.settings.limit_reached') }} <a href="{{ route('settings.subscription') }}" wire:navigate class="underline">{{ __('pointly.nav.billing') }}</a></p>
            @endif
        </div>
    @endif

    @if($tab === 'kids')
        <div class="space-y-4">
            @foreach($kids as $kid)
                <div class="rounded-2xl border border-slate-200 bg-white p-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="text-3xl">{{ $kid->avatar_emoji }}</span>
                            <p class="font-bold">{{ $kid->name }}</p>
                        </div>
                        <button wire:click="deleteKid({{ $kid->id }})" wire:confirm="{{ __('pointly.settings.delete_confirm') }}" class="text-sm text-rose-600">{{ __('pointly.settings.delete_kid') }}</button>
                    </div>
                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <input type="text" readonly value="{{ $kid->kidLink() }}" class="flex-1 rounded-lg border border-slate-200 px-3 py-2 text-xs">
                        <button wire:click="regenerateKidLink({{ $kid->id }})" class="rounded-lg border px-3 py-2 text-xs font-bold">{{ __('pointly.settings.regenerate_link') }}</button>
                    </div>
                </div>
            @endforeach

            <div class="rounded-2xl border border-dashed border-slate-300 p-4">
                <div class="grid gap-3 sm:grid-cols-[1fr_auto]">
                    <input wire:model="newKidName" type="text" placeholder="{{ __('pointly.settings.add_kid') }}" class="rounded-xl border border-slate-300 px-4 py-3">
                    <input wire:model="newKidEmoji" type="text" class="w-16 rounded-xl border border-slate-300 px-2 py-3 text-center text-xl">
                </div>
                @error('newKidName') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                <button wire:click="addKid" class="mt-3 rounded-full bg-teal-600 px-4 py-2 text-sm font-black text-white">+ {{ __('pointly.settings.add_kid') }}</button>
            </div>
        </div>
    @endif

    @if($tab === 'tasks')
        <div class="space-y-4">
            @if($isPro && $pinnedTask)
                <div class="rounded-xl border border-teal-200 bg-teal-50 p-4 text-sm">
                    <p class="font-bold text-teal-900">{{ __('pointly.bonus.pinned_today') }}: {{ $pinnedTask->emoji }} {{ $pinnedTask->name }}</p>
                </div>
            @endif

            @foreach($tasks as $task)
                <div class="rounded-xl border border-slate-200 bg-white p-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="text-2xl">{{ $task->emoji }}</span>
                            <div>
                                <p class="font-bold">{{ $task->name }}</p>
                                <p class="text-sm text-slate-500">{{ $task->points }} pts</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            @if($isPro)
                                <button wire:click="pinDoubler({{ $task->id }})" class="text-xs font-bold text-teal-700">{{ __('pointly.bonus.pin_doubler') }}</button>
                            @endif
                            <button wire:click="deleteTask({{ $task->id }})" wire:confirm="{{ __('pointly.settings.delete_confirm') }}" class="text-sm text-rose-600">{{ __('pointly.common.delete') }}</button>
                        </div>
                    </div>
                    @if($isPro && $kids->isNotEmpty())
                        <div class="mt-3 border-t pt-3">
                            <p class="mb-2 text-xs font-bold text-slate-500">{{ __('pointly.settings.task_kids') }}</p>
                            <div class="flex flex-wrap gap-3">
                                @foreach($kids as $kid)
                                    <label class="flex items-center gap-1 text-sm">
                                        <input type="checkbox" wire:model="taskKidAssignments.{{ $task->id }}" value="{{ $kid->id }}">
                                        {{ $kid->name }}
                                    </label>
                                @endforeach
                            </div>
                            <button wire:click="saveTaskAssignments({{ $task->id }})" class="mt-2 text-xs font-bold text-teal-700">{{ __('pointly.settings.save') }}</button>
                        </div>
                    @endif
                </div>
            @endforeach

            <div class="rounded-2xl border border-dashed border-slate-300 p-4">
                <div class="grid gap-3 sm:grid-cols-[1fr_auto_auto]">
                    <input wire:model="newTaskName" type="text" placeholder="{{ __('pointly.settings.task_name') }}" class="rounded-xl border border-slate-300 px-4 py-3">
                    <input wire:model="newTaskEmoji" type="text" class="w-16 rounded-xl border border-slate-300 px-2 py-3 text-center text-xl">
                    <input wire:model="newTaskPoints" type="number" min="1" max="9999" class="w-24 rounded-xl border border-slate-300 px-4 py-3">
                </div>
                @error('newTaskName') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                <button wire:click="addTask" class="mt-3 rounded-full bg-teal-600 px-4 py-2 text-sm font-black text-white">+ {{ __('pointly.settings.add_task') }}</button>
            </div>
        </div>
    @endif

    @if($tab === 'rewards')
        <div class="space-y-4">
            @foreach($rewards as $reward)
                <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-white p-4">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">{{ $reward->emoji }}</span>
                        <div>
                            <p class="font-bold">{{ $reward->name }}</p>
                            <p class="text-sm text-slate-500">{{ $reward->point_cost }} pts</p>
                        </div>
                    </div>
                    <button wire:click="deleteReward({{ $reward->id }})" wire:confirm="{{ __('pointly.settings.delete_confirm') }}" class="text-sm text-rose-600">{{ __('pointly.common.delete') }}</button>
                </div>
            @endforeach

            <div class="rounded-2xl border border-dashed border-slate-300 p-4">
                <div class="grid gap-3 sm:grid-cols-[1fr_auto_auto]">
                    <input wire:model="newRewardName" type="text" placeholder="{{ __('pointly.settings.reward_name') }}" class="rounded-xl border border-slate-300 px-4 py-3">
                    <input wire:model="newRewardEmoji" type="text" class="w-16 rounded-xl border border-slate-300 px-2 py-3 text-center text-xl">
                    <input wire:model="newRewardCost" type="number" min="1" max="9999" class="w-24 rounded-xl border border-slate-300 px-4 py-3">
                </div>
                @error('newRewardName') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                <button wire:click="addReward" class="mt-3 rounded-full bg-teal-600 px-4 py-2 text-sm font-black text-white">+ {{ __('pointly.settings.add_reward') }}</button>
            </div>
        </div>
    @endif

    @if($tab === 'invites')
        <div class="max-w-xl space-y-4">
            @if($isOwner)
                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <label class="block text-sm font-bold">{{ __('pointly.invites.email') }}</label>
                    <div class="mt-2 flex gap-2">
                        <input wire:model="inviteEmail" type="email" class="flex-1 rounded-xl border border-slate-300 px-4 py-3">
                        <button wire:click="sendInvite" class="rounded-full bg-teal-600 px-4 py-2 text-sm font-black text-white">{{ __('pointly.invites.send') }}</button>
                    </div>
                    @error('inviteEmail') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>

                @foreach($pendingInvites as $invite)
                    <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-white p-4">
                        <div>
                            <p class="font-semibold">{{ $invite->email }}</p>
                            <p class="text-xs text-slate-500">{{ __('pointly.invites.expires') }} {{ $invite->expires_at->diffForHumans() }}</p>
                        </div>
                        <button wire:click="cancelInvite({{ $invite->id }})" class="text-sm text-rose-600">{{ __('pointly.common.cancel') }}</button>
                    </div>
                @endforeach
            @else
                <p class="text-slate-600">{{ __('pointly.invites.owner_only') }}</p>
            @endif
        </div>
    @endif

    @if($tab === 'referrals')
        <div class="max-w-xl space-y-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <p class="text-sm font-bold">{{ __('pointly.referrals.your_code') }}</p>
                <p class="mt-2 text-2xl font-black text-teal-700">{{ $referralData['referral_code'] }}</p>
                <input type="text" readonly value="{{ $referralData['referral_link'] }}" class="mt-3 w-full rounded-lg border border-slate-200 px-3 py-2 text-xs">
            </div>

            @if($referralData['received'])
                <div class="rounded-xl border border-slate-200 bg-white p-4 text-sm">
                    {{ __('pointly.referrals.you_were_invited') }}: {{ $referralData['received']['household']?->name }}
                    — {{ __('pointly.referrals.status.' . $referralData['received']['status']) }}
                </div>
            @endif

            @foreach($referralData['sent'] as $ref)
                <div class="rounded-xl border border-slate-200 bg-white p-4 text-sm">
                    {{ __('pointly.referrals.you_invited') }}: {{ $ref['household']?->name }}
                    — {{ __('pointly.referrals.status.' . $ref['status']) }}
                </div>
            @endforeach
        </div>
    @endif

    @if($tab === 'billing')
        <div class="max-w-xl">
            @if($isOwner)
                <p class="mb-4 text-slate-600">{{ __('pointly.billing.owner_manage') }}</p>
                <a href="{{ route('settings.subscription') }}" wire:navigate class="inline-flex rounded-full bg-slate-950 px-6 py-3 text-sm font-black text-white">{{ __('pointly.nav.billing') }}</a>
                @if($isPro)
                    <p class="mt-4 rounded-xl bg-teal-50 p-3 text-sm font-bold text-teal-800">{{ __('pointly.billing.pro_active') }}</p>
                @else
                    <p class="mt-4 rounded-xl bg-amber-50 p-3 text-sm text-amber-800">{{ __('pointly.billing.free_plan') }}</p>
                @endif
            @else
                <p class="text-slate-600">{{ __('pointly.billing.co_parent_message') }}</p>
                @if(session('upgrade_requested'))
                    <p class="mt-3 text-sm font-bold text-teal-700">{{ __('pointly.billing.upgrade_requested') }}</p>
                @endif
                <button wire:click="requestUpgrade" class="mt-4 rounded-full bg-teal-600 px-6 py-3 text-sm font-black text-white">{{ __('pointly.billing.request_upgrade') }}</button>
            @endif
        </div>
    @endif
</div>
