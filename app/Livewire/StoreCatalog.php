<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use App\Services\CartService;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class StoreCatalog extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $category = 'all';

    #[Url]
    public string $sort = 'name';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategory(): void
    {
        $this->resetPage();
    }

    public function updatingSort(): void
    {
        $this->resetPage();
    }

    public function addToCart(int $productId, CartService $cart): void
    {
        $cart->add($productId);
        $this->dispatch('cart-updated');
    }

    public function render()
    {
        $query = Product::query()->with('category');

        if ($this->search !== '') {
            $term = '%'.$this->search.'%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('description', 'like', $term);
            });
        }

        if ($this->category !== 'all' && $this->category !== '') {
            $query->where('category_id', (int) $this->category);
        }

        match ($this->sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'category' => $query
                ->join('categories as cat_sort', 'products.category_id', '=', 'cat_sort.id')
                ->orderBy('cat_sort.name')
                ->orderBy('products.name')
                ->select('products.*'),
            default => $query->orderBy('name'),
        };

        $products = $query->paginate(12);
        $categories = Category::query()->orderBy('name')->get();

        return view('livewire.store-catalog', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }
}
