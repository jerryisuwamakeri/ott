@extends('layouts.app')

@section('content')
{{-- Store Banner --}}
<div class="relative">
    @if($store->banner)
        <div class="h-48 bg-cover bg-center" style="background-image: url('{{ $store->banner_url }}')"></div>
    @else
        <div class="h-48 bg-gradient-to-r from-gray-800 to-gray-900"></div>
    @endif
    <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-white to-transparent"></div>
</div>

<div class="max-w-5xl mx-auto px-4 -mt-12 relative">
    {{-- Store Header --}}
    <div class="flex items-end gap-4 mb-6">
        <img src="{{ $store->logo_url }}" class="w-16 h-16 sm:w-24 sm:h-24 rounded-2xl border-4 border-white shadow-lg object-cover bg-white flex-shrink-0" alt="{{ $store->name }}">
        <div class="flex-1 pb-1 min-w-0">
            <div class="flex items-center gap-2 flex-wrap">
                <h1 class="text-xl sm:text-2xl font-black text-gray-900">{{ $store->name }}</h1>
                @if($store->is_verified)
                    <x-verified-badge class="w-6 h-6" />
                @endif
            </div>
            <p class="text-gray-500 text-sm">
                {{ $store->category ?? 'General Store' }} • {{ $store->products->count() }} products
                @if($store->followers_count ?? $store->followers()->count() > 0)
                    • {{ number_format($store->followers()->count()) }} followers
                @endif
                @if($store->reviews_count > 0)
                    • ★ {{ number_format($store->average_rating, 1) }}
                @endif
            </p>
        </div>
        @auth
            @if(!auth()->user()->isAdmin() && auth()->id() !== $store->user_id)
                @php $isFollowing = $store->isFollowedByAuthUser(); @endphp
                <form method="POST" action="{{ route('stores.follow', $store) }}" class="flex-shrink-0 pb-1">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 text-sm font-semibold px-4 py-2 rounded-xl border transition-colors
                                   {{ $isFollowing ? 'bg-orange-50 border-orange-200 text-orange-600 hover:bg-red-50 hover:border-red-200 hover:text-red-600' : 'bg-white border-gray-200 text-gray-600 hover:bg-orange-50 hover:border-orange-300 hover:text-orange-600' }}">
                        @if($isFollowing)
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.219l-.022.012-.007.004-.003.001a.752.752 0 01-.704 0l-.003-.001z"/></svg>
                            Following
                        @else
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            Follow
                        @endif
                    </button>
                </form>
            @endif
        @endauth
    </div>

    {{-- Holiday Mode Banner --}}
    @if($store->holiday_mode)
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6 flex items-start gap-3">
            <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <div>
                <p class="text-sm font-semibold text-amber-800">This store is currently on holiday</p>
                @if($store->holiday_message)
                    <p class="text-sm text-amber-700 mt-0.5">{{ $store->holiday_message }}</p>
                @else
                    <p class="text-sm text-amber-700 mt-0.5">Orders may be delayed. The seller will be back soon.</p>
                @endif
            </div>
        </div>
    @endif

    @if($store->description)
        <p class="text-gray-600 text-sm mb-8 max-w-2xl">{{ $store->description }}</p>
    @endif

    {{-- Products Grid --}}
    @if($store->products->isEmpty())
        <div class="text-center py-16 text-gray-400">
            <p>No products listed yet.</p>
        </div>
    @else
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
            @foreach($store->products as $product)
                <div class="bg-white rounded-2xl border overflow-hidden hover:shadow-lg transition-shadow group">
                    <a href="{{ route('products.show', $product) }}">
                        <div class="aspect-[4/5] overflow-hidden bg-gray-100">
                            <img src="{{ $product->first_image }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" alt="{{ $product->name }}">
                        </div>
                    </a>
                    <div class="p-3">
                        <a href="{{ route('products.show', $product) }}" class="font-semibold text-sm text-gray-900 hover:text-orange-500 line-clamp-2 block">{{ $product->name }}</a>
                        <div class="flex items-center justify-between mt-2">
                            <p class="font-bold text-gray-900">${{ number_format($product->price, 2) }}</p>
                            @auth
                                @if(!auth()->user()->isAdmin())
                                    <a href="{{ route('chat.order', $product) }}" class="btn-primary text-xs px-3 py-1.5">Order</a>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn-primary text-xs px-3 py-1.5">Order</a>
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Reviews --}}
    @php $reviews = $store->reviews()->with('user')->where('is_visible', true)->latest()->take(10)->get(); @endphp
    @if($reviews->count() > 0)
        <div class="mt-12">
            <div class="flex items-center gap-3 mb-5">
                <h2 class="text-lg font-bold text-gray-900">Reviews</h2>
                <span class="text-sm text-gray-400">{{ $reviews->count() }} review{{ $reviews->count() !== 1 ? 's' : '' }} · ★ {{ number_format($store->average_rating, 1) }}</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($reviews as $review)
                    <div class="bg-white rounded-xl border border-gray-100 p-4">
                        <div class="flex items-center gap-3 mb-2">
                            <img src="{{ $review->user->avatar_url }}" class="w-8 h-8 rounded-full object-cover" alt="">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-800 truncate">{{ $review->user->name }}</p>
                                <div class="flex items-center gap-0.5">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-3 h-3 {{ $i <= $review->rating ? 'text-amber-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                </div>
                            </div>
                            <span class="text-xs text-gray-400 flex-shrink-0">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        @if($review->comment)
                            <p class="text-sm text-gray-600 leading-relaxed">{{ $review->comment }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Leave a review (buyers with a completed order from this store) --}}
    @auth
        @if(!auth()->user()->isAdmin() && auth()->id() !== $store->user_id)
            @php
                $hasReviewed = \App\Models\Review::where('user_id', auth()->id())->where('store_id', $store->id)->exists();
                $canReview = !$hasReviewed; // simplified — full check in controller
            @endphp
            @if($canReview)
                <div class="mt-8 bg-gray-50 rounded-2xl border border-gray-100 p-5">
                    <h3 class="text-sm font-bold text-gray-800 mb-3">Leave a Review</h3>
                    <form method="POST" action="{{ route('reviews.store') }}" x-data="{ rating: 5 }">
                        @csrf
                        <input type="hidden" name="store_id" value="{{ $store->id }}">
                        <input type="hidden" name="rating" :value="rating">
                        <div class="flex items-center gap-1 mb-3">
                            @for($i = 1; $i <= 5; $i++)
                                <button type="button" @click="rating = {{ $i }}"
                                        class="transition-colors">
                                    <svg class="w-6 h-6" :class="rating >= {{ $i }} ? 'text-amber-400' : 'text-gray-200'" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                </button>
                            @endfor
                        </div>
                        <textarea name="comment" rows="3" placeholder="Share your experience with this store…"
                                  class="w-full text-sm border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-400 resize-none mb-3"></textarea>
                        <button type="submit" class="btn-primary text-sm px-5 py-2.5 rounded-xl">Submit Review</button>
                    </form>
                </div>
            @endif
        @endif
    @endauth
</div>
@endsection
