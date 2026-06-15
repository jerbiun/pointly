<?php

namespace App\Models;

use App\Enums\LocalPaymentMethod;
use App\Enums\LocalPaymentOrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Wave\Plan;

class LocalPaymentOrder extends Model
{
    protected $fillable = [
        'user_id',
        'household_id',
        'plan_id',
        'payment_method',
        'billing_cycle',
        'amount_tnd',
        'payment_reference',
        'proof_path',
        'status',
        'user_notes',
        'admin_notes',
        'reviewed_at',
        'reviewed_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'amount_tnd' => 'decimal:3',
            'payment_method' => LocalPaymentMethod::class,
            'status' => LocalPaymentOrderStatus::class,
            'reviewed_at' => 'datetime',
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

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by_user_id');
    }

    public function isPending(): bool
    {
        return in_array($this->status, [
            LocalPaymentOrderStatus::Pending,
            LocalPaymentOrderStatus::UnderReview,
        ], true);
    }

    public function proofUrl(): ?string
    {
        if (! $this->proof_path) {
            return null;
        }

        return Storage::disk('local')->url($this->proof_path);
    }

    public function durationMonths(): int
    {
        return $this->billing_cycle === 'year' ? 12 : 1;
    }
}
