<div class="space-y-8">
    @if ($lines->isEmpty())
        <div class="rounded-xl border border-dashed border-orange-300 bg-orange-50/50 p-10 text-center">
            <p class="text-orange-900/70 text-sm">Your cart is empty.</p>
            <a href="{{ url('/') }}" class="mt-4 inline-block text-sm font-semibold text-orange-700 hover:text-orange-900 hover:underline">Continue shopping</a>
        </div>
    @else
        <ul class="divide-y divide-orange-200 rounded-xl border border-orange-200 bg-orange-50/60 overflow-hidden">
            @foreach ($lines as $line)
                @php($product = $line['product'])
                <li class="flex flex-col sm:flex-row gap-3 p-3 sm:items-center bg-white/60">
                    <div class="h-20 w-20 shrink-0 rounded-lg overflow-hidden bg-orange-100 border border-orange-100">
                        <img src="{{ $product->image_url }}" alt="" class="h-full w-full object-cover" />
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[10px] font-semibold uppercase text-orange-800">{{ $product->category->name }}</p>
                        <h3 class="text-sm font-semibold text-orange-950">{{ $product->name }}</h3>
                        <p class="text-xs text-orange-900/60">{{ store_money($product->price) }} each</p>
                    </div>
                    <div class="flex items-center gap-3 sm:flex-col sm:items-end">
                        <div class="flex items-center gap-1 rounded-lg border border-orange-200 bg-orange-50 p-0.5">
                            <button type="button" wire:click="decrement({{ $product->id }})" class="px-2 py-0.5 text-base font-medium text-orange-900 hover:bg-orange-100 rounded">−</button>
                            <span class="w-7 text-center text-sm tabular-nums text-orange-950">{{ $line['quantity'] }}</span>
                            <button type="button" wire:click="increment({{ $product->id }})" class="px-2 py-0.5 text-base font-medium text-orange-900 hover:bg-orange-100 rounded">+</button>
                        </div>
                        <button type="button" wire:click="remove({{ $product->id }})" class="text-xs text-red-700 hover:underline">Remove</button>
                    </div>
                    <div class="text-right text-sm font-semibold text-orange-950 sm:min-w-[5rem]">
                        {{ store_money($line['line_total']) }}
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 rounded-xl border border-orange-200 bg-orange-50 px-5 py-4">
            <p class="text-base">
                <span class="text-orange-900/70">Subtotal</span>
                <span class="ml-2 font-bold text-orange-950">{{ store_money($subtotal) }}</span>
            </p>
            <a
                href="{{ route('checkout') }}"
                class="inline-flex justify-center rounded-lg bg-orange-600 px-5 py-2.5 text-sm font-semibold text-white shadow hover:bg-orange-500"
            >
                Proceed to checkout
            </a>
        </div>
    @endif
</div>
