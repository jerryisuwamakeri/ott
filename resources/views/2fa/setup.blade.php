@extends('layouts.app')
@section('title', 'Set Up 2FA')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-gray-100 p-8 space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Two-Factor Authentication</h1>
            <p class="text-sm text-gray-400 mt-1">Scan the QR code with your authenticator app (Google Authenticator, Authy, etc.)</p>
        </div>

        {{-- QR Code (server-generated, no external requests) --}}
        <div class="flex justify-center">
            <div class="rounded-xl border border-gray-200 p-3 bg-white inline-block">
                @if(str_starts_with($qrCode, '<'))
                    {!! $qrCode !!}
                @else
                    <img src="{{ $qrCode }}" alt="QR Code" class="w-48 h-48">
                @endif
            </div>
        </div>

        <div>
            <p class="text-xs text-gray-400 mb-1 font-medium uppercase tracking-wide">Manual entry key</p>
            <code class="block text-sm bg-gray-50 rounded-xl px-4 py-3 text-gray-700 tracking-widest break-all">{{ $secret }}</code>
        </div>

        <form action="{{ route('2fa.enable') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Verification Code</label>
                <input type="text" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required autofocus
                       placeholder="000000"
                       class="w-full text-center text-2xl tracking-widest border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-400 @error('code') border-red-300 @enderror"/>
                @error('code')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3 rounded-xl transition-colors">Enable 2FA</button>
        </form>
    </div>
</div>
@endsection
