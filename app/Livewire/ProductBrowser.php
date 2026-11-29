<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ProductBrowser extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $category = '';

    #[Url]
    public ?float $minPrice = null;

    #[Url]
    public ?float $maxPrice = null;

    #[Url]
    public string $sort = 'newest';

    public function mount(?string $category = null): void
    {
        if ($category !== null) {
            $this->category = $category;
        }
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'category', 'minPrice', 'maxPrice', 'sort'], true)) {
            $this->resetPage();
        }
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'category', 'minPrice', 'maxPrice']);
        $this->resetPage();
    }

    public function hasActiveFilters(): bool
    {
        return $this->search !== '' || $this->category !== '' || $this->minPrice !== null || $this->maxPrice !== null;
    }

    public function render()
    {
        $products = Product::query()
            ->active()
            ->with(['category', 'images'])
            ->when($this->search !== '', fn ($query) => $query->where('name', 'like', "%{$this->search}%"))
            ->when($this->category !== '', fn ($query) => $query->whereHas(
                'category',
                fn ($categoryQuery) => $categoryQuery->where('slug', $this->category)
            ))
            ->when($this->minPrice !== null, fn ($query) => $query->where('price', '>=', $this->minPrice))
            ->when($this->maxPrice !== null, fn ($query) => $query->where('price', '<=', $this->maxPrice))
            ->when($this->sort === 'price_asc', fn ($query) => $query->orderBy('price'))
            ->when($this->sort === 'price_desc', fn ($query) => $query->orderByDesc('price'))
            ->when($this->sort === 'newest', fn ($query) => $query->latest())
            ->paginate(12);

        return view('livewire.product-browser', [
            'products' => $products,
            'categories' => Category::query()->active()->orderBy('name')->get(),
        ]);
    }
}
