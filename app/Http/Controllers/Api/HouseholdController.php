<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Household;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HouseholdController extends Controller
{
    use ResolvesHousehold;

    /**
     * Household overview: members, flags, Pro status, free-plan limits.
     */
    public function show(Request $request): JsonResponse
    {
        return response()->json([
            'household' => $this->householdPayload($this->household($request)),
        ]);
    }

    /**
     * Update household name, gamification toggles, and the parent's
     * display name / avatar / locale. Mirrors FamilySettings actions.
     */
    public function update(Request $request): JsonResponse
    {
        $household = $this->household($request);
        $user = $request->user();

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:100'],
            'streak_enabled' => ['sometimes', 'boolean'],
            'bonus_chore_enabled' => ['sometimes', 'boolean'],
            'display_name' => ['sometimes', 'required', 'string', 'max:150'],
            'avatar_emoji' => ['sometimes', 'string', 'max:10'],
            'locale' => ['sometimes', 'string', 'in:fr,ar'],
        ]);

        $householdUpdates = collect([
            'name' => $data['name'] ?? null,
            'streak_enabled' => $data['streak_enabled'] ?? null,
            'bonus_chore_enabled' => $data['bonus_chore_enabled'] ?? null,
        ])
            ->filter(fn ($value) => $value !== null)
            ->all();

        if (! empty($householdUpdates)) {
            $household->update($householdUpdates);
        }

        // Pointly user columns are set directly (not in the Wave fillable list).
        if (isset($data['avatar_emoji'])) {
            $user->avatar_emoji = $data['avatar_emoji'];
            $user->save();
        }

        if (isset($data['display_name']) || isset($data['avatar_emoji'])) {
            $member = $household->memberFor($user);
            if ($member) {
                $member->update(array_filter([
                    'display_name' => $data['display_name'] ?? null,
                    'avatar_emoji' => $data['avatar_emoji'] ?? null,
                ], fn ($v) => $v !== null));
            }
        }

        if (isset($data['locale'])) {
            $user->locale = $data['locale'];
            $user->save();
        }

        return response()->json([
            'household' => $this->householdPayload($household->fresh()),
        ]);
    }

    /**
     * Delete the household and all associated data.
     */
    public function destroy(Request $request): JsonResponse
    {
        $household = $this->household($request);
        $user = $request->user();

        if ($household->owner_user_id !== $user->id) {
            abort(403, __('pointly.settings.delete_owner_only'));
        }

        // Delete the household. Cascades in the database handle deletion of kids, tasks, rewards, history, members, etc.
        $household->delete();

        // Invalidate JWT
        \Tymon\JWTAuth\Facades\JWTAuth::invalidate(\Tymon\JWTAuth\Facades\JWTAuth::getToken());

        return response()->json(['message' => 'Household deleted successfully'], 200);
    }

    private function householdPayload(Household $household): array
    {
        $household->load(['members.user', 'owner']);

        return [
            'id' => $household->id,
            'name' => $household->name,
            'referral_code' => $household->referral_code,
            'referral_page_name' => $household->referral_page_name,
            'streak_enabled' => (bool) $household->streak_enabled,
            'bonus_chore_enabled' => (bool) $household->bonus_chore_enabled,
            'onboarding_completed' => (bool) $household->onboarding_completed,
            'is_pro' => $household->isPro(),
            'limits' => [
                'households' => $household->limit('households'),
                'kids' => $household->limit('kids'),
                'tasks' => $household->limit('tasks'),
                'rewards' => $household->limit('rewards'),
            ],
            'can_add' => [
                'households' => $household->canAdd('households'),
                'kids' => $household->canAdd('kids'),
                'tasks' => $household->canAdd('tasks'),
                'rewards' => $household->canAdd('rewards'),
            ],
            'members' => $household->members->map(fn ($m) => [
                'id' => $m->id,
                'user_id' => $m->user_id,
                'display_name' => $m->display_name ?: $m->user?->name,
                'avatar_emoji' => $m->avatar_emoji ?: $m->user?->avatar_emoji,
                'role' => $m->role->value,
                'email' => $m->user?->email,
            ]),
        ];
    }
}
