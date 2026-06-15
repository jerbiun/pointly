<?php

use App\Http\Controllers\Api\CalendarFeedController;
use App\Http\Controllers\Api\ShortcutLogController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Wave\Facades\Wave;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return auth()->user();
});

Route::post('/log', ShortcutLogController::class)
    ->middleware('throttle:30,1')
    ->name('api.shortcut.log');

Route::get('/calendar/{token}.ics', CalendarFeedController::class)
    ->name('api.calendar.feed');

Wave::api();
