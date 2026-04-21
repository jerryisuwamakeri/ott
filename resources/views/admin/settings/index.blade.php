@extends('layouts.admin')
@section('title', 'Platform Settings')

@section('content')
<div class="p-4 sm:p-6 max-w-3xl space-y-6">
    <h1 class="text-xl font-bold text-gray-900">Platform Settings</h1>

    @if(session('success'))<div class="bg-green-50 border border-green-200 text-green-700 text-sm rounded-xl px-4 py-3">{{ session('success') }}</div>@endif

    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
        @csrf @method('PATCH')

        {{-- Fees --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-5 space-y-4">
            <h2 class="font-semibold text-gray-700">Revenue & Fees</h2>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Platform Fee (%)</label>
                <input type="number" name="platform_fee_pct" value="{{ $settings['platform_fee_pct'] }}" min="0" max="50" step="0.5"
                       class="w-32 text-sm border border-gray-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400"/>
                <p class="text-xs text-gray-400 mt-1">Applied to order amounts when calculating admin revenue.</p>
            </div>
        </div>

        {{-- Announcement --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-5 space-y-4">
            <h2 class="font-semibold text-gray-700">Announcement Banner</h2>
            <div class="flex items-center gap-3">
                <input type="hidden" name="announcement_active" value="0">
                <input type="checkbox" name="announcement_active" id="ann_active" value="1" {{ $settings['announcement_active'] == '1' ? 'checked' : '' }} class="rounded">
                <label for="ann_active" class="text-sm text-gray-700">Show announcement banner sitewide</label>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                <input type="text" name="announcement_text" value="{{ $settings['announcement_text'] }}" maxlength="500"
                       class="w-full text-sm border border-gray-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400"/>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                <select name="announcement_type" class="text-sm border border-gray-200 rounded-xl px-3 py-2 focus:outline-none">
                    @foreach(['info','warning','success','error'] as $t)
                        <option value="{{ $t }}" {{ $settings['announcement_type'] === $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- User management --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-5 space-y-4">
            <h2 class="font-semibold text-gray-700">User Management</h2>
            <div class="flex items-center gap-3">
                <input type="hidden" name="require_seller_approval" value="0">
                <input type="checkbox" name="require_seller_approval" id="seller_approval" value="1" {{ $settings['require_seller_approval'] == '1' ? 'checked' : '' }} class="rounded">
                <label for="seller_approval" class="text-sm text-gray-700">Require admin approval for new seller registrations</label>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Spam Score Threshold (0–100)</label>
                <input type="number" name="spam_score_threshold" value="{{ $settings['spam_score_threshold'] }}" min="1" max="100"
                       class="w-24 text-sm border border-gray-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400"/>
                <p class="text-xs text-gray-400 mt-1">Users at or above this score are flagged as spam.</p>
            </div>
        </div>

        {{-- Stock --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-5 space-y-4">
            <h2 class="font-semibold text-gray-700">Inventory</h2>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Low Stock Alert Threshold</label>
                <input type="number" name="low_stock_threshold" value="{{ $settings['low_stock_threshold'] }}" min="0" max="100"
                       class="w-24 text-sm border border-gray-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400"/>
                <p class="text-xs text-gray-400 mt-1">Sellers are notified when product stock falls to or below this number.</p>
            </div>
        </div>

        <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white font-semibold px-6 py-2.5 rounded-xl transition-colors">Save Settings</button>
    </form>
</div>
@endsection
