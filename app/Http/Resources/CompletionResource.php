<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompletionResource extends JsonResource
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
            'kid' => new KidResource($this->whenLoaded('kid')),
            'task' => new TaskResource($this->whenLoaded('task')),
            'points_earned' => $this->points_earned,
            'bonus_type' => $this->bonus_type,
            'logged_by' => $this->whenLoaded('loggedBy', fn () => [
                'id' => $this->loggedBy->id,
                'name' => $this->loggedBy->name,
            ]),
            'completed_at' => $this->completed_at?->toIso8601String(),
            'reversed_at' => $this->reversed_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
