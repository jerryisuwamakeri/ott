<?php

namespace App\Livewire;

use App\Models\Store;
use Livewire\Component;
use Livewire\WithPagination;

class AdminVerificationSearch extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filter = '';

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingFilter(): void { $this->resetPage(); }

    public function render()
    {
        $stores = Store::with(['user', 'activeVerification'])
            ->withCount('products')
            ->when($this->search, fn($q) =>
                $q->where(fn($q) =>
                    $q->where('name', 'like', '%'.$this->search.'%')
                      ->orWhereHas('user', fn($q) =>
                          $q->where('name', 'like', '%'.$this->search.'%')
                            ->orWhere('email', 'like', '%'.$this->search.'%')
                      )
                )
            )
            ->when($this->filter === 'verified',   fn($q) => $q->where('is_verified', true))
            ->when($this->filter === 'unverified', fn($q) => $q->where('is_verified', false))
            ->when($this->filter === 'manual',     fn($q) => $q->where('verification_type', 'manual'))
            ->latest()
            ->paginate(20);

        return view('livewire.admin-verification-search', ['stores' => $stores]);
    }
}
