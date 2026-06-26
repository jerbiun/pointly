<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'email' => $this->email,
            'username' => $this->username,
            'avatar_emoji' => $this->avatar_emoji,
            'locale' => $this->locale,
            'notification_preferences' => $this->notification_preferences,
            'created_at' => $this->created_at?->toIso8601String(),
            'household' => new HouseholdResource($this->whenLoaded('householdMembership.household')),
            'household_role' => $this->householdMembership?->role,
        ];
    }
}
