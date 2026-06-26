<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HouseholdResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'referral_code' => $this->referral_code,
            'streak_enabled' => $this->streak_enabled,
            'bonus_chore_enabled' => $this->bonus_chore_enabled,
            'onboarding_completed' => $this->onboarding_completed,
            'is_pro' => $this->isPro(),
            'limits' => [
                'kids' => $this->limit('kids'),
                'tasks' => $this->limit('tasks'),
                'rewards' => $this->limit('rewards'),
            ],
            'created_at' => $this->created_at?->toIso8601String(),
            'owner' => new UserResource($this->whenLoaded('owner')),
            'members' => UserResource::collection($this->whenLoaded('members')),
            'kids' => KidResource::collection($this->whenLoaded('kids')),
        ];
    }
}
