<?php

namespace App\Livewire;

use App\Services\CartService;
use Livewire\Attributes\On;
use Livewire\Component;

class CartPage extends Component
{
    #[On('cart-updated')]
    public function refresh(): void {}

    public function increment(int $productId, CartService $cart): void
    {
        $items = $cart->items();
        $qty = ($items[$productId] ?? 0) + 1;
        $cart->setQuantity($productId, $qty);
        $this->dispatch('cart-updated');
    }

    public function decrement(int $productId, CartService $cart): void
    {
        $items = $cart->items();
        $qty = ($items[$productId] ?? 0) - 1;
        $cart->setQuantity($productId, $qty);
        $this->dispatch('cart-updated');
    }

    public function remove(int $productId, CartService $cart): void
    {
        $cart->remove($productId);
        $this->dispatch('cart-updated');
    }

    public function render(CartService $cart)
    {
        return view('livewire.cart-page', [
            'lines' => $cart->lines(),
            'subtotal' => $cart->subtotal(),
        ]);
    }
}
