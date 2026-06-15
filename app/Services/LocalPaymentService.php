<?php

namespace App\Services;

use App\Enums\LocalPaymentMethod;
use App\Enums\LocalPaymentOrderStatus;
use App\Models\Household;
use App\Models\LocalPaymentMethodConfig;
use App\Models\LocalPaymentOrder;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Wave\Plan;

class LocalPaymentService
{
    public function __construct(private ProSubscriptionService $proSubscription) {}

    public function enabledMethods()
    {
        return LocalPaymentMethodConfig::enabled()->get();
    }

    public function amountForPlan(Plan $plan, string $cycle): float
    {
        $price = $cycle === 'year'
            ? ($plan->yearly_price ?? $plan->monthly_price)
            : $plan->monthly_price;

        return (float) preg_replace('/[^0-9.]/', '', (string) $price);
    }

    public function submit(
        User $user,
        Household $household,
        Plan $plan,
        string $cycle,
        LocalPaymentMethod $method,
        string $paymentReference,
        ?UploadedFile $proof,
        ?string $notes = null,
    ): LocalPaymentOrder {
        if (! $household->isOwner($user)) {
            throw ValidationException::withMessages([
                'payment' => [__('pointly.payments.owner_only')],
            ]);
        }

        $config = LocalPaymentMethodConfig::where('slug', $method)->where('enabled', true)->first();

        if (! $config) {
            throw ValidationException::withMessages([
                'payment_method' => [__('pointly.payments.method_disabled')],
            ]);
        }

        if (! in_array($cycle, ['month', 'year'], true)) {
            throw ValidationException::withMessages([
                'billing_cycle' => [__('pointly.payments.invalid_cycle')],
            ]);
        }

        $amount = $this->amountForPlan($plan, $cycle);

        if ($amount <= 0) {
            throw ValidationException::withMessages([
                'plan' => [__('pointly.payments.invalid_amount')],
            ]);
        }

        $pending = LocalPaymentOrder::query()
            ->where('household_id', $household->id)
            ->whereIn('status', [LocalPaymentOrderStatus::Pending, LocalPaymentOrderStatus::UnderReview])
            ->exists();

        if ($pending) {
            throw ValidationException::withMessages([
                'payment' => [__('pointly.payments.pending_exists')],
            ]);
        }

        return DB::transaction(function () use ($user, $household, $plan, $cycle, $method, $paymentReference, $proof, $notes, $amount) {
            $proofPath = null;

            if ($proof) {
                $proofPath = $proof->store('payment-proofs/'.$household->id, 'local');
            }

            return LocalPaymentOrder::create([
                'user_id' => $user->id,
                'household_id' => $household->id,
                'plan_id' => $plan->id,
                'payment_method' => $method,
                'billing_cycle' => $cycle,
                'amount_tnd' => $amount,
                'payment_reference' => $paymentReference,
                'proof_path' => $proofPath,
                'status' => LocalPaymentOrderStatus::UnderReview,
                'user_notes' => $notes,
            ]);
        });
    }

    public function approve(LocalPaymentOrder $order, User $admin): LocalPaymentOrder
    {
        if ($order->status === LocalPaymentOrderStatus::Approved) {
            throw ValidationException::withMessages([
                'status' => [__('pointly.payments.already_approved')],
            ]);
        }

        if ($order->status === LocalPaymentOrderStatus::Rejected) {
            throw ValidationException::withMessages([
                'status' => [__('pointly.payments.cannot_approve_rejected')],
            ]);
        }

        return DB::transaction(function () use ($order, $admin) {
            $owner = $order->household->owner;

            if (! $owner) {
                throw ValidationException::withMessages([
                    'household' => [__('pointly.payments.no_owner')],
                ]);
            }

            $this->proSubscription->extend(
                $owner,
                $order->durationMonths(),
                $this->vendorSlug($order->payment_method),
            );

            $order->update([
                'status' => LocalPaymentOrderStatus::Approved,
                'reviewed_at' => now(),
                'reviewed_by_user_id' => $admin->id,
            ]);

            return $order->fresh();
        });
    }

    public function reject(LocalPaymentOrder $order, User $admin, ?string $notes = null): LocalPaymentOrder
    {
        if ($order->status === LocalPaymentOrderStatus::Approved) {
            throw ValidationException::withMessages([
                'status' => [__('pointly.payments.cannot_reject_approved')],
            ]);
        }

        $order->update([
            'status' => LocalPaymentOrderStatus::Rejected,
            'admin_notes' => $notes,
            'reviewed_at' => now(),
            'reviewed_by_user_id' => $admin->id,
        ]);

        return $order->fresh();
    }

    public function vendorSlug(LocalPaymentMethod $method): string
    {
        return match ($method) {
            LocalPaymentMethod::D17 => 'tunisia_d17',
            LocalPaymentMethod::BankTransfer => 'tunisia_bank',
            LocalPaymentMethod::PostalTransfer => 'tunisia_postal',
        };
    }
}
