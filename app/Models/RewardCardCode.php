<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RewardCardCode extends Model
{
    protected $fillable = [
        'reward_card_order_id',
        'reward_card_order_item_id',
        'reward_card_product_id',
        'household_id',
        'code_hash',
        'pro_duration_months',
        'activated_at',
        'activated_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'activated_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(RewardCardOrder::class, 'reward_card_order_id');
    }

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(RewardCardOrderItem::class, 'reward_card_order_item_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(RewardCardProduct::class, 'reward_card_product_id');
    }

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    public function activatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'activated_by_user_id');
    }

    public function isActivated(): bool
    {
        return $this->activated_at !== null;
    }
}
