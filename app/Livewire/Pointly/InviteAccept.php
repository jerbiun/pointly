<?php

namespace App\Livewire\Pointly;

use App\Models\HouseholdInvite;
use App\Services\InviteService;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class InviteAccept extends Component
{
    public ?HouseholdInvite $invite = null;

    public string $state = 'loading';

    public ?string $householdName = null;

    public function mount(?string $token = null): void
    {
        if (! $token) {
            $this->state = 'invalid';

            return;
        }

        $this->invite = HouseholdInvite::with('household')->where('token', $token)->first();

        if (! $this->invite) {
            $this->state = 'invalid';

            return;
        }

        if ($this->invite->isAccepted()) {
            $this->state = 'accepted';
            $this->householdName = $this->invite->household->name;

            return;
        }

        if ($this->invite->isExpired()) {
            $this->state = 'expired';

            return;
        }

        $this->householdName = $this->invite->household->name;
        $this->state = 'valid';
    }

    public function accept(InviteService $inviteService): void
    {
        if (! auth()->check() || ! $this->invite) {
            return;
        }

        try {
            $inviteService->accept($this->invite->token, auth()->user());
            $this->state = 'success';
            $this->redirect(route('dashboard'), navigate: true);
        } catch (ValidationException $e) {
            $this->addError('accept', collect($e->errors())->flatten()->first());
        }
    }

    public function render()
    {
        return view('livewire.pointly.invite-accept');
    }
}
