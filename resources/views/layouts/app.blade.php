<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @auth
        <meta name="user-id" content="{{ auth()->id() }}">
        <meta name="user-role" content="{{ auth()->user()->role }}">
    @endauth
    <title>@yield('title', 'OTT — Order Through Trenz')</title>
    <meta name="description" content="@yield('meta_description', 'A personal marketplace where every order is handled by a real person. Buy from verified stores and pay with crypto.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="antialiased bg-white text-gray-900">

{{-- ─── Navigation ─────────────────────────────────────────────────────────── --}}
<nav class="bg-white/95 backdrop-blur-sm border-b border-gray-100 sticky top-0 z-40" x-data="{ mobileOpen: false }">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 flex items-center justify-between h-[60px]">

        {{-- Logo --}}
        <a href="{{ url('/') }}" class="flex-shrink-0">
            <img src="/logo.jpeg" alt="OTT" class="h-8 w-auto">
        </a>

        {{-- Centre Links (desktop) --}}
        <div class="hidden md:flex items-center gap-7 text-sm font-medium">
            <a href="{{ url('/') }}"
               class="text-gray-500 hover:text-gray-900 transition-colors {{ request()->is('/') ? 'text-gray-900' : '' }}">
                Marketplace
            </a>
            <a href="{{ route('stores.index') }}"
               class="text-gray-500 hover:text-gray-900 transition-colors {{ request()->routeIs('stores.*') ? 'text-gray-900' : '' }}">
                Stores
            </a>
            <a href="{{ route('page.pricing') }}"
               class="text-gray-500 hover:text-gray-900 transition-colors {{ request()->routeIs('page.pricing') ? 'text-gray-900' : '' }}">
                Pricing
            </a>
            <a href="{{ route('page.about') }}"
               class="text-gray-500 hover:text-gray-900 transition-colors {{ request()->routeIs('page.about') ? 'text-gray-900' : '' }}">
                About
            </a>
            @auth
                <a href="{{ route('chat.my-chats') }}"
                   class="text-gray-500 hover:text-gray-900 transition-colors {{ request()->routeIs('chat.*') ? 'text-gray-900' : '' }}">
                    My Orders
                </a>
            @endauth
        </div>

        {{-- Right Side --}}
        <div class="flex items-center gap-1.5">
            {{-- Global Search --}}
            <div class="hidden md:block w-56">
                <livewire:global-search />
            </div>

            @auth
                <livewire:notification-bell />
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open"
                            class="flex items-center gap-2 pl-1 pr-2.5 py-1 rounded-xl hover:bg-gray-50 transition-colors">
                        <img src="{{ auth()->user()->avatar_url }}"
                             class="w-7 h-7 rounded-full object-cover border border-gray-200 flex-shrink-0"
                             alt="">
                        <span class="hidden md:block text-sm font-medium text-gray-800 max-w-[120px] truncate">
                            {{ auth()->user()->name }}
                        </span>
                        <svg class="w-3.5 h-3.5 text-gray-400 hidden md:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="open" x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         @click.away="open = false"
                         class="absolute right-0 mt-2 w-54 bg-white rounded-2xl shadow-lg shadow-gray-200/80 border border-gray-100 py-2 text-sm z-50">

                        <div class="px-4 py-2.5 border-b border-gray-100 mb-1.5">
                            <p class="font-semibold text-gray-900 truncate text-sm">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-400 truncate mt-0.5">{{ auth()->user()->email }}</p>
                        </div>

                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                               class="flex items-center gap-2.5 px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-3zM14 14a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1h-4a1 1 0 01-1-1v-5z"/></svg>
                                Admin panel
                            </a>
                        @elseif(auth()->user()->isSeller())
                            <a href="{{ route('seller.dashboard') }}"
                               class="flex items-center gap-2.5 px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                                My store
                            </a>
                        @else
                            <a href="{{ route('stores.create') }}"
                               class="flex items-center gap-2.5 px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                Open a store
                            </a>
                        @endif

                        <a href="{{ route('chat.my-chats') }}"
                           class="flex items-center gap-2.5 px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                            <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                            My orders
                        </a>
                        @if(!auth()->user()->isAdmin() && !auth()->user()->isSeller())
                            <a href="{{ route('wishlist.index') }}"
                               class="flex items-center gap-2.5 px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                Wishlist
                            </a>
                            <a href="{{ route('orders.history') }}"
                               class="flex items-center gap-2.5 px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                Order History
                            </a>
                        @endif

                        {{-- Contact Admin --}}
                        @if(auth()->user()->isSeller())
                            <a href="{{ route('seller.chat-admin') }}"
                               class="flex items-center gap-2.5 px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                Contact Admin
                            </a>
                        @elseif(!auth()->user()->isAdmin())
                            <a href="{{ route('chat.contact-admin') }}"
                               class="flex items-center gap-2.5 px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                Contact Admin
                            </a>
                        @endif
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-2.5 px-4 py-2 text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">
                            <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Profile
                        </a>

                        <div class="border-t border-gray-100 mt-1.5 pt-1.5 mx-2">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="flex items-center gap-2.5 w-full px-2 py-2 rounded-lg text-red-500 hover:bg-red-50 transition-colors text-left text-sm">
                                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7"/></svg>
                                    Sign out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}"
                   class="text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors px-2 sm:px-3 py-2">
                    Sign in
                </a>
                <a href="{{ route('register') }}" class="btn-primary px-3 sm:px-4 py-2 text-sm">
                    Get started
                </a>
            @endauth

            {{-- Mobile hamburger --}}
            <button @click="mobileOpen = !mobileOpen"
                    class="md:hidden ml-1 w-9 h-9 flex items-center justify-center rounded-lg hover:bg-gray-100 transition-colors text-gray-600">
                <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div x-show="mobileOpen"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         @click.away="mobileOpen = false"
         class="md:hidden bg-white border-t border-gray-100 shadow-lg">
        <div class="px-4 py-3 space-y-1">
            <a href="{{ url('/') }}" @click="mobileOpen = false"
               class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-medium {{ request()->is('/') ? 'bg-orange-50 text-orange-600' : 'text-gray-700 hover:bg-gray-50' }} transition-colors">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Marketplace
            </a>
            <a href="{{ route('stores.index') }}" @click="mobileOpen = false"
               class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('stores.*') ? 'bg-orange-50 text-orange-600' : 'text-gray-700 hover:bg-gray-50' }} transition-colors">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                Stores
            </a>
            <a href="{{ route('page.pricing') }}" @click="mobileOpen = false"
               class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('page.pricing') ? 'bg-orange-50 text-orange-600' : 'text-gray-700 hover:bg-gray-50' }} transition-colors">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Pricing
            </a>
            <a href="{{ route('page.about') }}" @click="mobileOpen = false"
               class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('page.about') ? 'bg-orange-50 text-orange-600' : 'text-gray-700 hover:bg-gray-50' }} transition-colors">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                About
            </a>
            @auth
                <a href="{{ route('chat.my-chats') }}" @click="mobileOpen = false"
                   class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('chat.my-chats') ? 'bg-orange-50 text-orange-600' : 'text-gray-700 hover:bg-gray-50' }} transition-colors">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    My Orders
                </a>
                @if(!auth()->user()->isAdmin())
                    @php $contactRoute = auth()->user()->isSeller() ? route('seller.chat-admin') : route('chat.contact-admin'); @endphp
                    <a href="{{ $contactRoute }}" @click="mobileOpen = false"
                       class="flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        Contact Admin
                    </a>
                @endif
            @endauth
        </div>
    </div>
</nav>

{{-- ─── Flash Messages ──────────────────────────────────────────────────────── --}}
@if(session('success'))
    <div class="bg-emerald-50 border-b border-emerald-100 px-6 py-3 text-emerald-700 text-sm flex items-center justify-center gap-2">
        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="bg-red-50 border-b border-red-100 px-6 py-3 text-red-600 text-sm text-center">{{ session('error') }}</div>
@endif
@if(session('info'))
    <div class="bg-amber-50 border-b border-amber-100 px-6 py-3 text-amber-700 text-sm text-center">{{ session('info') }}</div>
@endif

{{-- Announcement Banner --}}
@php $annActive = \App\Models\AppSetting::get('announcement_active', '0'); $annText = \App\Models\AppSetting::get('announcement_text', ''); $annType = \App\Models\AppSetting::get('announcement_type', 'info'); @endphp
@if($annActive === '1' && $annText)
@php $annColors = ['info'=>'bg-blue-500','warning'=>'bg-yellow-500','success'=>'bg-green-500','error'=>'bg-red-500']; @endphp
<div class="{{ $annColors[$annType] ?? 'bg-blue-500' }} text-white text-sm text-center px-4 py-2.5 font-medium">
    {{ $annText }}
</div>
@endif

<main>
    @yield('content')
</main>

{{-- ─── Footer ──────────────────────────────────────────────────────────────── --}}
<footer class="bg-gray-950 mt-24">
    <div class="max-w-6xl mx-auto px-6 pt-14 pb-8">

        {{-- Top row --}}
        <div class="flex flex-col md:flex-row md:items-start justify-between gap-8 md:gap-10 pb-12 border-b border-white/10">

            {{-- Brand block --}}
            <div class="max-w-xs">
                <div class="inline-flex bg-white rounded-xl px-3 py-2 mb-5">
                    <img src="/logo.jpeg" alt="OTT" class="h-7 w-auto">
                </div>
                <p class="text-sm text-gray-500 leading-relaxed">
                    Order Through Trenz — every transaction handled by a real person, paid in crypto.
                </p>
                <div class="flex items-center gap-2 mt-5">
                    <svg class="w-4 h-4 text-orange-400 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M11.944 17.97L4.58 13.62 11.943 24l7.37-10.38-7.372 4.35h.003zM12.056 0L4.69 12.223l7.365 4.354 7.365-4.35L12.056 0z"/></svg>
                    <span class="text-xs text-gray-600 font-medium">Crypto payments · Global delivery</span>
                </div>
            </div>

            {{-- Links --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-8 text-sm">
                <div>
                    <p class="text-white font-semibold mb-4">Shop</p>
                    <ul class="space-y-3">
                        <li><a href="{{ url('/') }}" class="text-gray-500 hover:text-white transition-colors">Browse products</a></li>
                        <li><a href="{{ route('stores.index') }}" class="text-gray-500 hover:text-white transition-colors">All stores</a></li>
                        <li><a href="{{ route('stores.create') }}" class="text-gray-500 hover:text-white transition-colors">Open a store</a></li>
                        <li><a href="{{ route('page.pricing') }}" class="text-gray-500 hover:text-white transition-colors">Pricing</a></li>
                    </ul>
                </div>
                <div>
                    <p class="text-white font-semibold mb-4">Company</p>
                    <ul class="space-y-3">
                        <li><a href="{{ route('page.about') }}" class="text-gray-500 hover:text-white transition-colors">About</a></li>
                        <li><a href="{{ route('page.faq') }}" class="text-gray-500 hover:text-white transition-colors">FAQ</a></li>
                        <li><a href="{{ route('page.contact') }}" class="text-gray-500 hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <p class="text-white font-semibold mb-4">Legal</p>
                    <ul class="space-y-3">
                        <li><a href="{{ route('page.terms') }}" class="text-gray-500 hover:text-white transition-colors">Terms</a></li>
                        <li><a href="{{ route('page.privacy') }}" class="text-gray-500 hover:text-white transition-colors">Privacy</a></li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Bottom row --}}
        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-gray-700">
            <p>© {{ date('Y') }} Order Through Trenz. All rights reserved.</p>
            <p>{{ config('justinex.platform_fee_percent', 3) }}% platform fee per completed order</p>
        </div>
    </div>
</footer>

@livewireScripts
@stack('scripts')
</body>
</html>
