<?php

namespace App\Http\Controllers\Api;

use App\Models\Household;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Resolve the authenticated parent's household for protected endpoints.
 *
 * The Livewire layer resolves this via auth()->user()->household(); the same
 * relationship is available under the JWT guard.
 */
trait ResolvesHousehold
{
    protected function user(Request $request): User
    {
        return $request->user();
    }

    protected function household(Request $request): Household
    {
        $household = $request->user()->household();

        if (! $household) {
            throw new NotFoundHttpException(__('pointly.errors.no_household'));
        }

        return $household;
    }
}
