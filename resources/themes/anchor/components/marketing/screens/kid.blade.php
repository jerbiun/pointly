<div class="flex h-full flex-col bg-[#fbf5ea] text-[#2a2622]">
    <div class="border-b-2 border-[#f5a623] bg-[#fff8ee] px-4 py-4 text-center">
        <div class="mb-1 text-[2rem] leading-none">🦁</div>
        <div class="font-display text-sm font-bold">Yasmine</div>
        <div class="mt-1 flex items-baseline justify-center gap-1">
            <span class="font-display text-4xl font-bold leading-none tracking-tight text-[#f5a623]">171</span>
            <span class="text-[11px] font-black uppercase tracking-widest text-[#f5a623]/70">{{ __('pointly.marketing.demo.points_unit') }}</span>
        </div>
        <div class="mt-1 text-[11px] font-semibold text-[#9a8e7b]">🔥 {{ __('pointly.marketing.demo.kid.streak') }}</div>
    </div>

    <div class="flex flex-1 flex-col gap-2 overflow-hidden p-3">
        @foreach([
            ['e' => '📺', 'name' => 'Temps ecran', 'pts' => 40],
            ['e' => '🌮', 'name' => 'Choisir le diner', 'pts' => 50],
            ['e' => '🎮', 'name' => 'Mario Kart', 'pts' => 80],
        ] as $reward)
            <div class="flex items-center gap-2.5 rounded-2xl border-2 border-[#f5a623] bg-[rgba(245,166,35,0.12)] px-3 py-2.5">
                <span class="shrink-0 text-xl leading-none">{{ $reward['e'] }}</span>
                <div class="min-w-0 flex-1">
                    <div class="truncate text-[13px] font-extrabold leading-tight">{{ $reward['name'] }}</div>
                    <div class="text-[10px] font-semibold text-[#9a8e7b]">{{ $reward['pts'] }} {{ __('pointly.marketing.demo.points_unit') }}</div>
                </div>
                <div class="shrink-0 rounded-[10px] bg-[#f5a623] px-2.5 py-1.5 text-[10px] font-black text-[#2a2622]">{{ __('pointly.marketing.demo.kid.claim') }} 🎉</div>
            </div>
        @endforeach

        <div class="rounded-2xl border border-[#ece3d2] bg-white p-3">
            <div class="mb-2 flex items-center gap-2.5">
                <span class="shrink-0 text-xl leading-none">🍕</span>
                <div class="min-w-0 flex-1">
                    <div class="text-[13px] font-extrabold leading-tight">Sortie restaurant</div>
                    <div class="text-[10px] font-semibold text-[#9a8e7b]">{{ __('pointly.marketing.demo.kid.remaining') }}</div>
                </div>
            </div>
            <div class="h-2 overflow-hidden rounded bg-[#f5efe3]">
                <div class="h-full w-[68%] rounded bg-[#f5a623]"></div>
            </div>
        </div>
    </div>
</div>
