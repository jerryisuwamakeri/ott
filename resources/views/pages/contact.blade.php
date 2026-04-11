@extends('layouts.app')

@section('title', 'Contact Us — OTT Order Through Trenz')
@section('meta_description', 'Get in touch with OTT. We\'re here to help with your orders, store questions, or anything else.')

@section('content')

{{-- Hero --}}
<section class="bg-white pt-16 pb-12 border-b border-gray-100">
    <div class="max-w-3xl mx-auto px-6 text-center">
        <p class="section-label">Get In Touch</p>
        <h1 class="text-4xl font-bold text-gray-900 mb-4">We'd love to hear from you</h1>
        <p class="text-gray-500">Order issue, store question, or just want to say hi — we're here.</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-5xl mx-auto px-6">
        <div class="grid md:grid-cols-3 gap-10">

            {{-- Info Cards --}}
            <div class="space-y-5">
                <div class="bg-gray-50 rounded-2xl p-6">
                    <div class="w-10 h-10 bg-orange-500 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-1">Order Support</h3>
                    <p class="text-sm text-gray-500">For active order issues, use your order chat — admin responds fastest there.</p>
                </div>
                <div class="bg-gray-50 rounded-2xl p-6">
                    <div class="w-10 h-10 bg-orange-500 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-1">Email</h3>
                    <p class="text-sm text-gray-500">noreply@justinex.com<br>We reply within 24 hours.</p>
                </div>
                <div class="bg-gray-50 rounded-2xl p-6">
                    <div class="w-10 h-10 bg-orange-500 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-1">Response Time</h3>
                    <p class="text-sm text-gray-500">Usually within a few hours. We aim to respond to all messages same day.</p>
                </div>
            </div>

            {{-- Contact Form --}}
            <div class="md:col-span-2">
                <form method="POST" action="{{ route('page.contact.submit') }}" class="space-y-5">
                    @csrf

                    @if(session('success'))
                        <div class="bg-green-50 border border-green-100 rounded-xl px-4 py-3 text-green-700 text-sm flex items-center gap-2">
                            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="grid sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Your Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent @error('name') border-red-300 @enderror"
                                   placeholder="John Doe">
                            @error('name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent @error('email') border-red-300 @enderror"
                                   placeholder="you@example.com">
                            @error('email')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Subject</label>
                        <input type="text" name="subject" value="{{ old('subject') }}" required
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent @error('subject') border-red-300 @enderror"
                               placeholder="How can we help?">
                        @error('subject')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Message</label>
                        <textarea name="message" rows="6" required
                                  class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent resize-none @error('message') border-red-300 @enderror"
                                  placeholder="Describe your question or issue in detail...">{{ old('message') }}</textarea>
                        @error('message')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="btn-primary w-full py-3 text-sm">
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection
