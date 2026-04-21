<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Store;
use Livewire\Component;

class GlobalSearch extends Component
{
    public string $query = '';
    public bool   $open  = false;

    public function updatedQuery(): void
    {
        $this->open = strlen($this->query) >= 2;
    }

    public function getResultsProperty(): array
    {
        if (strlen($this->query) < 2) return ['stores' => [], 'products' => []];

        $stores = Store::where('is_active', true)
            ->where(fn($q) => $q->where('name', 'like', "%{$this->query}%")->orWhere('category', 'like', "%{$this->query}%"))
            ->take(4)->get();

        $products = Product::with('store')
            ->where('is_active', true)->where('in_stock', true)
            ->where(fn($q) => $q->where('name', 'like', "%{$this->query}%")->orWhere('category', 'like', "%{$this->query}%"))
            ->take(5)->get();

        return ['stores' => $stores, 'products' => $products];
    }

    public function render()
    {
        return view('livewire.global-search');
    }
}
