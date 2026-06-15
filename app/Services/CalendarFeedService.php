<?php

namespace App\Services;

use App\Models\Household;
use Illuminate\Support\Str;

class CalendarFeedService
{
    public function ensureToken(Household $household): string
    {
        if ($household->calendar_token) {
            return $household->calendar_token;
        }

        do {
            $token = Str::random(48);
        } while (Household::where('calendar_token', $token)->exists());

        $household->update(['calendar_token' => $token]);

        return $token;
    }

    public function resolveHousehold(string $token): ?Household
    {
        return Household::where('calendar_token', $token)->first();
    }

    public function toIcal(Household $household): string
    {
        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Pointly Famille//FR',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'X-WR-CALNAME:'.$this->escape($household->name.' - Taches'),
        ];

        foreach ($household->activeTasks as $task) {
            $uid = 'pointly-task-'.$task->id.'@pointly.local';
            $lines[] = 'BEGIN:VEVENT';
            $lines[] = 'UID:'.$uid;
            $lines[] = 'SUMMARY:'.$this->escape($task->emoji.' '.$task->name.' ('.$task->points.' pts)');
            $lines[] = 'DTSTART;VALUE=DATE:'.now()->format('Ymd');
            $lines[] = 'RRULE:FREQ=DAILY';
            $lines[] = 'DESCRIPTION:'.($this->escape(__('pointly.calendar.task_description', ['points' => $task->points])));
            $lines[] = 'END:VEVENT';
        }

        $lines[] = 'END:VCALENDAR';

        return implode("\r\n", $lines);
    }

    private function escape(string $value): string
    {
        return str_replace(['\\', ',', ';', "\n"], ['\\\\', '\\,', '\\;', '\\n'], $value);
    }
}
