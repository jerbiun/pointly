<?php

namespace App\Livewire\Pointly;

use App\Models\Household;
use App\Models\HouseholdInvite;
use App\Models\HouseholdTask;
use App\Models\Kid;
use App\Models\Reward;
use App\Models\TaskAssignment;
use App\Notifications\UpgradeRequestNotification;
use App\Services\BonusService;
use App\Services\InviteService;
use App\Services\ReferralService;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class FamilySettings extends Component
{
    public string $tab = 'household';

    public Household $household;

    public string $householdName = '';

    public string $displayName = '';

    public bool $streakEnabled = true;

    public bool $bonusEnabled = true;

    public string $newKidName = '';

    public string $newKidEmoji = '🧒';

    public string $newTaskName = '';

    public string $newTaskEmoji = '✅';

    public int $newTaskPoints = 5;

    public string $newRewardName = '';

    public string $newRewardEmoji = '🎁';

    public int $newRewardCost = 30;

    public string $inviteEmail = '';

    public array $taskKidAssignments = [];

    public function mount(): void
    {
        $this->household = auth()->user()->household();
        $this->householdName = $this->household->name;
        $this->displayName = auth()->user()->householdMembership?->display_name ?? auth()->user()->name;
        $this->streakEnabled = $this->household->streak_enabled;
        $this->bonusEnabled = $this->household->bonus_chore_enabled;
        $this->tab = request()->query('tab', 'household');

        foreach ($this->household->activeTasks as $task) {
            $this->taskKidAssignments[$task->id] = $task->assignments()->pluck('kid_id')->all();
        }
    }

    public function setTab(string $tab): void
    {
        $this->tab = $tab;
    }

    public function saveHousehold(): void
    {
        $this->validate([
            'householdName' => 'required|string|max:100',
            'displayName' => 'required|string|max:150',
        ]);

        $this->household->update(['name' => $this->householdName]);
        auth()->user()->householdMembership->update(['display_name' => $this->displayName]);
    }

    public function saveGamification(): void
    {
        $this->household->update([
            'streak_enabled' => $this->streakEnabled,
            'bonus_chore_enabled' => $this->bonusEnabled,
        ]);
    }

    public function addKid(): void
    {
        if (! $this->household->canAdd('kids')) {
            $this->addError('newKidName', __('pointly.errors.limit_reached'));

            return;
        }

        $this->validate(['newKidName' => 'required|string|max:50']);

        Kid::create([
            'household_id' => $this->household->id,
            'name' => $this->newKidName,
            'avatar_emoji' => $this->newKidEmoji,
        ]);

        $this->reset(['newKidName', 'newKidEmoji']);
        $this->newKidEmoji = '🧒';
    }

    public function deleteKid(int $id): void
    {
        $kid = Kid::where('household_id', $this->household->id)->findOrFail($id);
        $kid->completions()->delete();
        $kid->redemptions()->delete();
        $kid->delete();
    }

    public function regenerateKidLink(int $id): void
    {
        $kid = Kid::where('household_id', $this->household->id)->findOrFail($id);
        $kid->regenerateToken();
    }

    public function addTask(): void
    {
        if (! $this->household->canAdd('tasks')) {
            $this->addError('newTaskName', __('pointly.errors.limit_reached'));

            return;
        }

        $this->validate([
            'newTaskName' => 'required|string|max:100',
            'newTaskPoints' => 'required|integer|min:1|max:9999',
        ]);

        HouseholdTask::create([
            'household_id' => $this->household->id,
            'name' => $this->newTaskName,
            'emoji' => $this->newTaskEmoji,
            'points' => $this->newTaskPoints,
            'sort_order' => $this->household->activeTasks()->count(),
        ]);

        $this->reset(['newTaskName', 'newTaskEmoji', 'newTaskPoints']);
        $this->newTaskEmoji = '✅';
        $this->newTaskPoints = 5;
    }

    public function deleteTask(int $id): void
    {
        HouseholdTask::where('household_id', $this->household->id)
            ->findOrFail($id)
            ->update(['archived_at' => now()]);
    }

    public function saveTaskAssignments(int $taskId): void
    {
        if (! $this->household->isPro()) {
            return;
        }

        $task = HouseholdTask::where('household_id', $this->household->id)->findOrFail($taskId);
        $kidIds = $this->taskKidAssignments[$taskId] ?? [];

        $task->assignments()->delete();

        foreach ($kidIds as $kidId) {
            TaskAssignment::create([
                'household_id' => $this->household->id,
                'household_task_id' => $task->id,
                'kid_id' => $kidId,
            ]);
        }
    }

    public function pinDoubler(int $taskId, BonusService $bonusService): void
    {
        if (! $this->household->isPro()) {
            return;
        }

        $bonusService->pinDoublerTask($this->household, $taskId);
    }

    public function addReward(): void
    {
        if (! $this->household->canAdd('rewards')) {
            $this->addError('newRewardName', __('pointly.errors.limit_reached'));

            return;
        }

        $this->validate([
            'newRewardName' => 'required|string|max:100',
            'newRewardCost' => 'required|integer|min:1|max:9999',
        ]);

        Reward::create([
            'household_id' => $this->household->id,
            'name' => $this->newRewardName,
            'emoji' => $this->newRewardEmoji,
            'point_cost' => $this->newRewardCost,
        ]);

        $this->reset(['newRewardName', 'newRewardEmoji', 'newRewardCost']);
        $this->newRewardEmoji = '🎁';
        $this->newRewardCost = 30;
    }

    public function deleteReward(int $id): void
    {
        Reward::where('household_id', $this->household->id)
            ->findOrFail($id)
            ->update(['archived_at' => now()]);
    }

    public function sendInvite(InviteService $inviteService): void
    {
        $this->validate(['inviteEmail' => 'required|email']);

        try {
            $inviteService->create($this->household, $this->inviteEmail, auth()->user());
            $this->reset('inviteEmail');
        } catch (ValidationException $e) {
            $this->addError('inviteEmail', collect($e->errors())->flatten()->first());
        }
    }

    public function cancelInvite(int $id, InviteService $inviteService): void
    {
        $invite = HouseholdInvite::where('household_id', $this->household->id)->findOrFail($id);
        $inviteService->cancel($invite, auth()->user());
    }

    public function requestUpgrade(): void
    {
        if ($this->household->isOwner(auth()->user())) {
            return;
        }

        $owner = $this->household->owner;
        $owner?->notify(new UpgradeRequestNotification(auth()->user(), $this->household->name));

        session()->flash('upgrade_requested', true);
    }

    public function setLocale(string $locale): void
    {
        if (! in_array($locale, ['fr', 'ar'], true)) {
            return;
        }

        auth()->user()->update(['locale' => $locale]);
        app()->setLocale($locale);
        Cookie::queue('locale', $locale, 60 * 24 * 365);
    }

    public function render(ReferralService $referralService, BonusService $bonusService)
    {
        $pendingInvites = $this->household->invites()
            ->whereNull('accepted_at')
            ->where('expires_at', '>', now())
            ->latest()
            ->get();

        return view('livewire.pointly.family-settings', [
            'kids' => $this->household->activeKids()->get(),
            'tasks' => $this->household->activeTasks()->orderBy('sort_order')->get(),
            'rewards' => $this->household->activeRewards()->orderBy('point_cost')->get(),
            'members' => $this->household->members()->with('user')->get(),
            'isPro' => $this->household->isPro(),
            'isOwner' => $this->household->isOwner(auth()->user()),
            'pendingInvites' => $pendingInvites,
            'referralData' => $referralService->historyFor($this->household),
            'pinnedTask' => $bonusService->todaysPinnedTask($this->household),
        ]);
    }
}
