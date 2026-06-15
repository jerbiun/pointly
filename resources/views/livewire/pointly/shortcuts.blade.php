<div>
    <x-app.heading :title="__('pointly.shortcuts.title')" :description="__('pointly.shortcuts.description')" :border="false" />

    <div class="space-y-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6">
            <h2 class="text-sm font-black uppercase tracking-wider text-slate-400">{{ __('pointly.shortcuts.siri_title') }}</h2>
            <p class="mt-2 text-sm text-slate-600">{{ __('pointly.shortcuts.siri_help') }}</p>

            @if($plainToken)
                <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4">
                    <p class="text-xs font-bold text-amber-900">{{ __('pointly.shortcuts.copy_once') }}</p>
                    <code class="mt-2 block break-all text-sm">{{ $plainToken }}</code>
                </div>
            @elseif($hasToken)
                <p class="mt-3 text-sm text-teal-700">{{ __('pointly.shortcuts.token_active') }}</p>
            @endif

            @if($isOwner)
                <button wire:click="generateToken" class="mt-4 rounded-full bg-slate-950 px-5 py-2 text-sm font-black text-white">
                    {{ $hasToken ? __('pointly.shortcuts.regenerate') : __('pointly.shortcuts.generate') }}
                </button>
            @endif

            <div class="mt-6 border-t pt-4">
                <p class="text-xs font-bold text-slate-500">POST {{ $apiUrl }}</p>
                <pre class="mt-2 overflow-x-auto rounded-lg bg-slate-900 p-4 text-xs text-slate-100">{
  "token": "YOUR_TOKEN",
  "kid_id": {{ $kids->first()?->id ?? 1 }},
  "task_id": {{ $tasks->first()?->id ?? 1 }}
}</pre>
            </div>

            @if($kids->isNotEmpty() && $tasks->isNotEmpty())
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-bold text-slate-500">{{ __('pointly.nav.kids') }}</p>
                        @foreach($kids as $kid)
                            <p class="text-sm">{{ $kid->id }} — {{ $kid->avatar_emoji }} {{ $kid->name }}</p>
                        @endforeach
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500">{{ __('pointly.nav.tasks') }}</p>
                        @foreach($tasks as $task)
                            <p class="text-sm">{{ $task->id }} — {{ $task->emoji }} {{ $task->name }}</p>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6">
            <h2 class="text-sm font-black uppercase tracking-wider text-slate-400">{{ __('pointly.whatsapp.title') }}</h2>
            <p class="mt-2 text-sm text-slate-600">{{ __('pointly.whatsapp.description') }}</p>
            <div class="mt-4 space-y-3">
                <input wire:model="whatsappNumber" type="text" placeholder="+216..." class="w-full rounded-xl border border-slate-300 px-4 py-3">
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" wire:model="whatsappNotifications"> {{ __('pointly.whatsapp.enable') }}
                </label>
                <button wire:click="saveWhatsApp" class="rounded-full bg-teal-600 px-5 py-2 text-sm font-black text-white">{{ __('pointly.settings.save') }}</button>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6">
            <h2 class="text-sm font-black uppercase tracking-wider text-slate-400">{{ __('pointly.calendar.title') }}</h2>
            <p class="mt-2 text-sm text-slate-600">{{ __('pointly.calendar.description') }}</p>
            @if($calendarUrl)
                <input type="text" readonly value="{{ $calendarUrl }}" class="mt-4 w-full rounded-lg border border-slate-200 px-3 py-2 text-xs">
            @endif
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6">
            <h2 class="text-sm font-black uppercase tracking-wider text-slate-400">{{ __('pointly.native.title') }}</h2>
            <p class="mt-2 text-sm text-slate-600">{{ __('pointly.native.description') }}</p>
            <p class="mt-2 text-xs text-slate-500">{{ config('pointly.native.bundle_id') }}</p>
        </div>
    </div>
</div>
