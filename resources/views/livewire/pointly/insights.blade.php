<div>
    <x-app.heading :title="__('pointly.insights.title')" :description="__('pointly.insights.description')" :border="false" />

    @if(!$data['has_data'])
        <div class="rounded-2xl border border-dashed border-slate-300 p-12 text-center">
            <p class="text-5xl">📊</p>
            <p class="mt-4 font-bold text-slate-700">{{ __('pointly.insights.empty') }}</p>
        </div>
    @else
        <div class="mb-4 inline-flex rounded-full bg-teal-50 px-4 py-2 text-sm font-bold text-teal-800">
            {{ __('pointly.insights.trend.' . $data['trend']) }}
        </div>

        <div class="mb-6 grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-xs font-black uppercase tracking-wider text-slate-400">{{ __('pointly.insights.total_tasks') }}</p>
                <p class="mt-2 text-4xl font-black text-slate-950">{{ $data['total_tasks'] }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-xs font-black uppercase tracking-wider text-slate-400">{{ __('pointly.insights.total_points') }}</p>
                <p class="mt-2 text-4xl font-black text-teal-700">{{ $data['total_points'] }}</p>
            </div>
        </div>

        <div class="mb-8 rounded-2xl border border-slate-200 bg-white p-6">
            <h2 class="mb-4 text-sm font-black uppercase tracking-wider text-slate-400">{{ __('pointly.insights.weekly_chart') }}</h2>
            <div class="flex items-end justify-between gap-2" style="height: 180px">
                @foreach($data['chart'] as $day)
                    <div class="flex flex-1 flex-col items-center gap-2">
                        <div class="flex w-full flex-col justify-end" style="height: 140px">
                            @foreach($day['by_kid'] as $kidData)
                                @if($kidData['count'] > 0)
                                    <div
                                        class="w-full rounded-t {{ $day['is_today'] ? 'bg-teal-500' : 'bg-teal-300' }}"
                                        style="height: {{ ($kidData['count'] / $data['max_chart_value']) * 100 }}%"
                                        title="{{ $kidData['kid']->name }}: {{ $kidData['count'] }}"
                                    ></div>
                                @endif
                            @endforeach
                        </div>
                        <span class="text-xs font-bold {{ $day['is_today'] ? 'text-teal-700' : 'text-slate-400' }}">{{ $day['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mb-8 grid gap-4 sm:grid-cols-2">
            @foreach($data['kid_summaries'] as $summary)
                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="flex items-center gap-3">
                        <span class="text-3xl">{{ $summary['kid']->avatar_emoji }}</span>
                        <p class="font-black text-slate-950">{{ $summary['kid']->name }}</p>
                    </div>
                    <div class="mt-4 grid grid-cols-3 gap-2 text-center text-sm">
                        <div>
                            <p class="font-black text-slate-950">{{ $summary['tasks_completed'] }}</p>
                            <p class="text-xs text-slate-500">{{ __('pointly.insights.tasks') }}</p>
                        </div>
                        <div>
                            <p class="font-black text-teal-700">{{ $summary['points_earned'] }}</p>
                            <p class="text-xs text-slate-500">{{ __('pointly.insights.points') }}</p>
                        </div>
                        <div>
                            <p class="font-black text-amber-600">{{ $summary['current_streak'] }}</p>
                            <p class="text-xs text-slate-500">{{ __('pointly.kid.streak') }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($data['top_tasks']->isNotEmpty())
            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="mb-4 text-sm font-black uppercase tracking-wider text-slate-400">{{ __('pointly.insights.top_tasks') }}</h2>
                <div class="space-y-3">
                    @foreach($data['top_tasks'] as $item)
                        <div class="flex items-center justify-between">
                            <span class="font-semibold">{{ $item['task']->emoji }} {{ $item['task']->name }}</span>
                            <span class="text-sm font-bold text-slate-500">{{ $item['count'] }}×</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($advanced['total_events'] > 0)
            <div class="mt-8 rounded-2xl border border-slate-200 bg-white p-6">
                <h2 class="mb-4 text-sm font-black uppercase tracking-wider text-slate-400">{{ __('pointly.analytics.advanced_title') }}</h2>
                <p class="text-sm text-slate-600">{{ __('pointly.analytics.week_growth', ['percent' => $advanced['week_growth_percent']]) }}</p>
                <div class="mt-4 space-y-2">
                    @foreach($advanced['top_events'] as $event => $count)
                        <div class="flex justify-between text-sm">
                            <span class="font-semibold">{{ $event }}</span>
                            <span class="text-slate-500">{{ $count }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endif
</div>
