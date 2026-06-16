<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use Wave\Facades\Wave;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cookie;

// Wave routes
Wave::routes();

Route::get('/lang/{locale}', function ($locale) {
    if (! in_array($locale, ['fr', 'ar'], true)) {
        $locale = 'ar';
    }
    Cookie::queue('locale', $locale, 60 * 24 * 365);
    if (auth()->check()) {
        auth()->user()->update(['locale' => $locale]);
    }
    return redirect()->back();
})->name('locale.switch');
