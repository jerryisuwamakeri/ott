<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class AdminUserSearch extends Component
{
    use WithPagination;

    public string $search = '';
    public string $role = '';
    public string $status = '';

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingRole(): void   { $this->resetPage(); }
    public function updatingStatus(): void { $this->resetPage(); }

    public function clearFilters(): void
    {
        $this->reset(['search', 'role', 'status']);
        $this->resetPage();
    }

    public function render()
    {
        $users = User::with('store')
            ->when($this->search, fn($q) =>
                $q->where(fn($q) =>
                    $q->where('name', 'like', '%'.$this->search.'%')
                      ->orWhere('email', 'like', '%'.$this->search.'%')
                      ->orWhere('username', 'like', '%'.$this->search.'%')
                )
            )
            ->when($this->role, fn($q) => $q->where('role', $this->role))
            ->when($this->status === 'active',    fn($q) => $q->where('is_active', true))
            ->when($this->status === 'suspended', fn($q) => $q->where('is_active', false))
            ->where('role', '!=', 'admin')
            ->latest()
            ->paginate(20);

        return view('livewire.admin-user-search', ['users' => $users]);
    }
}
