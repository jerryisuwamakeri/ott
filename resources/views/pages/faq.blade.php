@extends('layouts.app')

@section('title', 'FAQ — OTT Order Through Trenz')
@section('meta_description', 'Frequently asked questions about how OTT works — buying, selling, Bitcoin payments, subscriptions, and more.')

@section('content')

{{-- Hero --}}
<section class="bg-white pt-16 pb-12 border-b border-gray-100">
    <div class="max-w-3xl mx-auto px-6 text-center">
        <p class="section-label">Help Center</p>
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Frequently asked questions</h1>
        <p class="text-gray-500">Everything you need to know about buying, selling, and paying on OTT.</p>
    </div>
</section>

{{-- FAQ Body --}}
<section class="py-16 bg-white">
    <div class="max-w-3xl mx-auto px-6" x-data="{ open: null }">

        {{-- Section: Buying --}}
        <h2 class="text-xs font-semibold text-orange-500 uppercase tracking-widest mb-5">Buying</h2>
        <div class="space-y-3 mb-12">

            <div class="border border-gray-100 rounded-xl overflow-hidden">
                <button @click="open = open === 'b0' ? null : 'b0'"
                        class="w-full flex items-center justify-between px-5 py-4 text-left text-sm font-medium text-gray-900 hover:bg-gray-50 transition-colors">
                    <span>How do I place an order?</span>
                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0 transition-transform duration-200" :class="open === 'b0' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open === 'b0'" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="px-5 pb-5 pt-3 text-sm text-gray-500 leading-relaxed border-t border-gray-50">
                    Browse the marketplace, click on any product, and hit the "Order" button. This opens a direct chat with our admin. Describe what you need, and admin will coordinate with the right seller on your behalf.
                </div>
            </div>

            <div class="border border-gray-100 rounded-xl overflow-hidden">
                <button @click="open = open === 'b1' ? null : 'b1'"
                        class="w-full flex items-center justify-between px-5 py-4 text-left text-sm font-medium text-gray-900 hover:bg-gray-50 transition-colors">
                    <span>Is it safe to buy on OTT?</span>
                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0 transition-transform duration-200" :class="open === 'b1' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open === 'b1'" x-transition class="px-5 pb-5 pt-3 text-sm text-gray-500 leading-relaxed border-t border-gray-50">
                    Yes. Our admin acts as an escrow intermediary — you send payment to the admin's Bitcoin wallet, and funds are only released to the seller after your order is confirmed delivered. You are never exposed to an unknown seller's wallet directly.
                </div>
            </div>

            <div class="border border-gray-100 rounded-xl overflow-hidden">
                <button @click="open = open === 'b2' ? null : 'b2'"
                        class="w-full flex items-center justify-between px-5 py-4 text-left text-sm font-medium text-gray-900 hover:bg-gray-50 transition-colors">
                    <span>What if my order doesn't arrive?</span>
                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0 transition-transform duration-200" :class="open === 'b2' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open === 'b2'" x-transition class="px-5 pb-5 pt-3 text-sm text-gray-500 leading-relaxed border-t border-gray-50">
                    Contact admin immediately through your order chat. Admin will investigate with the seller. If the seller cannot fulfill the order, your payment will be refunded in Bitcoin.
                </div>
            </div>

            <div class="border border-gray-100 rounded-xl overflow-hidden">
                <button @click="open = open === 'b3' ? null : 'b3'"
                        class="w-full flex items-center justify-between px-5 py-4 text-left text-sm font-medium text-gray-900 hover:bg-gray-50 transition-colors">
                    <span>Can I order from multiple stores at once?</span>
                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0 transition-transform duration-200" :class="open === 'b3' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open === 'b3'" x-transition class="px-5 pb-5 pt-3 text-sm text-gray-500 leading-relaxed border-t border-gray-50">
                    Each product order opens a separate chat thread with admin. For multiple items, simply open multiple order chats or mention all items in one chat and admin will coordinate.
                </div>
            </div>

            <div class="border border-gray-100 rounded-xl overflow-hidden">
                <button @click="open = open === 'b4' ? null : 'b4'"
                        class="w-full flex items-center justify-between px-5 py-4 text-left text-sm font-medium text-gray-900 hover:bg-gray-50 transition-colors">
                    <span>Do I need an account to buy?</span>
                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0 transition-transform duration-200" :class="open === 'b4' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open === 'b4'" x-transition class="px-5 pb-5 pt-3 text-sm text-gray-500 leading-relaxed border-t border-gray-50">
                    Yes, a free buyer account is required so admin can track your orders and send updates. Registration takes under a minute.
                </div>
            </div>

        </div>

        {{-- Section: Selling --}}
        <h2 class="text-xs font-semibold text-orange-500 uppercase tracking-widest mb-5">Selling</h2>
        <div class="space-y-3 mb-12">

            <div class="border border-gray-100 rounded-xl overflow-hidden">
                <button @click="open = open === 's0' ? null : 's0'"
                        class="w-full flex items-center justify-between px-5 py-4 text-left text-sm font-medium text-gray-900 hover:bg-gray-50 transition-colors">
                    <span>How do I open a store on OTT?</span>
                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0 transition-transform duration-200" :class="open === 's0' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open === 's0'" x-transition class="px-5 pb-5 pt-3 text-sm text-gray-500 leading-relaxed border-t border-gray-50">
                    Create a free account and choose "Sell" during registration. Your store is set up automatically. Activate it with a monthly subscription to start receiving orders.
                </div>
            </div>

            <div class="border border-gray-100 rounded-xl overflow-hidden">
                <button @click="open = open === 's1' ? null : 's1'"
                        class="w-full flex items-center justify-between px-5 py-4 text-left text-sm font-medium text-gray-900 hover:bg-gray-50 transition-colors">
                    <span>How much does a seller subscription cost?</span>
                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0 transition-transform duration-200" :class="open === 's1' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open === 's1'" x-transition class="px-5 pb-5 pt-3 text-sm text-gray-500 leading-relaxed border-t border-gray-50">
                    A store subscription costs ${{ config('justinex.store_monthly_fee', 15) }}/month, payable in Bitcoin. This keeps your store visible on the marketplace and lets admin route orders to you.
                </div>
            </div>

            <div class="border border-gray-100 rounded-xl overflow-hidden">
                <button @click="open = open === 's2' ? null : 's2'"
                        class="w-full flex items-center justify-between px-5 py-4 text-left text-sm font-medium text-gray-900 hover:bg-gray-50 transition-colors">
                    <span>How do I get paid as a seller?</span>
                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0 transition-transform duration-200" :class="open === 's2' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open === 's2'" x-transition class="px-5 pb-5 pt-3 text-sm text-gray-500 leading-relaxed border-t border-gray-50">
                    Admin collects payment from the buyer, then pays you via Bitcoin after delivery is confirmed. The payout is the order total minus our {{ config('justinex.platform_fee_percent', 10) }}% platform fee.
                </div>
            </div>

            <div class="border border-gray-100 rounded-xl overflow-hidden">
                <button @click="open = open === 's3' ? null : 's3'"
                        class="w-full flex items-center justify-between px-5 py-4 text-left text-sm font-medium text-gray-900 hover:bg-gray-50 transition-colors">
                    <span>What is the verified badge?</span>
                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0 transition-transform duration-200" :class="open === 's3' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open === 's3'" x-transition class="px-5 pb-5 pt-3 text-sm text-gray-500 leading-relaxed border-t border-gray-50">
                    The verified badge signals to buyers that your store has been reviewed and trusted by OTT. You can get verified through a paid verification subscription (${{ config('justinex.verification_monthly_fee', 10) }}/month) or admin may grant it manually based on your track record.
                </div>
            </div>

            <div class="border border-gray-100 rounded-xl overflow-hidden">
                <button @click="open = open === 's4' ? null : 's4'"
                        class="w-full flex items-center justify-between px-5 py-4 text-left text-sm font-medium text-gray-900 hover:bg-gray-50 transition-colors">
                    <span>Can I add multiple products to my store?</span>
                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0 transition-transform duration-200" :class="open === 's4' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open === 's4'" x-transition class="px-5 pb-5 pt-3 text-sm text-gray-500 leading-relaxed border-t border-gray-50">
                    Yes. From your seller dashboard, add as many products as you want — each with photos, description, price, and category. Products appear in the marketplace immediately after publishing.
                </div>
            </div>

        </div>

        {{-- Section: Payments --}}
        <h2 class="text-xs font-semibold text-orange-500 uppercase tracking-widest mb-5">Bitcoin Payments</h2>
        <div class="space-y-3 mb-12">

            <div class="border border-gray-100 rounded-xl overflow-hidden">
                <button @click="open = open === 'p0' ? null : 'p0'"
                        class="w-full flex items-center justify-between px-5 py-4 text-left text-sm font-medium text-gray-900 hover:bg-gray-50 transition-colors">
                    <span>Why does OTT use Bitcoin?</span>
                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0 transition-transform duration-200" :class="open === 'p0' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open === 'p0'" x-transition class="px-5 pb-5 pt-3 text-sm text-gray-500 leading-relaxed border-t border-gray-50">
                    Bitcoin is global, borderless, and requires no bank account. It lets OTT serve buyers and sellers anywhere in the world without friction from banking restrictions or high payment processing fees.
                </div>
            </div>

            <div class="border border-gray-100 rounded-xl overflow-hidden">
                <button @click="open = open === 'p1' ? null : 'p1'"
                        class="w-full flex items-center justify-between px-5 py-4 text-left text-sm font-medium text-gray-900 hover:bg-gray-50 transition-colors">
                    <span>How do I pay with Bitcoin?</span>
                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0 transition-transform duration-200" :class="open === 'p1' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open === 'p1'" x-transition class="px-5 pb-5 pt-3 text-sm text-gray-500 leading-relaxed border-t border-gray-50">
                    After confirming your order with admin in chat, admin will share a Bitcoin wallet address and the exact amount in BTC. Send from any Bitcoin wallet, then paste your transaction hash (TX ID) into the chat to confirm payment.
                </div>
            </div>

            <div class="border border-gray-100 rounded-xl overflow-hidden">
                <button @click="open = open === 'p2' ? null : 'p2'"
                        class="w-full flex items-center justify-between px-5 py-4 text-left text-sm font-medium text-gray-900 hover:bg-gray-50 transition-colors">
                    <span>How long do Bitcoin payments take to confirm?</span>
                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0 transition-transform duration-200" :class="open === 'p2' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open === 'p2'" x-transition class="px-5 pb-5 pt-3 text-sm text-gray-500 leading-relaxed border-t border-gray-50">
                    Typically 10–60 minutes depending on network congestion. Admin monitors the blockchain and will confirm once the transaction has sufficient confirmations.
                </div>
            </div>

            <div class="border border-gray-100 rounded-xl overflow-hidden">
                <button @click="open = open === 'p3' ? null : 'p3'"
                        class="w-full flex items-center justify-between px-5 py-4 text-left text-sm font-medium text-gray-900 hover:bg-gray-50 transition-colors">
                    <span>Are refunds possible?</span>
                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0 transition-transform duration-200" :class="open === 'p3' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open === 'p3'" x-transition class="px-5 pb-5 pt-3 text-sm text-gray-500 leading-relaxed border-t border-gray-50">
                    If an order cannot be fulfilled, admin will refund your Bitcoin payment. Please note: Bitcoin network fees are non-refundable and may be deducted from the refund amount.
                </div>
            </div>

        </div>

        {{-- Still have questions --}}
        <div class="bg-orange-50 rounded-2xl p-8 text-center border border-orange-100">
            <h3 class="font-semibold text-gray-900 mb-2">Still have questions?</h3>
            <p class="text-sm text-gray-500 mb-5">Our admin is happy to help. Reach out directly.</p>
            <a href="{{ route('page.contact') }}" class="btn-primary px-6 py-2.5 text-sm inline-block rounded-lg">Contact Us</a>
        </div>
    </div>
</section>

@endsection
