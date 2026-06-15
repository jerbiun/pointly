<?php

namespace Tests\Feature;

use App\Enums\HouseholdRole;
use App\Models\Household;
use App\Models\HouseholdMember;
use App\Models\HouseholdTask;
use App\Models\Kid;
use App\Models\User;
use App\Services\CalendarFeedService;
use App\Services\ShortcutTokenService;

test('shortcut api logs task with valid token', function () {
    $user = User::factory()->create();
    $household = Household::create([
        'name' => 'Test',
        'owner_user_id' => $user->id,
        'onboarding_completed' => true,
        'bonus_chore_enabled' => false,
    ]);
    HouseholdMember::create(['household_id' => $household->id, 'user_id' => $user->id, 'role' => HouseholdRole::Owner]);
    $kid = Kid::create(['household_id' => $household->id, 'name' => 'Kid']);
    $task = HouseholdTask::create(['household_id' => $household->id, 'name' => 'Task', 'points' => 5]);

    $result = app(ShortcutTokenService::class)->create($household, $user);

    $this->postJson('/api/log', [
        'token' => $result['plain'],
        'kid_id' => $kid->id,
        'task_id' => $task->id,
    ])->assertOk()
        ->assertJson(['success' => true, 'points_earned' => 5]);

    expect($kid->fresh()->points_balance)->toBe(5);
});

test('calendar feed returns ics for household token', function () {
    $user = User::factory()->create();
    $household = Household::create(['name' => 'Test', 'owner_user_id' => $user->id]);
    HouseholdTask::create(['household_id' => $household->id, 'name' => 'Task', 'points' => 5]);

    $token = app(CalendarFeedService::class)->ensureToken($household);

    $this->get('/api/calendar/'.$token.'.ics')
        ->assertOk()
        ->assertHeader('content-type', 'text/calendar; charset=utf-8');
});

test('privacy and terms pages are accessible', function () {
    $this->get('/privacy')->assertOk()->assertSee(__('pointly.legal.privacy_title'));
    $this->get('/terms')->assertOk()->assertSee(__('pointly.legal.terms_title'));
});

test('shortcuts settings page loads', function () {
    $user = User::factory()->create();
    $household = Household::create(['name' => 'Test', 'owner_user_id' => $user->id, 'onboarding_completed' => true]);
    HouseholdMember::create(['household_id' => $household->id, 'user_id' => $user->id, 'role' => HouseholdRole::Owner]);

    $this->actingAs($user)
        ->get('/settings/shortcuts')
        ->assertOk()
        ->assertSee(__('pointly.shortcuts.title'));
});
