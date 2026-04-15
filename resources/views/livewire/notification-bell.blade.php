<div class="relative" x-data="{ open: false, allRead: false, readIds: [] }" wire:poll.15s="$refresh">

    {{-- Bell button --}}
    <button @click="open = !open"
            class="relative flex items-center justify-center w-9 h-9 rounded-xl hover:bg-gray-100 transition-colors">
        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        @if($unreadCount > 0)
            <span x-show="!allRead"
                  class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center px-1 leading-none">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        @endif
    </button>

    {{-- Dropdown --}}
    <div x-show="open"
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="opacity-0 translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-1"
         @click.away="open = false"
         wire:ignore.self
         class="fixed sm:absolute left-2 right-2 sm:left-auto sm:right-0 top-[68px] sm:top-auto sm:mt-2 sm:w-80 bg-white rounded-2xl shadow-xl shadow-gray-200/80 border border-gray-100 z-[60] overflow-hidden mx-auto sm:mx-0 max-w-sm sm:max-w-none">

        <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">
            <p class="text-sm font-bold text-gray-900">Notifications
                @if($unreadCount > 0)
                    <span x-show="!allRead" class="ml-1.5 text-xs bg-red-100 text-red-600 font-bold px-2 py-0.5 rounded-full">{{ $unreadCount }} new</span>
                @endif
            </p>
            @if($unreadCount > 0)
                <button wire:click="markAllRead"
                        @click="allRead = true"
                        x-show="!allRead"
                        class="text-xs text-gray-400 hover:text-gray-700 transition-colors">
                    Mark all read
                </button>
            @endif
        </div>

        <div class="max-h-80 overflow-y-auto divide-y divide-gray-50">
            @forelse($notifications as $notif)
                <div wire:key="notif-{{ $notif->id }}"
                     class="flex gap-3 px-4 py-3 hover:bg-gray-50 transition-colors"
                     :class="(!allRead && !readIds.includes({{ $notif->id }}) && {{ $notif->isUnread() ? 'true' : 'false' }}) ? 'bg-blue-50/50' : ''">

                    @php
                        $iconBg = match($notif->type) {
                            'new_order'           => 'bg-orange-100 text-orange-600',
                            'checkout_ready'      => 'bg-blue-100 text-blue-600',
                            'payment_confirmed'   => 'bg-green-100 text-green-600',
                            'order_paid'          => 'bg-green-100 text-green-600',
                            'seller_deliver'      => 'bg-purple-100 text-purple-600',
                            'seller_linked'       => 'bg-amber-100 text-amber-600',
                            'subscription_active' => 'bg-green-100 text-green-600',
                            'verification_active' => 'bg-blue-100 text-blue-600',
                            'order_cancelled'     => 'bg-red-100 text-red-500',
                            default               => 'bg-gray-100 text-gray-500',
                        };
                        $icon = match($notif->type) {
                            'payment_confirmed', 'order_paid', 'subscription_active', 'verification_active' => '✓',
                            'seller_deliver'  => '📦',
                            'new_order'       => '🛒',
                            'checkout_ready'  => '💳',
                            'order_cancelled' => '✕',
                            default           => '🔔',
                        };
                    @endphp

                    <div class="flex-shrink-0 mt-0.5">
                        <div class="w-8 h-8 rounded-full {{ $iconBg }} flex items-center justify-center text-xs font-bold">
                            {{ $icon }}
                        </div>
                    </div>

                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900">{{ $notif->title }}</p>
                        <p class="text-xs text-gray-500 mt-0.5 leading-relaxed">{{ Str::limit($notif->body, 80) }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                    </div>

                    <div class="flex flex-col items-end gap-1 flex-shrink-0">
                        @if($notif->isUnread())
                            <span x-show="!allRead && !readIds.includes({{ $notif->id }})"
                                  class="w-2 h-2 bg-blue-500 rounded-full mt-1.5"></span>
                        @endif
                        @if($notif->link)
                            <a href="{{ $notif->link }}"
                               wire:click="markRead({{ $notif->id }})"
                               @click="readIds.push({{ $notif->id }})"
                               class="text-xs text-orange-500 hover:text-orange-600 font-medium whitespace-nowrap">
                                View →
                            </a>
                        @else
                            <button wire:click="markRead({{ $notif->id }})"
                                    @click="readIds.push({{ $notif->id }})"
                                    class="text-xs text-gray-300 hover:text-gray-500">✕</button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-4 py-8 text-center text-sm text-gray-400">
                    <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-2 text-lg">🔔</div>
                    No notifications yet
                </div>
            @endforelse
        </div>
    </div>
</div>
