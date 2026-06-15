<?php

namespace App\Livewire\Pointly;

use App\Models\Household;
use App\Models\RewardCardOrder;
use App\Models\RewardCardProduct;
use App\Services\RewardCardCodeService;
use App\Services\RewardCardOrderService;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class RewardCards extends Component
{
    public Household $household;

    public string $view = 'shop';

    /** @var array<int, int> */
    public array $cart = [];

    public string $recipientName = '';

    public string $phone = '';

    public string $governorate = '';

    public string $city = '';

    public string $addressLine = '';

    public string $notes = '';

    public ?int $lastOrderId = null;

    public string $activationCode = '';

    public function mount(): void
    {
        $this->household = auth()->user()->household();

        foreach (RewardCardProduct::active()->get() as $product) {
            $this->cart[$product->id] = 0;
        }

        $user = auth()->user();
        $this->recipientName = $user->name;
    }

    public function setView(string $view): void
    {
        $this->view = $view;
    }

    public function increment(int $productId): void
    {
        if (! isset($this->cart[$productId])) {
            return;
        }

        $this->cart[$productId]++;
    }

    public function decrement(int $productId): void
    {
        if (! isset($this->cart[$productId]) || $this->cart[$productId] <= 0) {
            return;
        }

        $this->cart[$productId]--;
    }

    public function cartTotal(): float
    {
        $total = 0;
        $products = RewardCardProduct::whereIn('id', array_keys(array_filter($this->cart)))->get()->keyBy('id');

        foreach ($this->cart as $productId => $qty) {
            if ($qty > 0 && isset($products[$productId])) {
                $total += (float) $products[$productId]->price_tnd * $qty;
            }
        }

        return $total;
    }

    public function cartCount(): int
    {
        return array_sum(array_filter($this->cart));
    }

    public function placeOrder(RewardCardOrderService $orderService): void
    {
        if (! $this->household->isOwner(auth()->user())) {
            return;
        }

        $this->validate([
            'recipientName' => 'required|string|max:150',
            'phone' => 'required|string|max:20',
            'governorate' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'addressLine' => 'required|string|max:255',
            'notes' => 'nullable|string|max:500',
        ]);

        $order = $orderService->placeOrder(
            auth()->user(),
            $this->household,
            array_filter($this->cart, fn (int $q) => $q > 0),
            [
                'recipient_name' => $this->recipientName,
                'phone' => $this->phone,
                'governorate' => $this->governorate,
                'city' => $this->city,
                'address_line' => $this->addressLine,
            ],
            $this->notes ?: null,
        );

        $this->lastOrderId = $order->id;
        $this->view = 'success';

        foreach (array_keys($this->cart) as $productId) {
            $this->cart[$productId] = 0;
        }
    }

    public function activateCode(RewardCardCodeService $codeService): void
    {
        $this->validate([
            'activationCode' => 'required|string|min:8|max:32',
        ]);

        try {
            $codeService->activate($this->activationCode, auth()->user());
        } catch (ValidationException $e) {
            $messages = $e->errors();
            $first = $messages['code'][0] ?? reset($messages)[0] ?? __('pointly.reward_cards.invalid_code');
            throw ValidationException::withMessages(['activationCode' => [$first]]);
        }

        $this->activationCode = '';
        session()->flash('reward_card_activated', true);
    }

    public function render()
    {
        return view('livewire.pointly.reward-cards', [
            'products' => RewardCardProduct::active()->get(),
            'orders' => RewardCardOrder::query()
                ->where('household_id', $this->household->id)
                ->with('items')
                ->latest()
                ->limit(10)
                ->get(),
            'governorates' => config('pointly.reward_cards.governorates', []),
            'isOwner' => $this->household->isOwner(auth()->user()),
            'cartTotal' => $this->cartTotal(),
            'cartCount' => $this->cartCount(),
        ]);
    }
}
