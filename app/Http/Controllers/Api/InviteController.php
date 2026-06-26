<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HouseholdInvite;
use App\Services\InviteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class InviteController extends Controller
{
    use ResolvesHousehold;

    /**
     * Pending invites for the household (owner-only surface).
     */
    public function index(Request $request): JsonResponse
    {
        $household = $this->household($request);

        $invites = $household->invites()
            ->whereNull('accepted_at')
            ->where('expires_at', '>', now())
            ->latest()
            ->get()
            ->map(fn (HouseholdInvite $invite) => $this->invitePayload($invite));

        return response()->json([
            'invites' => $invites,
            'is_owner' => $household->isOwner($request->user()),
        ]);
    }

    /**
     * Create a new co-parent invite (owner-only). Email is optional; when
     * omitted, any authenticated user can accept via the token.
     */
    public function store(Request $request, InviteService $inviteService): JsonResponse
    {
        $household = $this->household($request);

        $data = $request->validate([
            'email' => ['nullable', 'email'],
        ]);

        try {
            $invite = $inviteService->create($household, $data['email'] ?? null, $request->user());
        } catch (ValidationException $e) {
            throw $e;
        }

        return response()->json([
            'invite' => $this->invitePayload($invite),
        ], 201);
    }

    /**
     * Cancel a pending invite (owner-only).
     */
    public function cancel(Request $request, int $id, InviteService $inviteService): JsonResponse
    {
        $household = $this->household($request);
        $invite = HouseholdInvite::where('household_id', $household->id)->findOrFail($id);

        try {
            $inviteService->cancel($invite, $request->user());
        } catch (ValidationException $e) {
            throw $e;
        }

        return response()->json(null, 204);
    }

    /**
     * Inspect an invite by token (authenticated). Returns the household name
     * and validity state so the client can render an accept screen.
     */
    public function show(Request $request, string $token): JsonResponse
    {
        $invite = HouseholdInvite::where('token', $token)->first();

        if (! $invite) {
            return response()->json(['status' => 'invalid'], 404);
        }

        if (! $invite->isValid()) {
            return response()->json(['status' => 'expired']);
        }

        if ($invite->accepted_at) {
            return response()->json(['status' => 'already_accepted']);
        }

        return response()->json([
            'status' => 'valid',
            'household_name' => $invite->household->name,
            'email' => $invite->email,
        ]);
    }

    /**
     * Accept an invite (authenticated). The accepting user must match the
     * invite email and not already belong to a household.
     */
    public function accept(Request $request, string $token, InviteService $inviteService): JsonResponse
    {
        try {
            $household = $inviteService->accept($token, $request->user());
        } catch (ValidationException $e) {
            return response()->json([
                'message' => collect($e->errors())->flatten()->first(),
            ], 422);
        }

        return response()->json([
            'household_id' => $household->id,
            'accepted' => true,
        ]);
    }

    private function invitePayload(HouseholdInvite $invite): array
    {
        return [
            'id' => $invite->id,
            'email' => $invite->email,
            'token' => $invite->token,
            'role' => $invite->role instanceof \App\Enums\HouseholdRole
                ? $invite->role->value
                : $invite->role,
            'expires_at' => $invite->expires_at?->toIso8601String(),
        ];
    }
}
