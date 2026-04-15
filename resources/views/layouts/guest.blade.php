<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'OTT') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-white text-gray-900 min-h-screen flex">

    {{-- Left brand panel --}}
    <div class="hidden lg:flex lg:w-[46%] bg-gray-950 flex-col justify-between p-12 relative overflow-hidden">

        {{-- Background decoration --}}
        <div class="absolute inset-0 opacity-5 pointer-events-none">
            <div class="absolute -top-20 -left-20 w-96 h-96 bg-orange-500 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-0 w-80 h-80 bg-orange-600 rounded-full blur-3xl"></div>
        </div>

        <div class="relative z-10">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <div class="inline-flex bg-white/10 rounded-xl p-1.5">
                    <img src="/logo.jpeg" alt="OTT" class="h-8 w-auto">
                </div>
            </a>
        </div>

        <div class="relative z-10 space-y-8">
            <div>
                <p class="text-xs font-semibold text-orange-400 uppercase tracking-widest mb-3">Order Through Trenz</p>
                <h2 class="text-3xl font-bold text-white leading-snug">
                    A marketplace built<br>on personal trust.
                </h2>
                <p class="text-gray-400 mt-4 leading-relaxed text-sm max-w-xs">
                    Every order is coordinated by our admin — you buy, we handle it. No bots, no black boxes.
                </p>
            </div>

            <div class="space-y-4">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 bg-orange-500/15 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-white">Admin-protected orders</p>
                        <p class="text-xs text-gray-500 mt-0.5">Funds held securely until delivery confirmed</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 bg-orange-500/15 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-orange-400" fill="currentColor" viewBox="0 0 24 24"><path d="M11.944 17.97L4.58 13.62 11.943 24l7.37-10.38-7.372 4.35h.003zM12.056 0L4.69 12.223l7.365 4.354 7.365-4.35L12.056 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-white">Bitcoin payments</p>
                        <p class="text-xs text-gray-500 mt-0.5">Global, borderless, no bank required</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 bg-orange-500/15 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-white">Verified stores</p>
                        <p class="text-xs text-gray-500 mt-0.5">Every seller reviewed by our admin</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative z-10">
            <p class="text-xs text-gray-700">© {{ date('Y') }} Order Through Trenz</p>
        </div>
    </div>

    {{-- Right form panel --}}
    <div class="flex-1 flex flex-col justify-center px-6 py-12 lg:px-16">
        {{-- Mobile logo --}}
        <div class="lg:hidden mb-8 text-center">
            <a href="{{ url('/') }}">
                <img src="/logo.jpeg" alt="OTT" class="h-10 w-auto mx-auto">
            </a>
        </div>
        <div class="w-full max-w-md mx-auto">
            {{ $slot }}
        </div>
        <p class="text-center text-xs text-gray-400 mt-8">
            <a href="{{ route('page.terms') }}" class="hover:text-gray-600">Terms</a>
            <span class="mx-2">·</span>
            <a href="{{ route('page.privacy') }}" class="hover:text-gray-600">Privacy</a>
            <span class="mx-2">·</span>
            <a href="{{ route('page.contact') }}" class="hover:text-gray-600">Contact</a>
        </p>
    </div>

@livewireScripts
</body>
</html>
