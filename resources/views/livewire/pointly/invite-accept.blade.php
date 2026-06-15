<div class="mx-auto max-w-lg text-center">
    @if($state === 'invalid')
        <div class="text-5xl">❌</div>
        <h1 class="mt-4 text-2xl font-black text-slate-950">{{ __('pointly.invites.invalid') }}</h1>
    @elseif($state === 'expired')
        <div class="text-5xl">⏰</div>
        <h1 class="mt-4 text-2xl font-black text-slate-950">{{ __('pointly.invites.expired') }}</h1>
    @elseif($state === 'accepted')
        <div class="text-5xl">✅</div>
        <h1 class="mt-4 text-2xl font-black text-slate-950">{{ __('pointly.invites.already_accepted') }}</h1>
        <p class="mt-2 text-slate-600">{{ $householdName }}</p>
    @elseif($state === 'valid')
        <div class="text-5xl">👨‍👩‍👧</div>
        <h1 class="mt-4 text-2xl font-black text-slate-950">{{ __('pointly.invites.title') }}</h1>
        <p class="mt-2 text-slate-600">{{ __('pointly.invites.join_household', ['name' => $householdName]) }}</p>

        @error('accept')
            <p class="mt-4 text-sm text-rose-600">{{ $message }}</p>
        @enderror

        @guest
            <div class="mt-8 flex flex-col gap-3">
                <a href="{{ route('login') }}?redirect={{ urlencode('/invite?token=' . $invite->token) }}" class="rounded-full bg-slate-950 py-3 text-sm font-black text-white">{{ __('pointly.invites.sign_in') }}</a>
                <a href="{{ route('register') }}?redirect={{ urlencode('/invite?token=' . $invite->token) }}" class="rounded-full border border-slate-300 py-3 text-sm font-bold">{{ __('pointly.invites.sign_up') }}</a>
            </div>
        @else
            <button wire:click="accept" class="mt-8 w-full rounded-full bg-teal-600 py-3 text-sm font-black text-white">{{ __('pointly.invites.accept') }}</button>
        @endguest
    @endif
</div>
