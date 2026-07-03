<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OnboardingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class OnboardingController extends Controller
{
    /**
     * Starter task catalog for the onboarding task-pick step.
     */
    public function starterTasks(): JsonResponse
    {
        return response()->json([
            'starter_tasks' => config('pointly.starter_tasks'),
            'default_selected_indexes' => [0, 1, 4, 6, 8],
        ]);
    }

    /**
     * Complete onboarding: create household, kids, selected tasks, and the
     * two default rewards. Mirrors OnboardingService::complete().
     *
     * `selected_task_indexes` are positions in config('pointly.starter_tasks').
     */
    public function complete(Request $request, OnboardingService $onboardingService): JsonResponse
    {
        $data = $request->validate([
            'household_name' => ['required', 'string', 'max:100'],
            'kids' => ['required', 'array', 'min:1', 'max:2'],
            'kids.*.name' => ['required', 'string', 'max:50'],
            'kids.*.avatar_emoji' => ['nullable', 'string', 'max:10'],
            'kids.*.age_group' => ['nullable', 'string', 'max:20'],
            'selected_task_indexes' => ['required', 'array', 'min:1', 'max:5'],
            'selected_task_indexes.*' => ['integer'],
            'referral_code' => ['nullable', 'string', 'max:32'],
        ]);

        $kids = collect($data['kids'])->map(fn ($kid) => [
            'name' => $kid['name'],
            'avatar_emoji' => $kid['avatar_emoji'] ?? '🧒',
            'age_group' => $kid['age_group'] ?? null,
        ])->all();

        try {
            $household = $onboardingService->complete(
                $request->user(),
                $data['household_name'],
                $kids,
                $data['selected_task_indexes'],
                $data['referral_code'] ?? null,
            );
        } catch (ValidationException $e) {
            throw $e;
        }

        return response()->json([
            'household_id' => $household->id,
            'onboarding_completed' => true,
        ], 201);
    }
}
