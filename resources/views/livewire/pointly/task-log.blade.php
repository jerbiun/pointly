<div>
    <x-app.heading :title="__('pointly.log.title')" :border="false" />

    @if($showSuccess && $successData)
        <div class="mx-auto max-w-md rounded-3xl border border-teal-200 bg-teal-50 p-8 text-center">
            <div class="text-6xl">🎉</div>
            <h2 class="mt-4 text-2xl font-black text-slate-950">{{ __('pointly.log.success_title') }}</h2>
            <p class="mt-2 text-slate-600">{{ __('pointly.log.success_message', ['points' => $successData['points'], 'kid' => $successData['kid']]) }}</p>
            @if($successData['bonus'])
                <p class="mt-2 text-sm font-bold text-teal-700">{{ __('pointly.log.doubler_active') }}</p>
            @endif
            @if(!empty($successData['milestone']))
                <p class="mt-2 text-lg font-black text-amber-600">🔥 {{ __('pointly.bonus.milestone', ['days' => $successData['milestone']]) }}</p>
            @endif
            <p class="mt-4 text-3xl font-black text-teal-700">{{ $successData['balance'] }} pts</p>
            <div class="mt-6 flex flex-col gap-2">
                <button wire:click="logAnother" class="rounded-full bg-slate-950 py-3 text-sm font-black text-white">{{ __('pointly.log.log_another_for', ['kid' => $successData['kid']]) }}</button>
                <button wire:click="changeKid" class="rounded-full border border-slate-300 py-3 text-sm font-bold">{{ __('pointly.log.different_kid') }}</button>
                @if($lastCompletionId)
                    <button wire:click="undoLast" class="rounded-full border border-rose-300 py-3 text-sm font-bold text-rose-700">{{ __('pointly.log.undo') }}</button>
                @endif
                <a href="{{ route('dashboard') }}" wire:navigate class="rounded-full border border-slate-300 py-3 text-sm font-bold">{{ __('pointly.log.back_dashboard') }}</a>
            </div>
        </div>
    @else
        <div class="grid gap-6 lg:grid-cols-2">
            <div>
                <h3 class="mb-3 text-sm font-black uppercase tracking-wider text-slate-400">{{ __('pointly.log.select_kid') }}</h3>
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach($kids as $kid)
                        <button wire:click="selectKid({{ $kid->id }})" class="rounded-2xl border p-4 text-left transition {{ $selectedKidId === $kid->id ? 'border-teal-500 bg-teal-50' : 'border-slate-200 bg-white' }}">
                            <span class="text-3xl">{{ $kid->avatar_emoji }}</span>
                            <p class="mt-2 font-bold text-slate-950">{{ $kid->name }}</p>
                            <p class="text-sm text-slate-500">{{ $kid->points_balance }} pts</p>
                        </button>
                    @endforeach
                </div>
            </div>

            @if($selectedKid)
                <div>
                    <div class="mb-4 flex items-center justify-between rounded-xl border border-slate-200 bg-white p-4">
                        <div class="flex items-center gap-3">
                            <span class="text-3xl">{{ $selectedKid->avatar_emoji }}</span>
                            <div>
                                <p class="font-bold text-slate-950">{{ $selectedKid->name }}</p>
                                <p class="text-sm text-slate-500">{{ $selectedKid->points_balance }} pts</p>
                            </div>
                        </div>
                        <button wire:click="changeKid" class="text-sm font-bold text-teal-700">{{ __('pointly.log.change_kid') }}</button>
                    </div>

                    <h3 class="mb-3 text-sm font-black uppercase tracking-wider text-slate-400">{{ __('pointly.log.pick_task') }}</h3>
                    <div class="space-y-2">
                        @foreach($tasks as $task)
                            @php $done = in_array($task->id, $completedToday); @endphp
                            <button
                                type="button"
                                @if(!$done) wire:click="selectTask({{ $task->id }})" @endif
                                @disabled($done)
                                class="flex w-full items-center gap-3 rounded-xl border p-4 text-left {{ $done ? 'border-slate-100 bg-slate-50 opacity-50 cursor-not-allowed' : ($selectedTaskId === $task->id ? 'border-teal-500 bg-teal-50 ring-2 ring-teal-200' : ($doublerTaskId === $task->id ? 'border-amber-400 bg-amber-50' : 'border-slate-200 bg-white hover:border-teal-300')) }}"
                            >
                                <span class="text-2xl">{{ $task->emoji }}</span>
                                <span class="flex-1 font-semibold">{{ $task->name }}</span>
                                @if($doublerTaskId === $task->id && !$done)
                                    <span class="text-xs font-black text-amber-700">{{ __('pointly.bonus.doubler_task') }}</span>
                                @endif
                                <span class="text-sm font-bold text-teal-700">+{{ $task->points }} pts</span>
                                @if($done)
                                    <span class="text-xs font-semibold text-slate-400">{{ __('pointly.log.done') }}</span>
                                @endif
                            </button>
                        @endforeach
                    </div>

                    @if($selectedTaskId)
                        @php $selectedTask = $tasks->firstWhere('id', $selectedTaskId); @endphp
                        @if($selectedTask)
                            <div class="mt-4 rounded-2xl border border-teal-200 bg-teal-50 p-5">
                                <p class="text-xs font-black uppercase tracking-wider text-teal-800">{{ __('pointly.log.confirm_title') }}</p>
                                <div class="mt-3 flex items-center gap-3">
                                    <span class="text-3xl">{{ $selectedTask->emoji }}</span>
                                    <div>
                                        <p class="font-bold text-slate-950">{{ $selectedTask->name }}</p>
                                        <p class="text-sm text-teal-700">+{{ $selectedTask->points }} {{ __('pointly.dashboard.points') }} · {{ $selectedKid->name }}</p>
                                    </div>
                                </div>
                                <div class="mt-4 flex gap-2">
                                    <button wire:click="logTask" class="flex-1 rounded-full bg-teal-600 py-3 text-sm font-black text-white">{{ __('pointly.log.confirm') }}</button>
                                    <button wire:click="$set('selectedTaskId', null)" type="button" class="rounded-full border border-slate-300 px-4 py-3 text-sm font-bold">{{ __('pointly.common.cancel') }}</button>
                                </div>
                            </div>
                        @endif
                    @endif

                    <div class="mt-4">
                        <a href="{{ route('dashboard') }}" wire:navigate class="inline-block text-sm font-bold text-slate-500">{{ __('pointly.log.back_dashboard') }}</a>
                    </div>
                </div>
            @endif
        </div>
    @endif
</div>
