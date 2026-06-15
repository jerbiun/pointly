<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShortcutToken extends Model
{
    protected $fillable = [
        'household_id',
        'token_hash',
        'label',
        'revoked_at',
    ];

    protected function casts(): array
    {
        return [
            'revoked_at' => 'datetime',
        ];
    }

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    public function isRevoked(): bool
    {
        return $this->revoked_at !== null;
    }
}
