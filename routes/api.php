<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BillingController;
use App\Http\Controllers\Api\CalendarFeedController;
use App\Http\Controllers\Api\CompletionController;
use App\Http\Controllers\Api\HouseholdController;
use App\Http\Controllers\Api\InsightsController;
use App\Http\Controllers\Api\InviteController;
use App\Http\Controllers\Api\KidAccessController;
use App\Http\Controllers\Api\KidController;
use App\Http\Controllers\Api\OnboardingController;
use App\Http\Controllers\Api\RedemptionController;
use App\Http\Controllers\Api\ReferralController;
use App\Http\Controllers\Api\RewardController;
use App\Http\Controllers\Api\ShortcutLogController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;
use Wave\Facades\Wave;

/*
|--------------------------------------------------------------------------
| API Routes - Version 1
|--------------------------------------------------------------------------
|
| Mobile API endpoints for Pointly Famille app.
| Authentication: JWT Bearer tokens
| Rate limiting: Applied per endpoint group
|
*/

// Legacy routes (keep for backwards compatibility)
Route::post('/log', ShortcutLogController::class)
    ->middleware('throttle:30,1')
    ->name('api.shortcut.log');

Route::get('/calendar/{token}.ics', CalendarFeedController::class)
    ->name('api.calendar.feed');

// V1 API Routes
Route::prefix('v1')->group(function () {

    // Authentication (public)
    Route::prefix('auth')->middleware('throttle:10,1')->group(function () {
        Route::post('/register', [AuthController::class, 'register'])->name('api.v1.auth.register');
        Route::post('/login', [AuthController::class, 'login'])->name('api.v1.auth.login');
        Route::post('/refresh', [AuthController::class, 'refresh'])->name('api.v1.auth.refresh');
        Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('api.v1.auth.forgot-password');

        // Authenticated auth endpoints
        Route::middleware('auth:api')->group(function () {
            Route::post('/logout', [AuthController::class, 'logout'])->name('api.v1.auth.logout');
            Route::get('/me', [AuthController::class, 'me'])->name('api.v1.auth.me');
        });
    });

    // Kid Access (token-based, no authentication required)
    Route::prefix('kid')->middleware('throttle:60,1')->group(function () {
        Route::get('/{token}', [KidAccessController::class, 'show'])->name('api.v1.kid.show');
        Route::get('/{token}/rewards', [KidAccessController::class, 'rewards'])->name('api.v1.kid.rewards');
        Route::post('/{token}/redeem', [KidAccessController::class, 'redeem'])->name('api.v1.kid.redeem');
        Route::get('/{token}/history', [KidAccessController::class, 'history'])->name('api.v1.kid.history');
    });

    // Protected Parent Routes (JWT required)
    Route::middleware(['auth:api', 'throttle:120,1'])->group(function () {

        // Onboarding
        Route::get('/onboarding/starter-tasks', [OnboardingController::class, 'starterTasks'])->name('api.v1.onboarding.starter-tasks');
        Route::post('/onboarding/complete', [OnboardingController::class, 'complete'])->name('api.v1.onboarding.complete');

        // Household
        Route::get('/household', [HouseholdController::class, 'show'])->name('api.v1.household.show');
        Route::patch('/household', [HouseholdController::class, 'update'])->name('api.v1.household.update');
        Route::delete('/household', [HouseholdController::class, 'destroy'])->name('api.v1.household.destroy');

        // Kids Management
        Route::get('/kids', [KidController::class, 'index'])->name('api.v1.kids.index');
        Route::post('/kids', [KidController::class, 'store'])->name('api.v1.kids.store');
        Route::put('/kids/{kid}', [KidController::class, 'update'])->name('api.v1.kids.update');
        Route::delete('/kids/{kid}', [KidController::class, 'destroy'])->name('api.v1.kids.destroy');
        Route::post('/kids/{kid}/regenerate-link', [KidController::class, 'regenerateLink'])
            ->name('api.v1.kids.regenerate-link');

        // Tasks Management
        Route::apiResource('tasks', TaskController::class);
        Route::post('/tasks/{task}/archive', [TaskController::class, 'archive'])
            ->name('api.v1.tasks.archive');
        Route::post('/tasks/{task}/restore', [TaskController::class, 'restore'])
            ->name('api.v1.tasks.restore');
        Route::post('/tasks/{task}/assignments', [TaskController::class, 'assignments'])
            ->name('api.v1.tasks.assignments');
        Route::post('/tasks/{task}/pin-doubler', [TaskController::class, 'pinDoubler'])
            ->name('api.v1.tasks.pin-doubler');

        // Rewards Management
        Route::apiResource('rewards', RewardController::class);
        Route::post('/rewards/{reward}/archive', [RewardController::class, 'archive'])
            ->name('api.v1.rewards.archive');
        Route::post('/rewards/{reward}/restore', [RewardController::class, 'restore'])
            ->name('api.v1.rewards.restore');
        Route::post('/rewards/quick-start/{index}', [RewardController::class, 'quickStart'])
            ->name('api.v1.rewards.quick-start');

        // Completions (Task Logging)
        Route::get('/completions', [CompletionController::class, 'index'])->name('api.v1.completions.index');
        Route::post('/completions', [CompletionController::class, 'store'])->name('api.v1.completions.store');
        Route::delete('/completions/{completion}', [CompletionController::class, 'destroy'])
            ->name('api.v1.completions.destroy');

        // Redemptions (Reward Claims)
        Route::get('/redemptions', [RedemptionController::class, 'index'])->name('api.v1.redemptions.index');
        Route::post('/redemptions', [RedemptionController::class, 'store'])->name('api.v1.redemptions.store');
        Route::delete('/redemptions/{redemption}', [RedemptionController::class, 'destroy'])
            ->name('api.v1.redemptions.destroy');

        // Insights & Analytics
        Route::get('/insights/weekly', [InsightsController::class, 'weekly'])->name('api.v1.insights.weekly');
        Route::get('/insights/dashboard', [InsightsController::class, 'dashboard'])->name('api.v1.insights.dashboard');

        // Invites
        Route::get('/invites', [InviteController::class, 'index'])->name('api.v1.invites.index');
        Route::post('/invites', [InviteController::class, 'store'])->name('api.v1.invites.store');
        Route::delete('/invites/{id}', [InviteController::class, 'cancel'])->name('api.v1.invites.cancel');
        Route::get('/invites/{token}', [InviteController::class, 'show'])->name('api.v1.invites.show');
        Route::post('/invites/{token}/accept', [InviteController::class, 'accept'])->name('api.v1.invites.accept');

        // Referrals
        Route::get('/referrals', [ReferralController::class, 'index'])->name('api.v1.referrals.index');
        Route::patch('/referrals/page-name', [ReferralController::class, 'updatePageName'])->name('api.v1.referrals.update-page-name');

        // Billing
        Route::get('/billing', [BillingController::class, 'index'])->name('api.v1.billing.index');
        Route::post('/billing/request-upgrade', [BillingController::class, 'requestUpgrade'])->name('api.v1.billing.request-upgrade');

        // Dashboard aggregate (convenience — same data as insights/dashboard but for dashboard render)
        Route::get('/dashboard', [InsightsController::class, 'dashboard'])->name('api.v1.dashboard');
    });
});

Wave::api();
