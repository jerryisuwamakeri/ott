<x-guest-layout>

    <div class="mb-7">
        <h1 class="text-2xl font-bold text-gray-900">Create your account</h1>
        <p class="text-sm text-gray-500 mt-1">Free to join. Buy from verified sellers worldwide.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5" x-data="{ role: '{{ old('role', 'buyer') }}' }">
        @csrf

        {{-- Role Picker --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">I want to…</label>
            <div class="grid grid-cols-2 gap-3">
                <label class="relative cursor-pointer" @click="role = 'buyer'">
                    <input type="radio" name="role" value="buyer" class="sr-only" :checked="role === 'buyer'">
                    <div class="border-2 rounded-xl p-4 text-center transition-all select-none"
                         :class="role === 'buyer' ? 'border-orange-500 bg-orange-50' : 'border-gray-200 hover:border-gray-300 bg-white'">
                        <div class="w-9 h-9 rounded-xl mx-auto mb-2 flex items-center justify-center"
                             :class="role === 'buyer' ? 'bg-orange-500' : 'bg-gray-100'">
                            <svg class="w-4 h-4" :class="role === 'buyer' ? 'text-white' : 'text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        </div>
                        <p class="text-sm font-semibold" :class="role === 'buyer' ? 'text-orange-600' : 'text-gray-700'">Buy</p>
                        <p class="text-xs mt-0.5" :class="role === 'buyer' ? 'text-orange-400' : 'text-gray-400'">Browse & order</p>
                    </div>
                </label>
                <label class="relative cursor-pointer" @click="role = 'seller'">
                    <input type="radio" name="role" value="seller" class="sr-only" :checked="role === 'seller'">
                    <div class="border-2 rounded-xl p-4 text-center transition-all select-none"
                         :class="role === 'seller' ? 'border-orange-500 bg-orange-50' : 'border-gray-200 hover:border-gray-300 bg-white'">
                        <div class="w-9 h-9 rounded-xl mx-auto mb-2 flex items-center justify-center"
                             :class="role === 'seller' ? 'bg-orange-500' : 'bg-gray-100'">
                            <svg class="w-4 h-4" :class="role === 'seller' ? 'text-white' : 'text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                        </div>
                        <p class="text-sm font-semibold" :class="role === 'seller' ? 'text-orange-600' : 'text-gray-700'">Sell</p>
                        <p class="text-xs mt-0.5" :class="role === 'seller' ? 'text-orange-400' : 'text-gray-400'">Open a store</p>
                    </div>
                </label>
            </div>
            @error('role')
                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Full Name --}}
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Full name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}"
                   required autofocus autocomplete="name"
                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition @error('name') border-red-300 bg-red-50 @enderror"
                   placeholder="John Doe">
            @error('name')
                <p class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   required autocomplete="username"
                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition @error('email') border-red-300 bg-red-50 @enderror"
                   placeholder="you@example.com">
            @error('email')
                <p class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Store name (seller only) --}}
        <div x-show="role === 'seller'" x-transition>
            <label for="store_name" class="block text-sm font-medium text-gray-700 mb-1.5">
                Store name
                <span class="text-gray-400 font-normal">(you can change this later)</span>
            </label>
            <input id="store_name" type="text" name="store_name" value="{{ old('store_name') }}"
                   :required="role === 'seller'"
                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition @error('store_name') border-red-300 bg-red-50 @enderror"
                   placeholder="My Awesome Store">
            @error('store_name')
                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
            <div class="relative" x-data="{ show: false }">
                <input id="password" :type="show ? 'text' : 'password'" name="password"
                       required autocomplete="new-password"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 pr-11 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition @error('password') border-red-300 bg-red-50 @enderror"
                       placeholder="Min. 8 characters">
                <button type="button" @click="show = !show"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <svg x-show="show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Confirm Password --}}
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1.5">Confirm password</label>
            <div class="relative" x-data="{ show: false }">
                <input id="password_confirmation" :type="show ? 'text' : 'password'" name="password_confirmation"
                       required autocomplete="new-password"
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 pr-11 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition @error('password_confirmation') border-red-300 bg-red-50 @enderror"
                       placeholder="Re-enter your password">
                <button type="button" @click="show = !show"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <svg x-show="show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                </button>
            </div>
            @error('password_confirmation')
                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Terms note --}}
        <p class="text-xs text-gray-400 leading-relaxed">
            By creating an account you agree to our
            <a href="{{ route('page.terms') }}" class="text-orange-500 hover:text-orange-600">Terms of Service</a>
            and
            <a href="{{ route('page.privacy') }}" class="text-orange-500 hover:text-orange-600">Privacy Policy</a>.
        </p>

        {{-- Submit --}}
        <button type="submit"
                class="w-full btn-primary py-3 text-sm font-semibold rounded-xl">
            Create account
        </button>

        <p class="text-center text-sm text-gray-500">
            Already have an account?
            <a href="{{ route('login') }}" class="text-orange-500 hover:text-orange-600 font-semibold">Sign in</a>
        </p>
    </form>

</x-guest-layout>
