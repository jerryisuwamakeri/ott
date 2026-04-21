@extends('layouts.app')
@section('title', 'My Profile — OTT')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-10" x-data="{ tab: '{{ session('status') === 'password-updated' ? 'security' : 'profile' }}' }">

    {{-- Page header --}}
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Account Settings</h1>
        <p class="text-sm text-gray-500 mt-1">Manage your personal information, security, and preferences.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

        {{-- ── Left sidebar card ─────────────────────────────────────────── --}}
        <div class="lg:col-span-1 space-y-4">

            {{-- Avatar + identity --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-5 text-center">
                <div class="relative inline-block mb-4">
                    <img src="{{ $user->avatar_url }}" class="w-20 h-20 rounded-2xl object-cover border-2 border-gray-100 mx-auto" alt="">
                    <span class="absolute -bottom-1 -right-1 w-5 h-5 bg-green-400 rounded-full border-2 border-white"></span>
                </div>
                <p class="font-bold text-gray-900 text-sm">{{ $user->name }}</p>
                <p class="text-xs text-gray-400 truncate mt-0.5">{{ $user->email }}</p>
                <span class="inline-flex mt-2 items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold
                    {{ $user->isAdmin() ? 'bg-red-50 text-red-600' : ($user->isSeller() ? 'bg-orange-50 text-orange-600' : 'bg-gray-100 text-gray-600') }}">
                    @if($user->isAdmin())
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 22 22"><circle cx="11" cy="11" r="11" fill="#1877F2"/><path d="M6.5 11.5L9.5 14.5L15.5 8" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Administrator
                    @elseif($user->isSeller())
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16"/></svg>
                        Seller
                    @else
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        Buyer
                    @endif
                </span>
                <p class="text-xs text-gray-400 mt-3">Member since {{ $user->created_at->format('M Y') }}</p>
            </div>

            {{-- Tab nav --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-2 space-y-0.5">
                <button @click="tab = 'profile'"
                        :class="tab === 'profile' ? 'bg-orange-50 text-orange-600 font-semibold' : 'text-gray-600 hover:bg-gray-50'"
                        class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm transition-colors text-left">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Profile Info
                </button>
                <button @click="tab = 'security'"
                        :class="tab === 'security' ? 'bg-orange-50 text-orange-600 font-semibold' : 'text-gray-600 hover:bg-gray-50'"
                        class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm transition-colors text-left">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Security
                </button>
                @if($user->isSeller() && $user->store)
                <button @click="tab = 'store'"
                        :class="tab === 'store' ? 'bg-orange-50 text-orange-600 font-semibold' : 'text-gray-600 hover:bg-gray-50'"
                        class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm transition-colors text-left">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                    My Store
                </button>
                @endif
                <button @click="tab = 'danger'"
                        :class="tab === 'danger' ? 'bg-red-50 text-red-600 font-semibold' : 'text-gray-500 hover:bg-gray-50'"
                        class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm transition-colors text-left">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Delete Account
                </button>
            </div>

            {{-- Quick stats --}}
            @if($user->isSeller() && $user->store)
            <div class="bg-white rounded-2xl border border-gray-100 p-4 space-y-3">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-widest">Store Stats</p>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Products</span>
                    <span class="text-sm font-bold text-gray-900">{{ $user->store->products()->count() }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Status</span>
                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $user->store->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                        {{ $user->store->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Verified</span>
                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $user->store->is_verified ? 'bg-blue-100 text-blue-600' : 'bg-gray-100 text-gray-500' }}">
                        {{ $user->store->is_verified ? '✓ Yes' : 'No' }}
                    </span>
                </div>
            </div>
            @elseif(!$user->isAdmin())
            <div class="bg-white rounded-2xl border border-gray-100 p-4 space-y-3">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-widest">Activity</p>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Total orders</span>
                    <span class="text-sm font-bold text-gray-900">{{ $user->orders()->count() }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Active chats</span>
                    <span class="text-sm font-bold text-gray-900">
                        {{ \App\Models\Conversation::where('participant_a_id', $user->id)->whereIn('status',['open','in_progress'])->count() }}
                    </span>
                </div>
            </div>
            @endif
        </div>

        {{-- ── Right content area ────────────────────────────────────────── --}}
        <div class="lg:col-span-3">

            {{-- Flash --}}
            @if(session('status') === 'profile-updated')
            <div class="mb-5 bg-green-50 border border-green-100 rounded-xl px-4 py-3 text-sm text-green-700 flex items-center gap-2">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                Profile updated successfully.
            </div>
            @endif
            @if(session('status') === 'password-updated')
            <div class="mb-5 bg-green-50 border border-green-100 rounded-xl px-4 py-3 text-sm text-green-700 flex items-center gap-2">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                Password updated successfully.
            </div>
            @endif

            {{-- ── PROFILE TAB ──────────────────────────────────────────── --}}
            <div x-show="tab === 'profile'">
                <div class="bg-white rounded-2xl border border-gray-100 p-6">
                    <h2 class="text-base font-bold text-gray-900 mb-6">Personal Information</h2>
                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
                        @csrf @method('PATCH')

                        {{-- Avatar upload --}}
                        <div class="flex items-center gap-5 pb-5 border-b border-gray-100">
                            <img src="{{ $user->avatar_url }}" id="avatar-preview" class="w-16 h-16 rounded-xl object-cover border border-gray-100" alt="">
                            <div>
                                <label class="cursor-pointer">
                                    <span class="btn-secondary text-xs px-4 py-2 rounded-lg inline-block">Change photo</span>
                                    <input type="file" name="avatar" accept="image/*" class="sr-only"
                                           onchange="document.getElementById('avatar-preview').src = URL.createObjectURL(this.files[0])">
                                </label>
                                <p class="text-xs text-gray-400 mt-1.5">JPG, PNG, WebP · Max 15MB</p>
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Full name <span class="text-red-400">*</span></label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent @error('name') border-red-300 @enderror">
                                @error('name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Username</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">@</span>
                                    <input type="text" name="username" value="{{ old('username', $user->username) }}"
                                           class="w-full border border-gray-200 rounded-xl pl-7 pr-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent @error('username') border-red-300 @enderror">
                                </div>
                                @error('username')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Email address <span class="text-red-400">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent @error('email') border-red-300 @enderror">
                            @error('email')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Role label (read-only display) --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Account type</label>
                            <div class="w-full border border-gray-100 rounded-xl px-4 py-3 text-sm bg-gray-50 text-gray-500 capitalize">
                                {{ $user->role }}
                                @if($user->isAdmin()) — Full platform access @endif
                                @if($user->isSeller()) — Can manage a store and products @endif
                                @if(!$user->isAdmin() && !$user->isSeller()) — Can browse and order @endif
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="btn-primary px-7 py-3 text-sm rounded-xl">Save changes</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- ── SECURITY TAB ─────────────────────────────────────────── --}}
            <div x-show="tab === 'security'" x-cloak>
                <div class="bg-white rounded-2xl border border-gray-100 p-6">
                    <h2 class="text-base font-bold text-gray-900 mb-1">Change Password</h2>
                    <p class="text-sm text-gray-500 mb-6">Use a strong password — at least 8 characters with a mix of letters, numbers, and symbols.</p>

                    <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                        @csrf @method('PUT')

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Current password</label>
                            <div class="relative" x-data="{ show: false }">
                                <input :type="show ? 'text' : 'password'" name="current_password" autocomplete="current-password"
                                       class="w-full border border-gray-200 rounded-xl px-4 py-3 pr-11 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500 @error('current_password', 'updatePassword') border-red-300 @enderror">
                                <button type="button" @click="show=!show" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </button>
                            </div>
                            @error('current_password', 'updatePassword')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div class="grid sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">New password</label>
                                <input type="password" name="password" autocomplete="new-password"
                                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500 @error('password', 'updatePassword') border-red-300 @enderror">
                                @error('password', 'updatePassword')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirm new password</label>
                                <input type="password" name="password_confirmation" autocomplete="new-password"
                                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500">
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="btn-primary px-7 py-3 text-sm rounded-xl">Update password</button>
                        </div>
                    </form>
                </div>

                {{-- Two-Factor Authentication --}}
                <div class="bg-white rounded-2xl border border-gray-100 p-6 mt-4">
                    <div class="flex items-center justify-between mb-1">
                        <h3 class="text-sm font-bold text-gray-900">Two-Factor Authentication</h3>
                        @if($user->two_factor_enabled)
                            <span class="text-xs font-semibold bg-green-100 text-green-700 px-2.5 py-1 rounded-full">Enabled</span>
                        @else
                            <span class="text-xs font-semibold bg-gray-100 text-gray-500 px-2.5 py-1 rounded-full">Disabled</span>
                        @endif
                    </div>
                    <p class="text-sm text-gray-500 mb-4">Add an extra layer of security to your account. You'll need an authenticator app (Google Authenticator, Authy, etc.)</p>
                    @if($user->two_factor_enabled)
                        <form method="POST" action="{{ route('2fa.disable') }}" onsubmit="return confirm('Disable 2FA? Your account will be less secure.')">
                            @csrf
                            <div class="mb-3">
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirm current password</label>
                                <input type="password" name="current_password" required
                                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500 @error('current_password') border-red-300 @enderror">
                                @error('current_password')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                            </div>
                            <button type="submit" class="text-sm font-semibold px-5 py-2.5 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 transition-colors">
                                Disable 2FA
                            </button>
                        </form>
                    @else
                        <a href="{{ route('2fa.setup') }}" class="inline-flex items-center gap-2 text-sm font-semibold px-5 py-2.5 rounded-xl bg-gray-900 text-white hover:bg-gray-700 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Set up 2FA
                        </a>
                    @endif
                </div>

                {{-- Account info --}}
                <div class="bg-white rounded-2xl border border-gray-100 p-6 mt-4">
                    <h3 class="text-sm font-bold text-gray-900 mb-4">Account information</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex items-center justify-between py-2 border-b border-gray-50">
                            <span class="text-gray-500">Last login</span>
                            <span class="text-gray-900 font-medium">{{ $user->last_seen_at?->diffForHumans() ?? 'Now' }}</span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-gray-50">
                            <span class="text-gray-500">Account created</span>
                            <span class="text-gray-900 font-medium">{{ $user->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between py-2">
                            <span class="text-gray-500">Account status</span>
                            <span class="text-xs font-semibold px-2 py-1 rounded-full {{ $user->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                                {{ $user->is_active ? 'Active' : 'Suspended' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── STORE TAB (seller only) ───────────────────────────────── --}}
            @if($user->isSeller() && $user->store)
            <div x-show="tab === 'store'" x-cloak>
                <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-4">
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-base font-bold text-gray-900">Store Details</h2>
                        <div class="flex gap-2">
                            <a href="{{ route('stores.show', $user->store) }}" class="btn-secondary text-xs px-3 py-2 rounded-lg">View live</a>
                            <a href="{{ route('stores.edit', $user->store) }}" class="btn-primary text-xs px-3 py-2 rounded-lg">Edit store</a>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl mb-5">
                        <img src="{{ $user->store->logo_url }}" class="w-14 h-14 rounded-xl object-cover border border-gray-200" alt="">
                        <div>
                            <div class="flex items-center gap-2">
                                <p class="font-bold text-gray-900">{{ $user->store->name }}</p>
                                @if($user->store->is_verified)
                                    <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 22 22"><circle cx="11" cy="11" r="11" fill="#1877F2"/><path d="M6.5 11.5L9.5 14.5L15.5 8" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                @endif
                            </div>
                            <p class="text-xs text-gray-500 mt-0.5">@{{ $user->store->slug }} · {{ $user->store->category ?? 'General' }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-2 sm:gap-4">
                        <div class="text-center p-3 bg-gray-50 rounded-xl">
                            <p class="text-2xl font-bold text-gray-900">{{ $user->store->products()->count() }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">Products</p>
                        </div>
                        <div class="text-center p-3 bg-gray-50 rounded-xl">
                            <p class="text-2xl font-bold {{ $user->store->is_active ? 'text-green-600' : 'text-red-500' }}">
                                {{ $user->store->is_active ? 'On' : 'Off' }}
                            </p>
                            <p class="text-xs text-gray-500 mt-0.5">Store status</p>
                        </div>
                        <div class="text-center p-3 bg-gray-50 rounded-xl">
                            <p class="text-2xl font-bold {{ $user->store->is_verified ? 'text-blue-500' : 'text-gray-400' }}">
                                {{ $user->store->is_verified ? '✓' : '✗' }}
                            </p>
                            <p class="text-xs text-gray-500 mt-0.5">Verified</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 p-6">
                    <h3 class="text-sm font-bold text-gray-900 mb-4">Subscription Status</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 rounded-xl {{ $user->store->activeSubscription ? 'bg-green-50 border border-green-100' : 'bg-red-50 border border-red-100' }}">
                            <div>
                                <p class="text-sm font-semibold {{ $user->store->activeSubscription ? 'text-green-800' : 'text-red-700' }}">Store Subscription</p>
                                <p class="text-xs mt-0.5 {{ $user->store->activeSubscription ? 'text-green-600' : 'text-red-500' }}">
                                    @if($user->store->activeSubscription)
                                        Active · Expires {{ $user->store->activeSubscription->expires_at->format('M d, Y') }}
                                    @else
                                        Not subscribed — store is inactive
                                    @endif
                                </p>
                            </div>
                            @if(!$user->store->activeSubscription)
                                <a href="{{ route('subscription.store', $user->store) }}" class="btn-primary text-xs px-3 py-1.5 rounded-lg">Subscribe</a>
                            @endif
                        </div>
                        <div class="flex items-center justify-between p-3 rounded-xl {{ $user->store->is_verified ? 'bg-blue-50 border border-blue-100' : 'bg-gray-50 border border-gray-100' }}">
                            <div>
                                <p class="text-sm font-semibold {{ $user->store->is_verified ? 'text-blue-700' : 'text-gray-700' }}">Verified Badge</p>
                                <p class="text-xs mt-0.5 {{ $user->store->is_verified ? 'text-blue-500' : 'text-gray-400' }}">
                                    {{ $user->store->is_verified ? 'Verified — badge shown on your store' : 'Not verified — $' . config('justinex.verification_monthly_fee', 10) . '/month' }}
                                </p>
                            </div>
                            @if(!$user->store->is_verified && $user->store->is_active)
                                <a href="{{ route('subscription.verification', $user->store) }}" class="btn-secondary text-xs px-3 py-1.5 rounded-lg">Get verified</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- ── DANGER TAB ───────────────────────────────────────────── --}}
            <div x-show="tab === 'danger'" x-cloak>
                <div class="bg-white rounded-2xl border border-red-100 p-6">
                    <h2 class="text-base font-bold text-red-600 mb-1">Delete Account</h2>
                    <p class="text-sm text-gray-500 mb-6">
                        Once your account is deleted, all data including orders, chats, and store information will be permanently removed. This cannot be undone.
                    </p>
                    <div x-data="{ confirm: false }">
                        <button @click="confirm = !confirm" class="px-5 py-2.5 text-sm font-semibold rounded-xl border-2 border-red-500 text-red-600 hover:bg-red-50 transition-colors">
                            I want to delete my account
                        </button>
                        <div x-show="confirm" x-transition class="mt-5 p-5 bg-red-50 border border-red-100 rounded-xl">
                            <p class="text-sm font-semibold text-red-700 mb-4">Enter your password to confirm deletion:</p>
                            <form method="POST" action="{{ route('profile.destroy') }}" class="space-y-4">
                                @csrf @method('DELETE')
                                <input type="password" name="password" required placeholder="Your current password"
                                       class="w-full border border-red-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                                @error('password', 'userDeletion')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3 rounded-xl text-sm transition-colors">
                                    Permanently delete my account
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
