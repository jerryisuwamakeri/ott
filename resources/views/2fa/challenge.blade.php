@extends('layouts.app')
@section('title', 'Two-Factor Verification')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-gray-100 p-8 space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Two-Factor Verification</h1>
            <p class="text-sm text-gray-400 mt-1">Enter the 6-digit code from your authenticator app, or one of your recovery codes.</p>
        </div>

        <form action="{{ route('2fa.verify') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <input type="text" name="code" inputmode="numeric" required autofocus
                       placeholder="000000 or recovery code"
                       class="w-full text-center text-xl tracking-widest border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-400 @error('code') border-red-300 @enderror"/>
                @error('code')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="w-full bg-gray-900 hover:bg-gray-700 text-white font-semibold py-3 rounded-xl transition-colors">Verify</button>
        </form>
    </div>
</div>
@endsection
