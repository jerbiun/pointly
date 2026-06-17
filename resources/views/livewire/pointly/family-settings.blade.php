<div>
    <x-app.heading :title="__('pointly.settings.title')" :border="false" />

    <div class="mb-6 flex flex-wrap gap-2">
        @foreach([
            'household' => 'household',
            'tasks' => 'tasks',
            'rewards' => 'rewards',
            'billing' => 'billing',
            'referrals' => 'earn',
        ] as $t => $labelKey)
            <button wire:click="setTab('{{ $t }}')" class="rounded-full px-4 py-2 text-sm font-bold {{ $tab === $t ? 'bg-slate-950 text-white' : 'bg-slate-100 text-slate-600' }}">
                {{ __('pointly.nav.' . $labelKey) }}
            </button>
        @endforeach
    </div>

    @if($tab === 'household')
        <div class="space-y-8">
            {{-- Household profile --}}
            <div class="max-w-xl space-y-6 rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="text-sm font-black uppercase tracking-wider text-slate-400">{{ __('pointly.settings.household_section') }}</h2>
                <div>
                    <label class="block text-sm font-bold">{{ __('pointly.settings.household_name') }}</label>
                    <input wire:model="householdName" type="text" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3">
                </div>
                <div>
                    <label class="block text-sm font-bold">{{ __('pointly.settings.display_name') }}</label>
                    <input wire:model="displayName" type="text" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3" placeholder="{{ __('pointly.settings.display_name_placeholder') }}">
                </div>
                <div>
                    <label class="block text-sm font-bold">{{ __('pointly.settings.email') }}</label>
                    <p class="mt-2 text-slate-600">{{ auth()->user()->email }}</p>
                </div>
                <div class="flex flex-wrap gap-4">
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
                <div class="flex flex-wrap gap-2">
                    <button wire:click="saveHousehold" class="rounded-full bg-slate-950 px-6 py-2 text-sm font-black text-white">{{ __('pointly.settings.save') }}</button>
                    <button wire:click="saveGamification" class="rounded-full border border-slate-300 px-6 py-2 text-sm font-bold">{{ __('pointly.settings.save_gamification') }}</button>
                </div>
                <div class="border-t pt-4">
                    <p class="text-sm font-bold">{{ __('pointly.settings.members') }}</p>
                    @foreach($members as $member)
                        <p class="mt-2 text-sm text-slate-600">{{ $member->display_name ?? $member->user->name }} — {{ $member->isOwner() ? __('pointly.settings.owner') : __('pointly.settings.parent') }}</p>
                    @endforeach
                </div>
                @if(!$isPro)
                    <p class="rounded-xl bg-amber-50 p-3 text-sm text-amber-800">{{ __('pointly.settings.limit_reached') }} <a href="#" wire:click.prevent="setTab('billing')" class="underline">{{ __('pointly.nav.billing') }}</a></p>
                @endif
            </div>

            {{-- Co-parent invites --}}
            <div id="invites" class="max-w-xl space-y-4">
                <h2 class="text-sm font-black uppercase tracking-wider text-slate-400">{{ __('pointly.settings.parents_section') }}</h2>
                @if($isOwner)
                    @if($lastInviteLink)
                        <div class="rounded-2xl border border-teal-200 bg-teal-50 p-4" x-data="{ copied: false }">
                            <p class="text-sm font-bold text-teal-900">{{ __('pointly.invites.link_ready') }}</p>
                            <input type="text" readonly value="{{ $lastInviteLink }}" id="invite-link" class="mt-2 w-full rounded-lg border border-teal-200 px-3 py-2 text-xs">
                            <div class="mt-3 flex gap-2">
                                <button type="button" x-on:click="navigator.clipboard.writeText(document.getElementById('invite-link').value); copied = true; setTimeout(() => copied = false, 2000)" class="rounded-full bg-slate-950 px-4 py-2 text-xs font-black text-white" x-text="copied ? '{{ __('pointly.settings.copied') }}' : '{{ __('pointly.settings.copy_link') }}'"></button>
                                <button wire:click="$set('lastInviteLink', null)" class="rounded-full border border-slate-300 px-4 py-2 text-xs font-bold">{{ __('pointly.common.close') }}</button>
                            </div>
                        </div>
                    @endif

                    @if($showInviteForm)
                        <div class="rounded-2xl border border-slate-200 bg-white p-6">
                            <p class="mb-2 text-sm text-slate-600">{{ __('pointly.invites.help') }}</p>
                            <label class="block text-sm font-bold">{{ __('pointly.invites.email') }}</label>
                            <input wire:model="inviteEmail" type="email" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3" placeholder="{{ __('pointly.invites.email_optional') }}">
                            @error('inviteEmail') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                            <div class="mt-4 flex gap-2">
                                <button wire:click="createInvite" class="rounded-full bg-teal-600 px-4 py-2 text-sm font-black text-white">{{ __('pointly.invites.get_link') }}</button>
                                <button wire:click="$set('showInviteForm', false)" class="rounded-full border border-slate-300 px-4 py-2 text-sm font-bold">{{ __('pointly.common.cancel') }}</button>
                            </div>
                        </div>
                    @else
                        <button wire:click="$set('showInviteForm', true)" class="rounded-full border border-dashed border-slate-300 px-4 py-2 text-sm font-bold text-slate-700">+ {{ __('pointly.invites.invite_parent') }}</button>
                    @endif

                    @forelse($pendingInvites as $invite)
                        <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-white p-4">
                            <div>
                                <p class="font-semibold">{{ $invite->email ?: __('pointly.invites.open_link') }}</p>
                                <p class="text-xs text-slate-500">{{ __('pointly.invites.expires') }} {{ $invite->expires_at->format('M j, Y') }}</p>
                                <input type="text" readonly value="{{ url('/invite?token='.$invite->token) }}" class="mt-2 w-full rounded-lg border border-slate-100 px-2 py-1 text-xs text-slate-500">
                            </div>
                            <button wire:click="cancelInvite({{ $invite->id }})" class="text-sm text-rose-600">{{ __('pointly.invites.revoke') }}</button>
                        </div>
                    @empty
                        @unless($showInviteForm || $lastInviteLink)
                            <p class="text-sm text-slate-500">{{ __('pointly.invites.none_pending') }}</p>
                        @endunless
                    @endforelse
                @else
                    <p class="text-slate-600">{{ __('pointly.invites.owner_only') }}</p>
                @endif
            </div>

            {{-- Kids --}}
            <div id="kids" class="space-y-4">
                <h2 class="text-sm font-black uppercase tracking-wider text-slate-400">{{ __('pointly.nav.kids') }}</h2>
                @foreach($kids as $kid)
                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                        @if($editingKidId === $kid->id)
                            <div class="space-y-3">
                                <input wire:model="editKidName" type="text" class="w-full rounded-xl border border-slate-300 px-4 py-3">
                                <select wire:model="editKidAgeGroup" class="w-full rounded-xl border border-slate-300 px-4 py-3">
                                    <option value="under-5">{{ __('pointly.onboarding.age_under_5') }}</option>
                                    <option value="5-8">{{ __('pointly.onboarding.age_5_8') }}</option>
                                    <option value="9-12">{{ __('pointly.onboarding.age_9_12') }}</option>
                                    <option value="13+">{{ __('pointly.onboarding.age_13_plus') }}</option>
                                </select>
                                <div class="flex gap-2">
                                    <button wire:click="saveKid" class="rounded-full bg-teal-600 px-4 py-2 text-sm font-black text-white">{{ __('pointly.common.save') }}</button>
                                    <button wire:click="cancelEditKid" class="rounded-full border border-slate-300 px-4 py-2 text-sm font-bold">{{ __('pointly.common.cancel') }}</button>
                                </div>
                            </div>
                        @else
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <span class="text-3xl">{{ $kid->avatar_emoji }}</span>
                                    <div>
                                        <p class="font-bold">{{ $kid->name }}</p>
                                        @if($kid->age_group)
                                            <p class="text-xs text-slate-500">{{ $kid->age_group }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button wire:click="startEditKid({{ $kid->id }})" class="text-sm font-bold text-teal-700">{{ __('pointly.common.edit') }}</button>
                                    <button wire:click="deleteKid({{ $kid->id }})" wire:confirm="{{ __('pointly.settings.delete_confirm') }}" class="text-sm text-rose-600">{{ __('pointly.settings.delete_kid') }}</button>
                                </div>
                            </div>
                        @endif
                        <div class="mt-3 flex flex-wrap items-center gap-2" x-data="{ copied: false }">
                            <input type="text" readonly value="{{ $kid->kidLink() }}" id="kid-link-{{ $kid->id }}" class="flex-1 rounded-lg border border-slate-200 px-3 py-2 text-xs">
                            <button type="button" x-on:click="navigator.clipboard.writeText(document.getElementById('kid-link-{{ $kid->id }}').value); copied = true; setTimeout(() => copied = false, 2000)" class="rounded-lg border px-3 py-2 text-xs font-bold" x-text="copied ? '{{ __('pointly.settings.copied') }}' : '{{ __('pointly.settings.copy_link') }}'"></button>
                            <button wire:click="regenerateKidLink({{ $kid->id }})" wire:confirm="{{ __('pointly.settings.regenerate_confirm') }}" class="rounded-lg border px-3 py-2 text-xs font-bold">{{ __('pointly.settings.regenerate_link') }}</button>
                            <a href="{{ $kid->kidLink() }}" target="_blank" class="rounded-lg bg-teal-600 px-3 py-2 text-xs font-bold text-white">{{ __('pointly.settings.setup_phone') }}</a>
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

            {{-- Account safety --}}
            <div class="max-w-xl space-y-3 border-t border-slate-200 pt-6">
                <h2 class="text-sm font-black uppercase tracking-wider text-slate-400">{{ __('pointly.settings.account_safety') }}</h2>
                @if($passwordResetSent)
                    <p class="rounded-xl bg-teal-50 p-3 text-sm font-semibold text-teal-800">{{ __('pointly.settings.password_reset_sent') }}</p>
                @else
                    <button wire:click="sendPasswordReset" class="text-sm font-bold text-teal-700">{{ __('pointly.settings.change_password') }}</button>
                @endif
                @if($isOwner)
                    @if($showDeleteHousehold)
                        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4">
                            <p class="text-sm font-bold text-rose-900">{{ __('pointly.settings.delete_household_title') }}</p>
                            <p class="mt-1 text-sm text-rose-800">{{ __('pointly.settings.delete_household_body') }}</p>
                            <input wire:model="deleteHouseholdName" type="text" placeholder="{{ $household->name }}" class="mt-3 w-full rounded-xl border border-rose-300 px-4 py-3">
                            @error('deleteHouseholdName') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                            <div class="mt-3 flex gap-2">
                                <button wire:click="$set('showDeleteHousehold', false)" class="rounded-full border border-slate-300 px-4 py-2 text-sm font-bold">{{ __('pointly.common.cancel') }}</button>
                                <button wire:click="deleteHousehold" wire:confirm="{{ __('pointly.settings.delete_confirm') }}" class="rounded-full bg-rose-600 px-4 py-2 text-sm font-black text-white">{{ __('pointly.settings.delete_household') }}</button>
                            </div>
                        </div>
                    @else
                        <button wire:click="$set('showDeleteHousehold', true)" class="text-sm font-bold text-rose-600">{{ __('pointly.settings.delete_household') }}</button>
                    @endif
                @endif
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
            <p class="text-sm text-slate-600">{{ __('pointly.settings.tasks_help') }}</p>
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
                                        {{ $kid->avatar_emoji }} {{ $kid->name }}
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
            <a href="{{ route('settings.shortcuts') }}" wire:navigate class="inline-flex items-center gap-2 text-sm font-bold text-teal-700">{{ __('pointly.shortcuts.siri_title') }} →</a>
        </div>
    @endif

    @if($tab === 'rewards')
        <div class="space-y-4">
            @if($rewards->isEmpty())
                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4">
                    <p class="font-bold text-amber-900">{{ __('pointly.settings.rewards_prompt') }}</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach($quickStartRewards as $index => $reward)
                            <button wire:click="addQuickStartReward({{ $index }})" class="rounded-full border border-amber-300 bg-white px-4 py-2 text-sm font-bold text-amber-900">
                                {{ $reward['emoji'] }} {{ $reward['name'] }} — {{ $reward['point_cost'] }} pts
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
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

    @if($tab === 'referrals')
        <div class="max-w-xl space-y-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="text-xl font-black text-slate-950">{{ __('pointly.referrals.headline') }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ __('pointly.referrals.qualification') }}</p>
                <p class="mt-1 text-sm font-bold text-teal-700">{{ __('pointly.referrals.months_earned', ['earned' => $referralData['credited_months'], 'max' => $referralData['max_months']]) }}</p>
                <div class="mt-4 flex flex-wrap items-center gap-2" x-data="{ copied: false }">
                    <input type="text" readonly value="{{ $referralData['referral_link'] }}" id="referral-link" class="flex-1 rounded-lg border border-slate-200 px-3 py-2 text-xs">
                    <button type="button" x-on:click="navigator.clipboard.writeText(document.getElementById('referral-link').value); copied = true; setTimeout(() => copied = false, 2000)" class="rounded-full bg-slate-950 px-4 py-2 text-xs font-black text-white" x-text="copied ? '{{ __('pointly.settings.copied') }}' : '{{ __('pointly.referrals.copy') }}'"></button>
                </div>
                <div class="mt-4 text-center">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($referralData['referral_link']) }}" alt="QR" class="mx-auto rounded-xl border border-slate-200">
                    <p class="mt-2 text-xs text-slate-500">{{ __('pointly.referrals.qr_help') }}</p>
                </div>
                <div class="mt-6 border-t pt-4">
                    <label class="block text-sm font-bold">{{ __('pointly.referrals.page_name') }}</label>
                    <p class="text-xs text-slate-500">{{ __('pointly.referrals.page_name_help') }}</p>
                    <div class="mt-2 flex gap-2">
                        <input wire:model="referralPageName" type="text" placeholder="{{ __('pointly.referrals.page_name_default') }}" class="flex-1 rounded-xl border border-slate-300 px-4 py-3">
                        <button wire:click="saveReferralPageName" class="rounded-full bg-teal-600 px-4 py-2 text-sm font-black text-white">{{ __('pointly.settings.save') }}</button>
                    </div>
                </div>
            </div>
            @if($referralData['received'])
                <div class="rounded-xl border border-slate-200 bg-white p-4 text-sm">
                    {{ __('pointly.referrals.you_were_invited') }}: {{ $referralData['received']['household']?->name }}
                    — {{ __('pointly.referrals.status.' . $referralData['received']['status']) }}
                </div>
            @endif
            <div>
                <p class="mb-2 text-sm font-bold text-slate-500">{{ __('pointly.referrals.history') }}</p>
                @forelse($referralData['sent'] as $ref)
                    <div class="mb-2 rounded-xl border border-slate-200 bg-white p-4 text-sm">
                        {{ __('pointly.referrals.you_invited') }}: {{ $ref['household']?->name }}
                        — {{ __('pointly.referrals.status.' . $ref['status']) }}
                    </div>
                @empty
                    <p class="rounded-xl border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500">{{ __('pointly.referrals.history_empty') }}</p>
                @endforelse
            </div>
        </div>
    @endif

    @if($tab === 'billing')
        <div class="max-w-xl space-y-4">
            @if($isOwner)
                @if($owner?->onTrial() && ! $owner?->subscriber())
                    <div class="rounded-2xl border border-teal-200 bg-teal-50 p-4">
                        <p class="font-bold text-teal-900">
                            {{ __('pointly.billing.trial_status', [
                                'days' => max(0, (int) now()->diffInDays($owner->trial_ends_at, false)),
                                'date' => $owner->trial_ends_at?->format('M j, Y'),
                            ]) }}
                        </p>
                    </div>
                @endif
                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <p class="text-sm font-bold text-slate-950">{{ __('pointly.billing.choose_plan') }}</p>
                    <livewire:pointly.billing-checkout />
                </div>
                @if($isPro)
                    <p class="rounded-xl bg-teal-50 p-3 text-sm font-bold text-teal-800">{{ __('pointly.billing.pro_active') }}</p>
                @else
                    <p class="rounded-xl bg-amber-50 p-3 text-sm text-amber-800">{{ __('pointly.billing.free_plan') }}</p>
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
