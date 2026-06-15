<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RewardCardOrderItem extends Model
{
    protected $fillable = [
        'reward_card_order_id',
        'reward_card_product_id',
        'quantity',
        'unit_price_tnd',
        'product_title',
        'pro_duration_months',
    ];

    protected function casts(): array
    {
        return [
            'unit_price_tnd' => 'decimal:3',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(RewardCardOrder::class, 'reward_card_order_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(RewardCardProduct::class, 'reward_card_product_id');
    }

    public function codes(): HasMany
    {
        return $this->hasMany(RewardCardCode::class);
    }

    public function lineTotal(): float
    {
        return (float) $this->unit_price_tnd * $this->quantity;
    }
}
