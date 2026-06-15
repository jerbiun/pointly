<?php

namespace Tests\Feature;

use App\Enums\HouseholdRole;
use App\Models\Household;
use App\Models\HouseholdMember;
use App\Models\RewardCardProduct;
use App\Models\User;
use App\Services\RewardCardCodeService;
use App\Services\RewardCardOrderService;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;
use Wave\Plan;

function createProPlan(): Plan
{
    $role = Role::firstOrCreate(['name' => 'pro', 'guard_name' => 'web']);

    return Plan::updateOrCreate(
        ['name' => 'Pro'],
        [
            'description' => 'Pro plan',
            'features' => 'Pro',
            'monthly_price' => '15',
            'yearly_price' => '120',
            'monthly_price_id' => 'pro_monthly',
            'yearly_price_id' => 'pro_yearly',
            'active' => true,
            'role_id' => $role->id,
        ],
    );
}

test('owner can place reward card order with cod', function () {
    $user = User::factory()->create();
    $household = Household::create([
        'name' => 'Test',
        'owner_user_id' => $user->id,
        'onboarding_completed' => true,
    ]);
    HouseholdMember::create([
        'household_id' => $household->id,
        'user_id' => $user->id,
        'role' => HouseholdRole::Owner,
    ]);

    $product = RewardCardProduct::create([
        'title' => 'Carte Pro 1 mois',
        'description' => 'Livraison incluse',
        'price_tnd' => 35,
        'pro_duration_months' => 1,
        'active' => true,
        'sort_order' => 1,
    ]);

    $order = app(RewardCardOrderService::class)->placeOrder(
        $user,
        $household,
        [$product->id => 2],
        [
            'recipient_name' => 'Ali Ben',
            'phone' => '+21620123456',
            'governorate' => 'Tunis',
            'city' => 'La Marsa',
            'address_line' => '12 rue Example',
        ],
    );

    expect($order->total_tnd)->toBe('70.000')
        ->and($order->items)->toHaveCount(1)
        ->and($order->items->first()->quantity)->toBe(2);
});

test('activation code extends pro subscription for household owner', function () {
    createProPlan();

    $user = User::factory()->create();
    $household = Household::create([
        'name' => 'Test',
        'owner_user_id' => $user->id,
        'onboarding_completed' => true,
    ]);
    HouseholdMember::create([
        'household_id' => $household->id,
        'user_id' => $user->id,
        'role' => HouseholdRole::Owner,
    ]);

    $product = RewardCardProduct::create([
        'title' => 'Carte Pro 3 mois',
        'price_tnd' => 45,
        'pro_duration_months' => 3,
        'active' => true,
    ]);

    $orderService = app(RewardCardOrderService::class);
    $codeService = app(RewardCardCodeService::class);

    $order = $orderService->placeOrder(
        $user,
        $household,
        [$product->id => 1],
        [
            'recipient_name' => 'Ali',
            'phone' => '+21620123456',
            'governorate' => 'Tunis',
            'city' => 'Tunis',
            'address_line' => 'Adresse',
        ],
    );

    $plainCodes = $orderService->markDelivered($order, $codeService);
    $plain = array_values($plainCodes)[0];

    $codeService->activate($plain, $user);

    expect($household->fresh()->isPro())->toBeTrue();
});

test('reward cards page loads for household owner', function () {
    $user = User::factory()->create();
    $household = Household::create([
        'name' => 'Test',
        'owner_user_id' => $user->id,
        'onboarding_completed' => true,
    ]);
    HouseholdMember::create([
        'household_id' => $household->id,
        'user_id' => $user->id,
        'role' => HouseholdRole::Owner,
    ]);

    $this->actingAs($user)
        ->get('/settings/reward-cards')
        ->assertOk()
        ->assertSee(__('pointly.reward_cards.title'));
});

test('code cannot be activated for another household', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();

    $household = Household::create(['name' => 'A', 'owner_user_id' => $owner->id, 'onboarding_completed' => true]);
    $otherHousehold = Household::create(['name' => 'B', 'owner_user_id' => $other->id, 'onboarding_completed' => true]);

    HouseholdMember::create(['household_id' => $household->id, 'user_id' => $owner->id, 'role' => HouseholdRole::Owner]);
    HouseholdMember::create(['household_id' => $otherHousehold->id, 'user_id' => $other->id, 'role' => HouseholdRole::Owner]);

    $product = RewardCardProduct::create([
        'title' => 'Carte',
        'price_tnd' => 35,
        'pro_duration_months' => 1,
        'active' => true,
    ]);

    $orderService = app(RewardCardOrderService::class);
    $codeService = app(RewardCardCodeService::class);

    $order = $orderService->placeOrder($owner, $household, [$product->id => 1], [
        'recipient_name' => 'Ali',
        'phone' => '+21620123456',
        'governorate' => 'Tunis',
        'city' => 'Tunis',
        'address_line' => 'Adresse',
    ]);

    $plain = array_values($orderService->markDelivered($order, $codeService))[0];

    expect(fn () => $codeService->activate($plain, $other))
        ->toThrow(ValidationException::class);
});
