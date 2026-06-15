<?php

namespace App\Services;

use App\Enums\RewardCardOrderStatus;
use App\Models\Household;
use App\Models\RewardCardOrder;
use App\Models\RewardCardProduct;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RewardCardOrderService
{
    /**
     * @param  array<int, int>  $cart  product_id => quantity
     */
    public function placeOrder(
        User $user,
        Household $household,
        array $cart,
        array $delivery,
        ?string $notes = null,
    ): RewardCardOrder {
        if (! $household->isOwner($user)) {
            throw ValidationException::withMessages([
                'cart' => [__('pointly.reward_cards.owner_only')],
            ]);
        }

        $cart = array_filter($cart, fn (int $qty) => $qty > 0);

        if ($cart === []) {
            throw ValidationException::withMessages([
                'cart' => [__('pointly.reward_cards.cart_empty')],
            ]);
        }

        $products = RewardCardProduct::query()
            ->whereIn('id', array_keys($cart))
            ->active()
            ->get()
            ->keyBy('id');

        if ($products->count() !== count($cart)) {
            throw ValidationException::withMessages([
                'cart' => [__('pointly.reward_cards.invalid_product')],
            ]);
        }

        return DB::transaction(function () use ($user, $household, $cart, $products, $delivery, $notes) {
            $total = 0;

            foreach ($cart as $productId => $quantity) {
                $total += (float) $products[$productId]->price_tnd * $quantity;
            }

            $order = RewardCardOrder::create([
                'user_id' => $user->id,
                'household_id' => $household->id,
                'recipient_name' => $delivery['recipient_name'],
                'phone' => $delivery['phone'],
                'governorate' => $delivery['governorate'],
                'city' => $delivery['city'],
                'address_line' => $delivery['address_line'],
                'total_tnd' => $total,
                'status' => RewardCardOrderStatus::Pending,
                'notes' => $notes,
            ]);

            foreach ($cart as $productId => $quantity) {
                $product = $products[$productId];

                $order->items()->create([
                    'reward_card_product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price_tnd' => $product->price_tnd,
                    'product_title' => $product->title,
                    'pro_duration_months' => $product->pro_duration_months,
                ]);
            }

            return $order->load('items');
        });
    }

    public function markShipped(RewardCardOrder $order): RewardCardOrder
    {
        if ($order->status !== RewardCardOrderStatus::Pending) {
            throw ValidationException::withMessages([
                'status' => [__('pointly.reward_cards.cannot_ship')],
            ]);
        }

        $order->update([
            'status' => RewardCardOrderStatus::Shipped,
            'shipped_at' => now(),
        ]);

        return $order->fresh();
    }

    /**
     * @return array<int, string> code_id => plain code (for admin printing)
     */
    public function markDelivered(RewardCardOrder $order, RewardCardCodeService $codeService): array
    {
        if (! in_array($order->status, [RewardCardOrderStatus::Pending, RewardCardOrderStatus::Shipped], true)) {
            throw ValidationException::withMessages([
                'status' => [__('pointly.reward_cards.cannot_deliver')],
            ]);
        }

        return DB::transaction(function () use ($order, $codeService) {
            $order->update([
                'status' => RewardCardOrderStatus::Delivered,
                'delivered_at' => now(),
                'shipped_at' => $order->shipped_at ?? now(),
            ]);

            $plainCodes = [];

            if ($order->codes()->count() === 0) {
                $plainCodes = $codeService->generateForOrder($order);
            }

            return $plainCodes;
        });
    }

    public function cancel(RewardCardOrder $order): RewardCardOrder
    {
        if ($order->status === RewardCardOrderStatus::Delivered) {
            throw ValidationException::withMessages([
                'status' => [__('pointly.reward_cards.cannot_cancel')],
            ]);
        }

        $order->update(['status' => RewardCardOrderStatus::Cancelled]);

        return $order->fresh();
    }
}
