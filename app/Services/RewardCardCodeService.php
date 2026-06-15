<?php

namespace App\Services;

use App\Models\RewardCardCode;
use App\Models\RewardCardOrder;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RewardCardCodeService
{
    /**
     * @return array<int, string> code_id => plain code
     */
    public function generateForOrder(RewardCardOrder $order): array
    {
        $plainCodes = [];

        $order->load('items');

        foreach ($order->items as $item) {
            for ($i = 0; $i < $item->quantity; $i++) {
                $plain = $this->generateUniquePlainCode();

                $code = RewardCardCode::create([
                    'reward_card_order_id' => $order->id,
                    'reward_card_order_item_id' => $item->id,
                    'reward_card_product_id' => $item->reward_card_product_id,
                    'household_id' => $order->household_id,
                    'code_hash' => $this->hash($plain),
                    'pro_duration_months' => $item->pro_duration_months,
                ]);

                $plainCodes[$code->id] = $plain;
            }
        }

        return $plainCodes;
    }

    public function activate(string $plainCode, User $user): RewardCardCode
    {
        $household = $user->household();

        if (! $household || ! $household->isOwner($user)) {
            throw ValidationException::withMessages([
                'code' => [__('pointly.reward_cards.owner_only')],
            ]);
        }

        $code = RewardCardCode::query()
            ->where('code_hash', $this->hash($this->normalize($plainCode)))
            ->first();

        if (! $code) {
            throw ValidationException::withMessages([
                'code' => [__('pointly.reward_cards.invalid_code')],
            ]);
        }

        if ($code->isActivated()) {
            throw ValidationException::withMessages([
                'code' => [__('pointly.reward_cards.code_already_used')],
            ]);
        }

        if ($code->household_id !== $household->id) {
            throw ValidationException::withMessages([
                'code' => [__('pointly.reward_cards.code_wrong_household')],
            ]);
        }

        if (! $code->order->isDelivered()) {
            throw ValidationException::withMessages([
                'code' => [__('pointly.reward_cards.code_not_ready')],
            ]);
        }

        return DB::transaction(function () use ($code, $user) {
            $code->update([
                'activated_at' => now(),
                'activated_by_user_id' => $user->id,
            ]);

            $this->app(ProSubscriptionService::class)->extend($user, $code->pro_duration_months, 'reward_card');

            return $code->fresh();
        });
    }

    public function hash(string $plainCode): string
    {
        return hash('sha256', Str::upper($this->normalize($plainCode)));
    }

    private function normalize(string $code): string
    {
        return str_replace([' ', '-'], '', trim($code));
    }

    private function generateUniquePlainCode(): string
    {
        do {
            $plain = 'PLT-'.Str::upper(Str::random(4)).'-'.Str::upper(Str::random(4));
        } while (RewardCardCode::where('code_hash', $this->hash($plain))->exists());

        return $plain;
    }
}
