<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HouseholdTask;
use App\Models\Kid;
use App\Services\AnalyticsService;
use App\Services\ShortcutTokenService;
use App\Services\TaskLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ShortcutLogController extends Controller
{
    public function __invoke(
        Request $request,
        ShortcutTokenService $tokenService,
        TaskLogService $taskLogService,
        AnalyticsService $analytics,
    ): JsonResponse {
        $request->validate([
            'token' => 'required|string|min:32',
            'kid_id' => 'required|integer',
            'task_id' => 'required|integer',
        ]);

        $household = $tokenService->resolveHousehold($request->input('token'));

        if (! $household) {
            throw ValidationException::withMessages([
                'token' => [__('pointly.shortcuts.invalid_token')],
            ]);
        }

        $kid = Kid::where('household_id', $household->id)->whereNull('archived_at')->findOrFail($request->integer('kid_id'));
        $task = HouseholdTask::where('household_id', $household->id)->whereNull('archived_at')->findOrFail($request->integer('task_id'));

        $completion = $taskLogService->log($household, $kid, $task);

        $analytics->track('shortcut_task_logged', $household, null, $kid, [
            'task_id' => $task->id,
            'points' => $completion->points_earned,
        ]);

        return response()->json([
            'success' => true,
            'points_earned' => $completion->points_earned,
            'kid_balance' => $kid->fresh()->points_balance,
            'kid_name' => $kid->name,
            'task_name' => $task->name,
        ]);
    }
}
