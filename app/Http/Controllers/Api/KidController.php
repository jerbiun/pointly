<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kid;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Validation\ValidationException;

class KidController extends Controller
{
    use ResolvesHousehold;

    /**
     * Active kids with balances, streaks, and link tokens.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $household = $this->household($request);

        return KidResource::collection($household->activeKids()->orderBy('id')->get());
    }

    public function store(Request $request): JsonResponse
    {
        $household = $this->household($request);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'avatar_emoji' => ['nullable', 'string', 'max:10'],
            'age_group' => ['nullable', 'string', 'max:20'],
        ]);

        if (! $household->canAdd('kids')) {
            throw ValidationException::withMessages([
                'kids' => [__('pointly.errors.limit_reached')],
            ]);
        }

        $kid = Kid::create([
            'household_id' => $household->id,
            'name' => $data['name'],
            'avatar_emoji' => $data['avatar_emoji'] ?? '🧒',
            'age_group' => $data['age_group'] ?? null,
        ]);

        return (new KidResource($kid))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Kid $kid): JsonResource
    {
        $household = $this->household($request);
        $this->authorizeKid($household, $kid);

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:50'],
            'avatar_emoji' => ['sometimes', 'string', 'max:10'],
            'age_group' => ['sometimes', 'nullable', 'string', 'max:20'],
        ]);

        $kid->update($data);

        return new KidResource($kid->fresh());
    }

    public function destroy(Request $request, Kid $kid): JsonResponse
    {
        $household = $this->household($request);
        $this->authorizeKid($household, $kid);

        $kid->delete();

        return response()->json(null, 204);
    }

    /**
     * Replace the kid's public token; previous links stop working.
     */
    public function regenerateLink(Request $request, Kid $kid): JsonResource
    {
        $household = $this->household($request);
        $this->authorizeKid($household, $kid);

        $kid->regenerateToken();

        return new KidResource($kid->fresh());
    }

    private function authorizeKid($household, Kid $kid): void
    {
        if ($kid->household_id !== $household->id) {
            abort(404);
        }
    }
}

class KidResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'avatar_emoji' => $this->avatar_emoji,
            'age_group' => $this->age_group,
            'points_balance' => $this->points_balance,
            'current_streak' => $this->current_streak,
            'public_token' => $this->public_token,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
