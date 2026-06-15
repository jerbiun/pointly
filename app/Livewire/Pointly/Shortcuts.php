<?php

namespace App\Livewire\Pointly;

use App\Models\Household;
use App\Services\CalendarFeedService;
use App\Services\ShortcutTokenService;
use Livewire\Component;

class Shortcuts extends Component
{
    public Household $household;

    public ?string $plainToken = null;

    public string $whatsappNumber = '';

    public bool $whatsappNotifications = false;

    public ?string $calendarUrl = null;

    public function mount(): void
    {
        $this->household = auth()->user()->household();
        $this->whatsappNumber = $this->household->whatsapp_number ?? '';
        $this->whatsappNotifications = (bool) $this->household->whatsapp_notifications;

        $calendarToken = app(CalendarFeedService::class)->ensureToken($this->household);
        $this->calendarUrl = url('/api/calendar/'.$calendarToken.'.ics');
    }

    public function generateToken(ShortcutTokenService $tokenService): void
    {
        if (! $this->household->isOwner(auth()->user())) {
            return;
        }

        $result = $tokenService->regenerate($this->household, auth()->user());
        $this->plainToken = $result['plain'];
    }

    public function saveWhatsApp(): void
    {
        $this->validate([
            'whatsappNumber' => 'nullable|string|max:20',
        ]);

        $this->household->update([
            'whatsapp_number' => $this->whatsappNumber ?: null,
            'whatsapp_notifications' => $this->whatsappNotifications,
        ]);
    }

    public function render(ShortcutTokenService $tokenService)
    {
        return view('livewire.pointly.shortcuts', [
            'kids' => $this->household->activeKids()->get(),
            'tasks' => $this->household->activeTasks()->orderBy('sort_order')->get(),
            'hasToken' => $tokenService->activeToken($this->household) !== null,
            'isOwner' => $this->household->isOwner(auth()->user()),
            'apiUrl' => url('/api/log'),
        ]);
    }
}
