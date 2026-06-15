<?php

namespace Tests\Feature;

use App\Enums\HouseholdRole;
use App\Enums\LocalPaymentMethod;
use App\Models\Household;
use App\Models\HouseholdMember;
use App\Models\LocalPaymentMethodConfig;
use App\Models\User;
use App\Services\LocalPaymentService;
use Database\Seeders\LocalPaymentMethodConfigSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Wave\Plan;

function seedLocalPaymentMethods(): void
{
    (new LocalPaymentMethodConfigSeeder())->run();

    LocalPaymentMethodConfig::where('slug', LocalPaymentMethod::D17)->update([
        'enabled' => true,
        'settings' => array_merge(
            LocalPaymentMethodConfig::where('slug', LocalPaymentMethod::D17)->first()->settings ?? [],
            ['d17_number' => '+21620123456'],
        ),
    ]);
}

function createTunisiaProPlan(): Plan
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
            'currency' => 'TND',
        ],
    );
}

test('owner can submit d17 payment with proof', function () {
    Storage::fake('local');
    seedLocalPaymentMethods();
    $plan = createTunisiaProPlan();

    $user = User::factory()->create();
    $household = Household::create(['name' => 'Test', 'owner_user_id' => $user->id, 'onboarding_completed' => true]);
    HouseholdMember::create(['household_id' => $household->id, 'user_id' => $user->id, 'role' => HouseholdRole::Owner]);

    $order = app(LocalPaymentService::class)->submit(
        $user,
        $household,
        $plan,
        'month',
        LocalPaymentMethod::D17,
        'D17-REF-12345',
        UploadedFile::fake()->image('proof.jpg'),
        'Paiement effectué',
    );

    expect($order->amount_tnd)->toBe('15.000')
        ->and($order->payment_method)->toBe(LocalPaymentMethod::D17)
        ->and($order->proof_path)->not->toBeNull();
});

test('admin approval activates pro subscription', function () {
    Storage::fake('local');
    seedLocalPaymentMethods();
    $plan = createTunisiaProPlan();

    $user = User::factory()->create();
    $admin = User::factory()->create();
    $household = Household::create(['name' => 'Test', 'owner_user_id' => $user->id, 'onboarding_completed' => true]);
    HouseholdMember::create(['household_id' => $household->id, 'user_id' => $user->id, 'role' => HouseholdRole::Owner]);

    $service = app(LocalPaymentService::class);
    $order = $service->submit(
        $user,
        $household,
        $plan,
        'month',
        LocalPaymentMethod::D17,
        'REF-999',
        UploadedFile::fake()->image('proof.jpg'),
    );

    $service->approve($order, $admin);

    expect($household->fresh()->isPro())->toBeTrue();
});

test('subscription page shows tunisia checkout', function () {
    seedLocalPaymentMethods();
    createTunisiaProPlan();

    $user = User::factory()->create();
    $household = Household::create(['name' => 'Test', 'owner_user_id' => $user->id, 'onboarding_completed' => true]);
    HouseholdMember::create(['household_id' => $household->id, 'user_id' => $user->id, 'role' => HouseholdRole::Owner]);

    $this->actingAs($user)
        ->get('/settings/subscription')
        ->assertOk()
        ->assertSee(__('pointly.payments.choose_plan'));
});
