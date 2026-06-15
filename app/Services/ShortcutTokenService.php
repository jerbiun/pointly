<?php

namespace App\Services;

use App\Models\Household;
use App\Models\ShortcutToken;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ShortcutTokenService
{
    public function create(Household $household, User $user, ?string $label = null): array
    {
        if (! $household->isOwner($user)) {
            throw ValidationException::withMessages([
                'token' => [__('pointly.shortcuts.owner_only')],
            ]);
        }

        $plain = Str::random(48);

        $token = ShortcutToken::create([
            'household_id' => $household->id,
            'token_hash' => hash('sha256', $plain),
            'label' => $label ?? 'iOS Shortcut',
        ]);

        return ['token' => $token, 'plain' => $plain];
    }

    public function regenerate(Household $household, User $user): array
    {
        ShortcutToken::where('household_id', $household->id)
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now()]);

        return $this->create($household, $user);
    }

    public function resolveHousehold(string $plainToken): ?Household
    {
        $hash = hash('sha256', $plainToken);

        $record = ShortcutToken::where('token_hash', $hash)
            ->whereNull('revoked_at')
            ->first();

        return $record?->household;
    }

    public function activeToken(Household $household): ?ShortcutToken
    {
        return ShortcutToken::where('household_id', $household->id)
            ->whereNull('revoked_at')
            ->latest()
            ->first();
    }
}
