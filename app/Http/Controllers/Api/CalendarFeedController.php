<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CalendarFeedService;
use Illuminate\Http\Response;

class CalendarFeedController extends Controller
{
    public function __invoke(string $token, CalendarFeedService $calendarFeedService): Response
    {
        $household = $calendarFeedService->resolveHousehold($token);

        if (! $household) {
            abort(404);
        }

        return response($calendarFeedService->toIcal($household), 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="pointly-tasks.ics"',
        ]);
    }
}
