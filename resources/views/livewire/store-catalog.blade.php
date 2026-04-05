<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-end sm:justify-between">
        <div class="w-full sm:max-w-sm">
            <label for="search" class="block text-xs font-semibold uppercase tracking-wide text-orange-900/70 mb-1.5">Search</label>
            <input
                wire:model.live.debounce.300ms="search"
                type="search"
                id="search"
                placeholder="Search by name or description…"
                class="w-full rounded-lg border border-orange-200 bg-orange-50 px-2.5 py-1.5 text-sm text-orange-950 placeholder-orange-900/35 shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-orange-400"
            />
        </div>
        <div class="flex flex-col sm:flex-row gap-3">
            <div>
                <label for="category" class="block text-xs font-semibold uppercase tracking-wide text-orange-900/70 mb-1.5">Category</label>
                <select
                    wire:model.live="category"
                    id="category"
                    class="w-full rounded-lg border border-orange-200 bg-orange-50 px-2.5 py-1.5 text-sm text-orange-950 shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-orange-400 min-w-[9rem]"
                >
                    <option value="all">All categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="sort" class="block text-xs font-semibold uppercase tracking-wide text-orange-900/70 mb-1.5">Sort</label>
                <select
                    wire:model.live="sort"
                    id="sort"
                    class="w-full rounded-lg border border-orange-200 bg-orange-50 px-2.5 py-1.5 text-sm text-orange-950 shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-orange-400 min-w-[9rem]"
                >
                    <option value="name">Name (A–Z)</option>
                    <option value="category">Category</option>
                    <option value="price_asc">Price (low → high)</option>
                    <option value="price_desc">Price (high → low)</option>
                </select>
            </div>
        </div>
    </div>

    @if ($products->isEmpty())
        <p class="text-center text-orange-800/60 py-10 text-sm">No products match your filters.</p>
    @else
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4">
            @foreach ($products as $product)
                <article class="flex flex-col rounded-lg border border-orange-200 bg-orange-50/80 shadow-sm overflow-hidden hover:border-orange-300 transition-colors">
                    <div class="aspect-[4/3] bg-orange-100 overflow-hidden">
                        <img
                            src="{{ $product->image_url }}"
                            alt="{{ $product->name }}"
                            class="h-full w-full object-cover"
                            loading="lazy"
                        />
                    </div>
                    <div class="flex flex-1 flex-col p-2.5">
                        <p class="text-[10px] font-semibold uppercase tracking-wide text-orange-800">
                            {{ $product->category->name }}
                        </p>
                        <h3 class="mt-0.5 text-sm font-semibold text-orange-950 leading-snug line-clamp-2">{{ $product->name }}</h3>
                        <p class="mt-1 text-xs text-orange-900/70 line-clamp-2 leading-relaxed">{{ $product->description }}</p>
                        <div class="mt-auto pt-2 flex flex-col gap-1.5">
                            <span class="text-sm font-bold text-orange-950">{{ store_money($product->price) }}</span>
                            <button
                                type="button"
                                wire:click="addToCart({{ $product->id }})"
                                wire:loading.attr="disabled"
                                class="w-full rounded-md bg-orange-500 px-2 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-orange-600 disabled:opacity-50"
                            >
                                <span wire:loading.remove wire:target="addToCart">Add to cart</span>
                                <span wire:loading wire:target="addToCart">…</span>
                            </button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-6 [&_a]:text-orange-800 [&_a:hover]:text-orange-950 [&_span]:text-orange-900">
            {{ $products->links() }}
        </div>
    @endif
</div>
