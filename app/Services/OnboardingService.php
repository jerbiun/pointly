<?php

namespace App\Services;

use App\Models\Household;
use App\Models\HouseholdTask;
use App\Models\Kid;
use App\Models\Reward;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OnboardingService
{
    public function __construct(
        private HouseholdService $householdService,
    ) {}

    public function complete(
        User $user,
        string $householdName,
        array $kids,
        array $selectedTaskKeys,
        ?string $referralCode = null,
    ): Household {
        return DB::transaction(function () use ($user, $householdName, $kids, $selectedTaskKeys, $referralCode) {
            $household = $this->householdService->createForUser($user, $householdName, $referralCode);

            foreach ($kids as $kidData) {
                if (empty($kidData['name'])) {
                    continue;
                }

                if (! $household->canAdd('kids')) {
                    throw ValidationException::withMessages([
                        'kids' => [__('pointly.errors.limit_reached')],
                    ]);
                }

                Kid::create([
                    'household_id' => $household->id,
                    'name' => $kidData['name'],
                    'avatar_emoji' => $kidData['avatar_emoji'] ?? '🧒',
                    'age_group' => $kidData['age_group'] ?? null,
                ]);
            }

            $starterTasks = config('pointly.starter_tasks');

            foreach ($selectedTaskKeys as $index => $key) {
                if (! isset($starterTasks[$key])) {
                    continue;
                }

                if (! $household->canAdd('tasks')) {
                    throw ValidationException::withMessages([
                        'tasks' => [__('pointly.errors.limit_reached')],
                    ]);
                }

                $task = $starterTasks[$key];

                HouseholdTask::create([
                    'household_id' => $household->id,
                    'name' => $task['name'],
                    'emoji' => $task['emoji'],
                    'points' => $task['points'],
                    'sort_order' => $index,
                ]);
            }

            Reward::create([
                'household_id' => $household->id,
                'name' => '30 minutes d\'écran',
                'emoji' => '📱',
                'point_cost' => 30,
            ]);

            Reward::create([
                'household_id' => $household->id,
                'name' => 'Choisir le dîner',
                'emoji' => '🍕',
                'point_cost' => 50,
            ]);

            $household->update(['onboarding_completed' => true]);

            app(AnalyticsService::class)->track('onboarding_completed', $household->fresh(), $user);

            return $household->fresh();
        });
    }
}
