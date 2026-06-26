<?php

namespace App\Http\Controllers\Api;

use App\Enums\BonusType;
use App\Http\Controllers\Controller;
use App\Models\HouseholdTask;
use App\Models\TaskAssignment;
use App\Services\BonusService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Validation\ValidationException;

class TaskController extends Controller
{
    use ResolvesHousehold;

    /**
     * Active tasks ordered by sort_order, each with assigned kid ids
     * (empty array = visible to all kids).
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $household = $this->household($request);

        $tasks = $household->activeTasks()
            ->orderBy('sort_order')
            ->with('assignments')
            ->get();

        return TaskResource::collection($tasks);
    }

    public function store(Request $request): JsonResponse
    {
        $household = $this->household($request);

        if (! $household->canAdd('tasks')) {
            throw ValidationException::withMessages([
                'tasks' => [__('pointly.errors.limit_reached')],
            ]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'emoji' => ['nullable', 'string', 'max:10'],
            'points' => ['required', 'integer', 'min:1', 'max:9999'],
        ]);

        $task = HouseholdTask::create([
            'household_id' => $household->id,
            'name' => $data['name'],
            'emoji' => $data['emoji'] ?? '✅',
            'points' => $data['points'],
            'sort_order' => $household->activeTasks()->count(),
        ]);

        return (new TaskResource($task))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, HouseholdTask $task): JsonResource
    {
        $household = $this->household($request);
        $this->authorizeTask($household, $task);

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:100'],
            'emoji' => ['sometimes', 'string', 'max:10'],
            'points' => ['sometimes', 'required', 'integer', 'min:1', 'max:9999'],
        ]);

        $task->update($data);

        return new TaskResource($task->fresh(['assignments']));
    }

    /**
     * Archive a task; historical completions are preserved.
     */
    public function destroy(Request $request, HouseholdTask $task): JsonResponse
    {
        return $this->archive($request, $task);
    }

    public function archive(Request $request, HouseholdTask $task): JsonResponse
    {
        $household = $this->household($request);
        $this->authorizeTask($household, $task);

        $task->update(['archived_at' => now()]);

        return response()->json(null, 204);
    }

    public function restore(Request $request, HouseholdTask $task): JsonResource
    {
        $household = $this->household($request);
        $this->authorizeTask($household, $task);

        $task->update(['archived_at' => null]);

        return new TaskResource($task->fresh(['assignments']));
    }

    /**
     * Replace the task's kid assignments (Pro-only).
     */
    public function assignments(Request $request, HouseholdTask $task): JsonResource
    {
        $household = $this->household($request);
        $this->authorizeTask($household, $task);

        if (! $household->isPro()) {
            abort(403, __('pointly.errors.pro_only'));
        }

        $data = $request->validate([
            'kid_ids' => ['required', 'array'],
            'kid_ids.*' => ['integer', 'exists:kids,id'],
        ]);

        $task->assignments()->delete();

        foreach ($data['kid_ids'] as $kidId) {
            TaskAssignment::create([
                'household_id' => $household->id,
                'household_task_id' => $task->id,
                'kid_id' => $kidId,
            ]);
        }

        return new TaskResource($task->fresh(['assignments']));
    }

    /**
     * Pin today's Doubler task for the household (Pro-only).
     */
    public function pinDoubler(Request $request, HouseholdTask $task, BonusService $bonusService): JsonResource
    {
        $household = $this->household($request);
        $this->authorizeTask($household, $task);

        if (! $household->isPro()) {
            abort(403, __('pointly.errors.pro_only'));
        }

        $bonusService->pinDoublerTask($household, $task->id);

        return new TaskResource($task->fresh(['assignments']));
    }

    private function authorizeTask($household, HouseholdTask $task): void
    {
        if ($task->household_id !== $household->id) {
            abort(404);
        }
    }
}

class TaskResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'emoji' => $this->emoji,
            'points' => $this->points,
            'recurring' => (bool) $this->recurring,
            'sort_order' => $this->sort_order,
            'assigned_kid_ids' => $this->whenLoaded('assignments', fn () => $this->assignments->pluck('kid_id')->all(), []),
            'assigned_to_all_kids' => $this->whenLoaded('assignments', fn () => $this->assignments->isEmpty(), true),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
