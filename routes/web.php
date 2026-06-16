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

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Route;
use Wave\Facades\Wave;

// Wave routes
Wave::routes();

Route::get('/locale/{locale}', function (Request $request, string $locale) {
    if (! in_array($locale, ['fr', 'ar'], true)) {
        abort(404);
    }

    if (auth()->check()) {
        auth()->user()->update(['locale' => $locale]);
    }

    Cookie::queue('locale', $locale, 60 * 24 * 365);
    app()->setLocale($locale);

    return redirect()->back();
})->name('locale.switch');
