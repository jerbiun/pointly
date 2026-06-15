<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UpgradeRequestNotification extends Notification
{
    use Queueable;

    public function __construct(
        public User $requestedBy,
        public string $householdName,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject(__('pointly.billing.upgrade_request_subject'))
            ->line(__('pointly.billing.upgrade_request_body', [
                'name' => $this->requestedBy->name,
                'household' => $this->householdName,
            ]))
            ->action(__('pointly.nav.billing'), route('settings.subscription'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => __('pointly.billing.upgrade_request_subject'),
            'body' => __('pointly.billing.upgrade_request_body', [
                'name' => $this->requestedBy->name,
                'household' => $this->householdName,
            ]),
            'link' => route('settings.subscription'),
        ];
    }
}
