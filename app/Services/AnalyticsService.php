<?php

namespace App\Services;

use App\Models\AnalyticsEvent;
use App\Models\Household;
use App\Models\Kid;
use App\Models\User;
use Illuminate\Support\Collection;

class AnalyticsService
{
    public function track(
        string $eventName,
        ?Household $household = null,
        ?User $user = null,
        ?Kid $kid = null,
        array $payload = [],
    ): void {
        if (! config('pointly.analytics.enabled', true)) {
            return;
        }

        AnalyticsEvent::create([
            'household_id' => $household?->id,
            'user_id' => $user?->id,
            'kid_id' => $kid?->id,
            'event_name' => $eventName,
            'payload' => $payload ?: null,
            'created_at' => now(),
        ]);
    }

    public function advancedForHousehold(Household $household): array
    {
        $since = now()->subDays(30);

        $events = AnalyticsEvent::where('household_id', $household->id)
            ->where('created_at', '>=', $since)
            ->get();

        $byDay = $events->groupBy(fn ($e) => $e->created_at->format('Y-m-d'))
            ->map->count()
            ->sortKeys();

        $byEvent = $events->countBy('event_name')->sortDesc();

        $last7 = $events->where('created_at', '>=', now()->subDays(7))->count();
        $prev7 = $events->whereBetween('created_at', [now()->subDays(14), now()->subDays(7)])->count();

        $growth = $prev7 > 0 ? round((($last7 - $prev7) / $prev7) * 100) : ($last7 > 0 ? 100 : 0);

        return [
            'total_events' => $events->count(),
            'by_event' => $byEvent,
            'daily_counts' => $byDay,
            'week_growth_percent' => $growth,
            'top_events' => $byEvent->take(5),
        ];
    }

    public function eventTrend(Household $household, string $eventName, int $days = 14): Collection
    {
        return AnalyticsEvent::where('household_id', $household->id)
            ->where('event_name', $eventName)
            ->where('created_at', '>=', now()->subDays($days))
            ->selectRaw('DATE(created_at) as day, count(*) as total')
            ->groupBy('day')
            ->orderBy('day')
            ->pluck('total', 'day');
    }
}
