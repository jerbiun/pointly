<?php

namespace App\Models;

use App\Enums\RewardCardOrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RewardCardOrder extends Model
{
    protected $fillable = [
        'user_id',
        'household_id',
        'recipient_name',
        'phone',
        'governorate',
        'city',
        'address_line',
        'total_tnd',
        'status',
        'notes',
        'admin_notes',
        'shipped_at',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'total_tnd' => 'decimal:3',
            'status' => RewardCardOrderStatus::class,
            'shipped_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(RewardCardOrderItem::class);
    }

    public function codes(): HasMany
    {
        return $this->hasMany(RewardCardCode::class);
    }

    public function isPending(): bool
    {
        return $this->status === RewardCardOrderStatus::Pending;
    }

    public function isDelivered(): bool
    {
        return $this->status === RewardCardOrderStatus::Delivered;
    }
}
