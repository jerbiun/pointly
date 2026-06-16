<div class="flex h-full flex-col bg-[#fbf5ea] p-3.5 text-[#2a2622]">
    <div class="mb-2.5 flex items-center gap-2.5 rounded-[20px] border-2 border-[#d4882a] bg-white px-3.5 py-2.5">
        <span class="shrink-0 text-2xl leading-none">🦁</span>
        <span class="font-display flex-1 text-base font-bold">Yasmine</span>
        <span class="text-xs font-bold text-[#f5a623]">171 {{ __('pointly.marketing.demo.points_unit') }}</span>
        <span class="ml-1 text-[10px] font-semibold text-[#9a8e7b]">{{ __('pointly.marketing.demo.log.change') }} ›</span>
    </div>

    <div class="mb-3 rounded-[14px] border border-[rgba(245,166,35,0.4)] bg-[#fff8ec] px-3 py-2 text-center">
        <div class="text-xs font-extrabold text-[#f5a623]">🎲 {{ __('pointly.marketing.demo.log.doubler_title') }}</div>
        <div class="mt-0.5 text-[10px] font-medium text-[#2a2622]/55">{{ __('pointly.marketing.demo.log.doubler_subtitle') }}</div>
    </div>

    <div class="mb-2 text-[10px] font-bold uppercase tracking-widest text-[#9a8e7b]">{{ __('pointly.marketing.demo.log.pick_task') }}</div>

    <div class="flex flex-1 flex-col gap-1.5 overflow-hidden">
        @foreach([
            ['e' => '🪥', 't' => 'Brosser les dents', 'p' => 2],
            ['e' => '🏃', 't' => 'Matin rapide', 'p' => 2, 'lucky' => true],
            ['e' => '🍽️', 't' => 'Mettre la table', 'p' => 5],
            ['e' => '📚', 't' => 'Lecture', 'p' => 25],
        ] as $task)
            <div class="flex items-center gap-2 rounded-[18px] border-2 bg-white px-3 py-2.5 {{ ($task['lucky'] ?? false) ? 'border-[#f5a623]' : 'border-[#e8dfc8]' }}">
                <span class="w-[26px] shrink-0 text-center text-xl leading-none">{{ $task['e'] }}</span>
                <span class="flex-1 truncate text-[13px] font-bold">{{ $task['t'] }}</span>
                @if($task['lucky'] ?? false)
                    <span class="shrink-0 rounded-full bg-[#f5a623] px-1.5 py-0.5 text-[8px] font-black text-[#2a2622]">🎲 2×</span>
                @endif
                <span class="shrink-0 text-[13px] font-black text-[#f5a623]">+{{ $task['p'] }}</span>
            </div>
        @endforeach
    </div>
</div>
