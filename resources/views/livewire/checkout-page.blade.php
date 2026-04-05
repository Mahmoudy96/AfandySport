<div class="grid gap-8 lg:grid-cols-2">
    <div>
        <h2 class="text-base font-semibold text-orange-950 mb-3">Shipping & contact</h2>
        <form wire:submit="placeOrder" class="space-y-3">
            <div>
                <label for="customer_name" class="block text-xs font-semibold uppercase tracking-wide text-orange-900/70">Full name</label>
                <input wire:model="customer_name" type="text" id="customer_name" class="mt-1 w-full rounded-lg border border-orange-200 bg-orange-50 px-2.5 py-2 text-sm text-orange-950 focus:outline-none focus:ring-2 focus:ring-orange-400" />
                @error('customer_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wide text-orange-900/70">Email</label>
                <input wire:model="email" type="email" id="email" class="mt-1 w-full rounded-lg border border-orange-200 bg-orange-50 px-2.5 py-2 text-sm text-orange-950 focus:outline-none focus:ring-2 focus:ring-orange-400" />
                @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="phone" class="block text-xs font-semibold uppercase tracking-wide text-orange-900/70">Phone</label>
                <input wire:model="phone" type="tel" id="phone" class="mt-1 w-full rounded-lg border border-orange-200 bg-orange-50 px-2.5 py-2 text-sm text-orange-950 focus:outline-none focus:ring-2 focus:ring-orange-400" />
                @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="address" class="block text-xs font-semibold uppercase tracking-wide text-orange-900/70">Delivery address</label>
                <textarea wire:model="address" id="address" rows="3" class="mt-1 w-full rounded-lg border border-orange-200 bg-orange-50 px-2.5 py-2 text-sm text-orange-950 focus:outline-none focus:ring-2 focus:ring-orange-400"></textarea>
                @error('address') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <p class="text-xs text-orange-900/60">
                Payment is simulated for this demo — no real card is charged. You’ll get an order reference on the next screen.
            </p>
            <button type="submit" class="w-full rounded-lg bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-orange-500 disabled:opacity-50" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="placeOrder">Pay {{ store_money($subtotal) }}</span>
                <span wire:loading wire:target="placeOrder">Processing…</span>
            </button>
        </form>
    </div>
    <div>
        <h2 class="text-base font-semibold text-orange-950 mb-3">Order summary</h2>
        <ul class="space-y-2 rounded-xl border border-orange-200 bg-orange-50/80 p-3">
            @foreach ($lines as $line)
                @php($product = $line['product'])
                <li class="flex justify-between gap-3 text-xs">
                    <span class="text-orange-900/70">{{ $product->name }} × {{ $line['quantity'] }}</span>
                    <span class="font-medium text-orange-950">{{ store_money($line['line_total']) }}</span>
                </li>
            @endforeach
        </ul>
        <p class="mt-3 flex justify-between text-base font-bold text-orange-950">
            <span>Total</span>
            <span>{{ store_money($subtotal) }}</span>
        </p>
    </div>
</div>
