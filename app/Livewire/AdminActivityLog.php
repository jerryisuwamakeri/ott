<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class AdminActivityLog extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'action')]
    public string $filterAction = '';

    #[Url(as: 'date')]
    public string $filterDate = '';

    public bool $autoRefresh = true;

    protected $queryString = [];

    public function updatingSearch(): void  { $this->resetPage(); }
    public function updatingFilterAction(): void { $this->resetPage(); }
    public function updatingFilterDate(): void { $this->resetPage(); }

    public function clearFilters(): void
    {
        $this->search       = '';
        $this->filterAction = '';
        $this->filterDate   = '';
        $this->resetPage();
    }

    public function getActionGroupsProperty(): array
    {
        return [
            'auth'         => 'Auth',
            'user'         => 'User',
            'store'        => 'Store',
            'product'      => 'Product',
            'order'        => 'Order',
            'subscription' => 'Subscription',
            'verification' => 'Verification',
            'admin'        => 'Admin',
        ];
    }

    public function render()
    {
        $query = ActivityLog::with('user')->orderByDesc('created_at');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('description', 'like', '%' . $this->search . '%')
                  ->orWhere('action', 'like', '%' . $this->search . '%')
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%'));
            });
        }

        if ($this->filterAction) {
            $query->where('action', 'like', $this->filterAction . '.%')
                  ->orWhere('action', $this->filterAction);
        }

        if ($this->filterDate === 'today') {
            $query->whereDate('created_at', today());
        } elseif ($this->filterDate === 'yesterday') {
            $query->whereDate('created_at', today()->subDay());
        } elseif ($this->filterDate === 'week') {
            $query->where('created_at', '>=', now()->startOfWeek());
        } elseif ($this->filterDate === 'month') {
            $query->where('created_at', '>=', now()->startOfMonth());
        }

        $logs  = $query->paginate(30);
        $total = ActivityLog::count();

        $stats = [
            'total'     => $total,
            'today'     => ActivityLog::whereDate('created_at', today())->count(),
            'this_week' => ActivityLog::where('created_at', '>=', now()->startOfWeek())->count(),
            'admins'    => ActivityLog::where('action', 'like', 'admin.%')->count(),
        ];

        return view('livewire.admin-activity-log', compact('logs', 'stats'));
    }
}
