<?php

namespace App\Livewire;

use App\Services\CartService;
use Livewire\Attributes\On;
use Livewire\Component;

class CartBadge extends Component
{
    #[On('cart-updated')]
    public function refresh(): void {}

    public function render(CartService $cart)
    {
        return view('livewire.cart-badge', [
            'count' => $cart->count(),
        ]);
    }
}
