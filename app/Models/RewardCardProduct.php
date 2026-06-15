<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RewardCardProduct extends Model
{
    protected $fillable = [
        'title',
        'description',
        'price_tnd',
        'pro_duration_months',
        'active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price_tnd' => 'decimal:3',
            'active' => 'boolean',
        ];
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(RewardCardOrderItem::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true)->orderBy('sort_order');
    }
}
