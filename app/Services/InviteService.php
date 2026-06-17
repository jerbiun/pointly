<?php

namespace App\Services;

use App\Enums\HouseholdRole;
use App\Models\Household;
use App\Models\HouseholdInvite;
use App\Models\HouseholdMember;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InviteService
{
    public function create(Household $household, ?string $email, User $invitedBy): HouseholdInvite
    {
        if (! $household->isOwner($invitedBy)) {
            throw ValidationException::withMessages([
                'email' => [__('pointly.invites.owner_only')],
            ]);
        }

        $email = $email ? strtolower(trim($email)) : null;

        if ($email) {
            if ($household->members()->whereHas('user', fn ($q) => $q->where('email', $email))->exists()) {
                throw ValidationException::withMessages([
                    'email' => [__('pointly.invites.already_member')],
                ]);
            }

            $household->invites()
                ->where('email', $email)
                ->whereNull('accepted_at')
                ->where('expires_at', '>', now())
                ->delete();
        }

        return HouseholdInvite::create([
            'household_id' => $household->id,
            'email' => $email,
            'role' => HouseholdRole::Parent->value,
            'expires_at' => now()->addDays(7),
        ]);
    }

    public function cancel(HouseholdInvite $invite, User $user): void
    {
        if (! $invite->household->isOwner($user)) {
            throw ValidationException::withMessages([
                'invite' => [__('pointly.invites.owner_only')],
            ]);
        }

        $invite->delete();
    }

    public function accept(string $token, User $user): Household
    {
        $invite = HouseholdInvite::where('token', $token)->first();

        if (! $invite || ! $invite->isValid()) {
            throw ValidationException::withMessages([
                'token' => [__('pointly.invites.invalid')],
            ]);
        }

        if ($invite->email && strtolower($user->email) !== strtolower($invite->email)) {
            throw ValidationException::withMessages([
                'email' => [__('pointly.invites.email_mismatch')],
            ]);
        }

        if ($user->household()) {
            throw ValidationException::withMessages([
                'household' => [__('pointly.invites.already_in_household')],
            ]);
        }

        return DB::transaction(function () use ($invite, $user) {
            HouseholdMember::create([
                'household_id' => $invite->household_id,
                'user_id' => $user->id,
                'role' => HouseholdRole::Parent,
                'display_name' => $user->name,
                'avatar_emoji' => $user->avatar_emoji ?? '👤',
            ]);

            $invite->update(['accepted_at' => now()]);

            return $invite->household->fresh();
        });
    }

    public function inviteLink(HouseholdInvite $invite): string
    {
        return url('/invite?token='.$invite->token);
    }
}
