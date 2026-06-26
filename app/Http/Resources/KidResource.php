<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KidResource extends JsonResource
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
            'avatar_emoji' => $this->avatar_emoji,
            'age_group' => $this->age_group,
            'points_balance' => $this->points_balance,
            'current_streak' => $this->current_streak,
            'last_completion_date' => $this->last_completion_date?->toDateString(),
            'public_token' => $this->when($request->user()?->household()?->id === $this->household_id, $this->public_token),
            'kid_link' => $this->when($request->user()?->household()?->id === $this->household_id, $this->kidLink()),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
