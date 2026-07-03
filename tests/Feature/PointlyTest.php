<?php

namespace Tests\Feature;

use App\Enums\HouseholdRole;
use App\Models\Completion;
use App\Models\Household;
use App\Models\HouseholdMember;
use App\Models\HouseholdTask;
use App\Models\Kid;
use App\Models\Referral;
use App\Models\Reward;
use App\Models\User;
use App\Services\HouseholdService;
use App\Services\InviteService;
use App\Services\OnboardingService;
use App\Services\RewardClaimService;
use App\Services\TaskLogService;
use Illuminate\Validation\ValidationException;

test('onboarding creates household with kids tasks and rewards', function () {
    $user = User::factory()->create();

    $household = app(OnboardingService::class)->complete(
        $user,
        'Famille Test',
        [['name' => 'Yasmine', 'avatar_emoji' => '📚', 'age_group' => '5-8']],
        [0, 1],
    );

    expect($household->onboarding_completed)->toBeTrue()
        ->and($household->activeKids()->count())->toBe(1)
        ->and($household->activeTasks()->count())->toBe(2)
        ->and($household->activeRewards()->count())->toBe(2);
});

test('parent can log task and kid earns points', function () {
    $user = User::factory()->create();
    $household = Household::create(['name' => 'Test', 'owner_user_id' => $user->id, 'onboarding_completed' => true]);
    HouseholdMember::create(['household_id' => $household->id, 'user_id' => $user->id, 'role' => HouseholdRole::Owner]);
    $kid = Kid::create(['household_id' => $household->id, 'name' => 'Kid']);
    $task = HouseholdTask::create(['household_id' => $household->id, 'name' => 'Test task', 'points' => 10]);

    $completion = app(TaskLogService::class)->log($household, $kid, $task, $user);

    expect($completion->points_earned)->toBe(10)
        ->and($kid->fresh()->points_balance)->toBe(10);
});

test('kid can claim reward when enough points', function () {
    $user = User::factory()->create();
    $household = Household::create(['name' => 'Test', 'owner_user_id' => $user->id, 'onboarding_completed' => true]);
    $kid = Kid::create(['household_id' => $household->id, 'name' => 'Kid', 'points_balance' => 50]);
    $reward = Reward::create(['household_id' => $household->id, 'name' => 'Screen time', 'point_cost' => 30]);

    app(RewardClaimService::class)->claim($kid, $reward);

    expect($kid->fresh()->points_balance)->toBe(20);
});

test('insights page loads for household member', function () {
    $user = User::factory()->create();
    $household = Household::create(['name' => 'Test', 'owner_user_id' => $user->id, 'onboarding_completed' => true]);
    HouseholdMember::create(['household_id' => $household->id, 'user_id' => $user->id, 'role' => HouseholdRole::Owner]);

    $this->actingAs($user)
        ->get('/insights')
        ->assertOk()
        ->assertSee(__('pointly.insights.title'));
});

test('owner can invite co-parent', function () {
    $user = User::factory()->create();
    $household = Household::create(['name' => 'Test', 'owner_user_id' => $user->id, 'onboarding_completed' => true]);
    HouseholdMember::create(['household_id' => $household->id, 'user_id' => $user->id, 'role' => HouseholdRole::Owner]);

    $invite = app(InviteService::class)->create($household, 'coparent@example.com', $user);

    expect($invite->email)->toBe('coparent@example.com')
        ->and($invite->isValid())->toBeTrue();
});

test('referral stays pending until referee qualifies then credits both households', function () {
    $referrerUser = User::factory()->create();
    $referrer = Household::create(['name' => 'Referrer', 'owner_user_id' => $referrerUser->id]);
    HouseholdMember::create(['household_id' => $referrer->id, 'user_id' => $referrerUser->id, 'role' => HouseholdRole::Owner]);

    $refereeUser = User::factory()->create();
    app(OnboardingService::class)->complete(
        $refereeUser,
        'Referee Family',
        [['name' => 'Kid', 'avatar_emoji' => '🧒', 'age_group' => '5-8']],
        [0],
        $referrer->referral_code,
    );

    $referral = Referral::where('referrer_household_id', $referrer->id)->first();
    expect($referral)->not->toBeNull()
        ->and($referral->status)->toBe('pending');

    $refereeHousehold = $refereeUser->fresh()->household();
    $kid = $refereeHousehold->activeKids()->first();
    $kid->update(['points_balance' => 500]);

    $rewardA = Reward::create(['household_id' => $refereeHousehold->id, 'name' => 'A', 'point_cost' => 10]);
    $rewardB = Reward::create(['household_id' => $refereeHousehold->id, 'name' => 'B', 'point_cost' => 10]);

    $claimService = app(RewardClaimService::class);

    \Illuminate\Support\Carbon::setTestNow(now()->subDays(2));
    $claimService->claim($kid, $rewardA);

    \Illuminate\Support\Carbon::setTestNow(now()->subDay());
    Completion::create([
        'household_id' => $refereeHousehold->id,
        'kid_id' => $kid->id,
        'household_task_id' => HouseholdTask::create(['household_id' => $refereeHousehold->id, 'name' => 'T', 'points' => 5])->id,
        'points_earned' => 5,
        'completed_at' => now(),
    ]);

    \Illuminate\Support\Carbon::setTestNow(now());
    $claimService->claim($kid->fresh(), $rewardB);

    $referral->refresh();
    expect($referral->status)->toBe('credited')
        ->and($referrerUser->fresh()->onTrial())->toBeTrue()
        ->and($refereeUser->fresh()->onTrial())->toBeTrue();

    \Illuminate\Support\Carbon::setTestNow();
});

test('owner can create invite link without email', function () {
    $user = User::factory()->create();
    $household = Household::create(['name' => 'Test', 'owner_user_id' => $user->id, 'onboarding_completed' => true]);
    HouseholdMember::create(['household_id' => $household->id, 'user_id' => $user->id, 'role' => HouseholdRole::Owner]);

    $invite = app(InviteService::class)->create($household, null, $user);

    expect($invite->email)->toBeNull()
        ->and($invite->isValid())->toBeTrue()
        ->and(app(InviteService::class)->inviteLink($invite))->toContain('/invite?token=');
});

test('kid view page is accessible with public token', function () {
    $user = User::factory()->create();
    $household = Household::create(['name' => 'Test', 'owner_user_id' => $user->id]);
    $kid = Kid::create(['household_id' => $household->id, 'name' => 'Kid']);

    $this->get('/kid?id='.$kid->public_token)
        ->assertOk()
        ->assertSee('Kid');
});

// ──────────────────────────────────────────────────────────────
// Free-plan limit enforcement tests
// ──────────────────────────────────────────────────────────────

test('free user cannot create a second household', function () {
    $user = User::factory()->create();

    app(HouseholdService::class)->createForUser($user, 'First Family');

    expect($user->ownsHousehold()->count())->toBe(1)
        ->and(Household::userCanCreateHousehold($user))->toBeFalse();

    expect(fn () => app(HouseholdService::class)->createForUser($user, 'Second Family'))
        ->toThrow(ValidationException::class);
});

test('onboarding rejects more than free limit of kids', function () {
    $user = User::factory()->create();

    $kids = [
        ['name' => 'Kid 1', 'avatar_emoji' => '🧒', 'age_group' => '5-8'],
        ['name' => 'Kid 2', 'avatar_emoji' => '🦁', 'age_group' => '5-8'],
        ['name' => 'Kid 3', 'avatar_emoji' => '🦊', 'age_group' => '5-8'],
    ];

    expect(fn () => app(OnboardingService::class)->complete($user, 'Big Family', $kids, [0]))
        ->toThrow(ValidationException::class);
});

test('onboarding rejects more than free limit of tasks', function () {
    $user = User::factory()->create();

    $taskIndexes = [0, 1, 2, 3, 4, 5]; // 6 tasks, limit is 5

    expect(fn () => app(OnboardingService::class)->complete(
        $user,
        'Busy Family',
        [['name' => 'Kid', 'avatar_emoji' => '🧒', 'age_group' => '5-8']],
        $taskIndexes,
    ))->toThrow(ValidationException::class);
});

test('canAdd returns false when free limit reached for kids', function () {
    $user = User::factory()->create();
    $household = Household::create(['name' => 'Test', 'owner_user_id' => $user->id, 'onboarding_completed' => true]);
    HouseholdMember::create(['household_id' => $household->id, 'user_id' => $user->id, 'role' => HouseholdRole::Owner]);

    Kid::create(['household_id' => $household->id, 'name' => 'Kid 1']);
    Kid::create(['household_id' => $household->id, 'name' => 'Kid 2']);

    expect($household->canAdd('kids'))->toBeFalse()
        ->and($household->limit('kids'))->toBe(2);
});

test('canAdd returns false when free limit reached for tasks', function () {
    $user = User::factory()->create();
    $household = Household::create(['name' => 'Test', 'owner_user_id' => $user->id, 'onboarding_completed' => true]);
    HouseholdMember::create(['household_id' => $household->id, 'user_id' => $user->id, 'role' => HouseholdRole::Owner]);

    for ($i = 0; $i < 5; $i++) {
        HouseholdTask::create(['household_id' => $household->id, 'name' => "Task {$i}", 'points' => 5]);
    }

    expect($household->canAdd('tasks'))->toBeFalse()
        ->and($household->limit('tasks'))->toBe(5);
});
