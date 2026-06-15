<?php

namespace App\Services;

use App\Models\Household;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public function send(Household $household, string $message): void
    {
        if (! $household->whatsapp_notifications || empty($household->whatsapp_number)) {
            return;
        }

        if (! config('pointly.whatsapp.enabled')) {
            Log::info('WhatsApp (disabled)', [
                'to' => $this->maskPhone($household->whatsapp_number),
                'message' => $message,
            ]);

            return;
        }

        $webhook = config('pointly.whatsapp.webhook_url');

        if ($webhook) {
            Http::timeout(10)->post($webhook, [
                'to' => $household->whatsapp_number,
                'message' => $message,
            ]);
        }
    }

    public function notifyTaskCompleted(Household $household, string $kidName, string $taskName, int $points): void
    {
        $this->send($household, __('pointly.whatsapp.task_completed', [
            'kid' => $kidName,
            'task' => $taskName,
            'points' => $points,
        ]));
    }

    public function notifyRewardClaimed(Household $household, string $kidName, string $rewardName, int $points): void
    {
        $this->send($household, __('pointly.whatsapp.reward_claimed', [
            'kid' => $kidName,
            'reward' => $rewardName,
            'points' => $points,
        ]));
    }

    private function maskPhone(string $phone): string
    {
        return strlen($phone) > 4 ? str_repeat('*', strlen($phone) - 4).substr($phone, -4) : '****';
    }
}
