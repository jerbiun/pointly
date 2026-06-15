<div class="mx-auto max-w-2xl">
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-black text-slate-950">{{ __('pointly.onboarding.title') }}</h1>
        <div class="mt-4 flex justify-center gap-2">
            @foreach([1, 2, 3] as $s)
                <div class="h-2 w-16 rounded-full {{ $step >= $s ? 'bg-teal-600' : 'bg-slate-200' }}"></div>
            @endforeach
        </div>
    </div>

    @if($step === 1)
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <label class="block text-sm font-bold text-slate-700">{{ __('pointly.onboarding.household_name') }}</label>
            <input wire:model="householdName" type="text" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3" placeholder="{{ __('pointly.onboarding.household_placeholder') }}">
            @error('householdName') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            <button wire:click="nextStep" class="mt-6 w-full rounded-full bg-slate-950 py-3 text-sm font-black text-white">{{ __('pointly.onboarding.continue') }}</button>
        </div>
    @endif

    @if($step === 2)
        <div class="space-y-4">
            @foreach($kids as $index => $kid)
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm" wire:key="kid-{{ $index }}">
                    <div class="grid gap-4 sm:grid-cols-[1fr_auto_auto]">
                        <div>
                            <label class="block text-sm font-bold text-slate-700">{{ __('pointly.onboarding.kid_name') }}</label>
                            <input wire:model="kids.{{ $index }}.name" type="text" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3">
                            @error("kids.{$index}.name") <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700">{{ __('pointly.onboarding.kid_emoji') }}</label>
                            <input wire:model="kids.{{ $index }}.avatar_emoji" type="text" class="mt-2 w-20 rounded-xl border border-slate-300 px-4 py-3 text-center text-2xl">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700">{{ __('pointly.onboarding.age_group') }}</label>
                            <select wire:model="kids.{{ $index }}.age_group" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3">
                                <option value="under-5">{{ __('pointly.onboarding.age_under_5') }}</option>
                                <option value="5-8">{{ __('pointly.onboarding.age_5_8') }}</option>
                                <option value="9-12">{{ __('pointly.onboarding.age_9_12') }}</option>
                                <option value="13+">{{ __('pointly.onboarding.age_13_plus') }}</option>
                            </select>
                        </div>
                    </div>
                    @if(count($kids) > 1)
                        <button wire:click="removeKid({{ $index }})" class="mt-3 text-sm font-semibold text-rose-600">{{ __('pointly.onboarding.remove_kid') }}</button>
                    @endif
                </div>
            @endforeach

            <button wire:click="addKid" class="w-full rounded-xl border border-dashed border-slate-300 py-3 text-sm font-bold text-slate-600">+ {{ __('pointly.onboarding.add_kid') }}</button>

            <div class="flex gap-3">
                <button wire:click="previousStep" class="flex-1 rounded-full border border-slate-300 py-3 text-sm font-bold">{{ __('pointly.common.cancel') }}</button>
                <button wire:click="nextStep" class="flex-1 rounded-full bg-slate-950 py-3 text-sm font-black text-white">{{ __('pointly.onboarding.continue') }}</button>
            </div>
        </div>
    @endif

    @if($step === 3)
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="mb-4 text-sm text-slate-600">{{ __('pointly.onboarding.step_tasks') }}</p>
            <div class="grid gap-2 sm:grid-cols-2">
                @foreach($starterTasks as $key => $task)
                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border p-3 {{ in_array($key, $selectedTasks) ? 'border-teal-500 bg-teal-50' : 'border-slate-200' }}">
                        <input type="checkbox" wire:model="selectedTasks" value="{{ $key }}" class="rounded border-slate-300 text-teal-600">
                        <span class="text-xl">{{ $task['emoji'] }}</span>
                        <span class="flex-1 text-sm font-semibold">{{ $task['name'] }}</span>
                        <span class="text-xs font-bold text-teal-700">{{ $task['points'] }} pts</span>
                    </label>
                @endforeach
            </div>
            @error('selectedTasks') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror

            <div class="mt-6 flex gap-3">
                <button wire:click="previousStep" class="flex-1 rounded-full border border-slate-300 py-3 text-sm font-bold">{{ __('pointly.common.cancel') }}</button>
                <button wire:click="complete" class="flex-1 rounded-full bg-teal-600 py-3 text-sm font-black text-white">{{ __('pointly.onboarding.finish') }}</button>
            </div>
        </div>
    @endif
</div>
