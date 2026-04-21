@extends('layouts.admin')
@section('title', 'User — '.$user->name)

@section('content')
<div class="p-4 sm:p-6 space-y-5">

    <div class="flex items-center gap-3">
        <a href="{{ route('admin.users.index') }}"
           class="text-sm text-gray-400 hover:text-gray-700 transition-colors flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Users
        </a>
        <span class="text-gray-300">/</span>
        <span class="text-sm text-gray-700 font-medium">{{ $user->name }}</span>
    </div>

    {{-- Profile card --}}
    <div class="bg-white rounded-xl border border-gray-100 p-6 flex items-start gap-5 flex-wrap sm:flex-nowrap">
        <img src="{{ $user->avatar_url }}" class="w-16 h-16 rounded-2xl object-cover border border-gray-200 flex-shrink-0" alt="">
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 flex-wrap mb-1">
                <h1 class="text-lg font-bold text-gray-900">{{ $user->name }}</h1>
                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full
                    {{ $user->role === 'seller' ? 'bg-blue-50 text-blue-700' : 'bg-gray-100 text-gray-600' }}">
                    {{ ucfirst($user->role) }}
                </span>
                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full
                    {{ $user->is_active ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-600' }}">
                    {{ $user->is_active ? 'Active' : 'Suspended' }}
                </span>
            </div>
            <p class="text-sm text-gray-500">{{ $user->email }}</p>
            @if($user->username)
                <p class="text-xs text-gray-400 mt-0.5">@{{ $user->username }}</p>
            @endif
            <p class="text-xs text-gray-400 mt-1">Joined {{ $user->created_at->format('d M Y') }}
                @if($user->last_seen_at) · Last seen {{ $user->last_seen_at->diffForHumans() }}@endif
            </p>
        </div>
        <div class="flex gap-2 flex-shrink-0">
            <a href="{{ route('admin.users.message', $user) }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-2 rounded-lg bg-gray-900 text-white hover:bg-gray-700 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                Message
            </a>
            @if($user->is_active)
                <form method="POST" action="{{ route('admin.users.suspend', $user) }}" class="inline"
                      onsubmit="return confirm('Suspend this user?')">
                    @csrf
                    <input type="hidden" name="reason" value="Admin manual suspension">
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-2 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition-colors">
                        Suspend
                    </button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.users.activate', $user) }}" class="inline">
                    @csrf @method('PATCH')
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-2 rounded-lg bg-green-50 text-green-700 hover:bg-green-100 transition-colors">
                        Reactivate
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-5">

        {{-- Store --}}
        @if($user->store)
        <div class="bg-white rounded-xl border border-gray-100 p-5">
            <h2 class="font-bold text-gray-900 text-sm mb-4">Store</h2>
            <div class="flex items-center gap-3">
                <img src="{{ $user->store->logo_url }}" class="w-12 h-12 rounded-xl object-cover border border-gray-100" alt="">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2">
                        <p class="font-semibold text-sm text-gray-900">{{ $user->store->name }}</p>
                        @if($user->store->is_verified)
                            <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 22 22"><circle cx="11" cy="11" r="11" fill="#1877F2"/><path d="M6.5 11.5L9.5 14.5L15.5 8" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        @endif
                    </div>
                    <p class="text-xs text-gray-400">{{ $user->store->category ?? 'General' }} · {{ $user->store->products->count() }} products</p>
                </div>
                <a href="{{ route('stores.show', $user->store) }}" target="_blank"
                   class="text-xs text-orange-500 font-semibold hover:underline">View ↗</a>
            </div>
        </div>
        @endif

        {{-- Recent orders --}}
        <div class="bg-white rounded-xl border border-gray-100 p-5">
            <h2 class="font-bold text-gray-900 text-sm mb-4">Recent Orders</h2>
            @forelse($user->orders->take(5) as $order)
                <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                    <div>
                        <p class="text-xs font-semibold text-gray-800">{{ $order->product_name }}</p>
                        <p class="text-xs text-gray-400">{{ $order->created_at->format('d M Y') }}</p>
                    </div>
                    <span class="text-xs font-bold text-gray-900">${{ number_format($order->total_amount, 2) }}</span>
                </div>
            @empty
                <p class="text-xs text-gray-400">No orders yet.</p>
            @endforelse
        </div>

    </div>

    {{-- Admin Notes --}}
    <div class="bg-white rounded-xl border border-gray-100 p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-gray-900 text-sm">Admin Notes</h2>
        </div>
        <form method="POST" action="{{ route('admin.users.notes.store', $user) }}" class="flex gap-2 mb-4">
            @csrf
            <input type="text" name="note" placeholder="Add a private note about this user…"
                   class="flex-1 text-sm border border-gray-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400">
            <button type="submit" class="text-sm bg-gray-900 text-white px-4 py-2 rounded-xl hover:bg-gray-700 transition-colors">Add</button>
        </form>
        @php $notes = $user->adminNotes()->with('admin')->latest()->get(); @endphp
        @if($notes->isEmpty())
            <p class="text-xs text-gray-400 italic">No notes yet.</p>
        @else
            <div class="space-y-2">
                @foreach($notes as $note)
                    <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-xl">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-gray-700">{{ $note->note }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $note->admin->name }} · {{ $note->created_at->diffForHumans() }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.notes.destroy', $note) }}">
                            @csrf @method('DELETE')
                            <button class="text-gray-300 hover:text-red-400 transition-colors text-xs">×</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Suspension info --}}
    @if(!$user->is_active && $user->suspension_reason)
        <div class="bg-red-50 border border-red-100 rounded-xl p-4">
            <p class="text-xs font-bold text-red-700 mb-1">Suspension reason</p>
            <p class="text-sm text-red-600">{{ $user->suspension_reason }}</p>
            @if($user->suspended_at)
                <p class="text-xs text-red-400 mt-1">Suspended {{ $user->suspended_at->diffForHumans() }}</p>
            @endif
        </div>
    @endif

</div>
@endsection
