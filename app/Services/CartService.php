<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartService
{
    private const KEY = 'store_cart';

    /** @return array<int, int> product_id => quantity */
    public function items(): array
    {
        if (Auth::check()) {
            return Auth::user()
                ->cartItems()
                ->pluck('quantity', 'product_id')
                ->map(fn ($q) => (int) $q)
                ->all();
        }

        return Session::get(self::KEY, []);
    }

    public function count(): int
    {
        return (int) array_sum($this->items());
    }

    public function add(int $productId, int $quantity = 1): void
    {
        if (Auth::check()) {
            $this->addForUser(Auth::user(), $productId, $quantity);

            return;
        }

        $items = Session::get(self::KEY, []);
        $items[$productId] = ($items[$productId] ?? 0) + $quantity;
        Session::put(self::KEY, $items);
    }

    public function setQuantity(int $productId, int $quantity): void
    {
        if (Auth::check()) {
            $this->setQuantityForUser(Auth::user(), $productId, $quantity);

            return;
        }

        $items = Session::get(self::KEY, []);
        if ($quantity <= 0) {
            unset($items[$productId]);
        } else {
            $items[$productId] = $quantity;
        }
        Session::put(self::KEY, $items);
    }

    public function remove(int $productId): void
    {
        if (Auth::check()) {
            Auth::user()->cartItems()->where('product_id', $productId)->delete();

            return;
        }

        $items = Session::get(self::KEY, []);
        unset($items[$productId]);
        Session::put(self::KEY, $items);
    }

    public function clear(): void
    {
        Session::forget(self::KEY);
        if (Auth::check()) {
            Auth::user()->cartItems()->delete();
        }
    }

    /**
     * Merge session guest cart into the user's persisted cart, then clear the session key.
     */
    public function mergeGuestCartForUser(User $user): void
    {
        $guest = Session::get(self::KEY, []);
        if ($guest === []) {
            return;
        }

        foreach ($guest as $productId => $qty) {
            $productId = (int) $productId;
            $qty = (int) $qty;
            if ($qty <= 0) {
                continue;
            }
            $this->addForUser($user, $productId, $qty);
        }

        Session::forget(self::KEY);
    }

    /**
     * Remove persisted cart rows and the guest session bucket (used on logout).
     */
    public function clearForUser(User $user): void
    {
        $user->cartItems()->delete();
        Session::forget(self::KEY);
    }

    private function addForUser(User $user, int $productId, int $quantity): void
    {
        /** @var CartItem|null $row */
        $row = $user->cartItems()->where('product_id', $productId)->first();
        if ($row) {
            $row->quantity += $quantity;
            $row->save();

            return;
        }

        CartItem::query()->create([
            'user_id' => $user->id,
            'product_id' => $productId,
            'quantity' => $quantity,
        ]);
    }

    private function setQuantityForUser(User $user, int $productId, int $quantity): void
    {
        if ($quantity <= 0) {
            $user->cartItems()->where('product_id', $productId)->delete();

            return;
        }

        CartItem::query()->updateOrCreate(
            [
                'user_id' => $user->id,
                'product_id' => $productId,
            ],
            ['quantity' => $quantity],
        );
    }

    /** @return Collection<int, array{product: Product, quantity: int, line_total: string}> */
    public function lines(): Collection
    {
        $ids = array_keys($this->items());
        if ($ids === []) {
            return collect();
        }

        $products = Product::query()->whereIn('id', $ids)->with('category')->get()->keyBy('id');

        return collect($this->items())->map(function (int $qty, int $id) use ($products) {
            $product = $products->get($id);
            if (! $product) {
                return null;
            }
            $line = round((float) $product->price * $qty, 2);

            return [
                'product' => $product,
                'quantity' => $qty,
                'line_total' => number_format($line, 2, '.', ''),
            ];
        })->filter()->values();
    }

    public function subtotal(): string
    {
        $sum = 0.0;
        foreach ($this->lines() as $line) {
            $sum += (float) $line['line_total'];
        }

        return number_format($sum, 2, '.', '');
    }
}
