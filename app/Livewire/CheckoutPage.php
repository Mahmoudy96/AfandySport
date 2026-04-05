<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CartService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Validate;
use Livewire\Component;

class CheckoutPage extends Component
{
    #[Validate('required|string|max:120')]
    public string $customer_name = '';

    #[Validate('required|email|max:255')]
    public string $email = '';

    #[Validate('required|string|max:40')]
    public string $phone = '';

    #[Validate('required|string|max:500')]
    public string $address = '';

    public function mount(CartService $cart): void
    {
        if ($cart->lines()->isEmpty()) {
            $this->redirect(route('cart.index'));
        }

        if (Auth::check()) {
            $user = Auth::user();
            $this->customer_name = $user->name;
            $this->email = $user->email;
        }
    }

    public function placeOrder(CartService $cart): void
    {
        $this->validate();

        $total = $cart->subtotal();
        $reference = strtoupper(bin2hex(random_bytes(4)));

        $lines = $cart->lines();

        DB::transaction(function () use ($cart, $total, $reference, $lines): void {
            $order = Order::query()->create([
                'user_id' => Auth::id(),
                'reference' => $reference,
                'customer_name' => $this->customer_name,
                'email' => $this->email,
                'phone' => $this->phone,
                'address' => $this->address,
                'total' => $total,
            ]);

            foreach ($lines as $line) {
                $product = $line['product'];
                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $line['quantity'],
                    'unit_price' => $product->price,
                    'line_total' => $line['line_total'],
                ]);
            }

            $cart->clear();
        });

        $this->dispatch('cart-updated');

        session()->flash('order_id', $reference);
        session()->flash('order_total', $total);

        $this->redirect(route('order.success'));
    }

    public function render(CartService $cart)
    {
        return view('livewire.checkout-page', [
            'lines' => $cart->lines(),
            'subtotal' => $cart->subtotal(),
        ]);
    }
}
