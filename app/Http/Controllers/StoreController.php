<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Services\ActivityLogger;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StoreController extends Controller
{
    public function index()
    {
        $stores = Store::with('user')
            ->where('is_active', true)
            ->withCount('products')
            ->paginate(20);
        return view('stores.index', compact('stores'));
    }

    public function show(Store $store)
    {
        $store->load(['user', 'products' => fn($q) => $q->where('is_active', true)->where('in_stock', true)]);
        return view('stores.show', compact('store'));
    }

    public function create()
    {
        if (auth()->user()->store) {
            return redirect()->route('seller.dashboard')->with('info', 'You already have a store.');
        }
        return view('stores.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
            'category'    => 'nullable|string|max:50',
            'email'       => 'nullable|email',
            'location'    => 'nullable|string|max:200',
            'logo'        => 'nullable|image|max:15360',
            'banner'      => 'nullable|image|max:15360',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('stores/logos', 'public');
        }
        if ($request->hasFile('banner')) {
            $data['banner'] = $request->file('banner')->store('stores/banners', 'public');
        }

        $data['user_id']  = auth()->id();
        $data['is_active']= false; // inactive until subscription paid

        $store = Store::create($data);
        auth()->user()->update(['role' => 'seller']);

        app(NotificationService::class)->sendWelcomeEmail(
            auth()->user(),
            $store->name,
            route('subscription.store', $store)
        );

        ActivityLogger::store('created', "Created new store \"{$store->name}\"", $store);

        return redirect()->route('subscription.store', $store)
            ->with('success', 'Store created! Now subscribe to activate it.');
    }

    public function edit(Store $store)
    {
        abort_unless(auth()->user()->isAdmin(), 403, 'Only admin can edit store details.');
        return view('stores.edit', compact('store'));
    }

    public function update(Request $request, Store $store)
    {
        abort_unless(auth()->user()->isAdmin(), 403, 'Only admin can edit store details.');

        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
            'category'    => 'nullable|string|max:50',
            'email'       => 'nullable|email',
            'location'    => 'nullable|string|max:200',
            'logo'        => 'nullable|image|max:15360',
            'banner'      => 'nullable|image|max:15360',
        ]);

        // Slug is permanent — never update it
        unset($data['slug']);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('stores/logos', 'public');
        }
        if ($request->hasFile('banner')) {
            $data['banner'] = $request->file('banner')->store('stores/banners', 'public');
        }

        $store->update($data);

        ActivityLogger::store('updated', "Updated store \"{$store->name}\"", $store);

        return back()->with('success', 'Store updated successfully.');
    }

    public function sellerDashboard()
    {
        $store = auth()->user()->store;
        if (!$store) return redirect()->route('stores.create');

        $store->load([
            'products',
            'activeSubscription',
            'verificationSubscription',
            'activeVerification',
        ]);

        // Orders are tracked as buyer_admin Conversations tied to this store
        $baseQuery = fn() => \App\Models\Conversation::where('store_id', $store->id)
            ->where('type', 'buyer_admin');

        $recentOrders = $baseQuery()
            ->with(['buyer' => fn($q) => $q->select('id','name','email'), 'product'])
            ->orderByDesc('last_message_at')
            ->take(10)
            ->get();

        $stats = [
            'total_products'   => $store->products()->count(),
            'in_stock'         => $store->products()->where('in_stock', true)->count(),
            'total_orders'     => $baseQuery()->count(),
            'completed_orders' => $baseQuery()->where('status', 'completed')->count(),
            'total_earnings'   => 0, // payouts are settled manually by admin via BTC
            'pending_orders'   => $baseQuery()->whereIn('status', ['open', 'awaiting_seller', 'in_progress', 'awaiting_payment'])->count(),
        ];

        // Orders last 6 months for chart
        $ordersChart = collect(range(5, 0))->map(function ($monthsAgo) use ($store, $baseQuery) {
            $date = now()->subMonths($monthsAgo);
            return [
                'month' => $date->format('M'),
                'count' => $baseQuery()
                            ->whereYear('created_at', $date->year)
                            ->whereMonth('created_at', $date->month)
                            ->count(),
            ];
        });

        return view('seller.dashboard', compact('store', 'recentOrders', 'stats', 'ordersChart'));
    }

    public function toggleHoliday(Request $request, Store $store)
    {
        abort_unless($store->user_id === auth()->id(), 403);
        $request->validate(['holiday_message' => 'nullable|string|max:300']);

        $store->update([
            'holiday_mode'    => !$store->holiday_mode,
            'holiday_message' => $request->holiday_message,
        ]);

        $state = $store->holiday_mode ? 'enabled' : 'disabled';
        ActivityLogger::store('holiday_mode', "Holiday mode {$state} for store \"{$store->name}\"", $store);

        return back()->with('success', "Holiday mode {$state}.");
    }

    public function updateSlug(Request $request, Store $store)
    {
        abort_unless($store->user_id === auth()->id() || auth()->user()->isAdmin(), 403);
        $request->validate([
            'custom_slug' => ['nullable', 'string', 'max:100', 'alpha_dash',
                \Illuminate\Validation\Rule::unique('stores', 'custom_slug')->ignore($store->id),
                \Illuminate\Validation\Rule::unique('stores', 'slug')->ignore($store->id),
            ],
        ]);

        $store->update(['custom_slug' => $request->custom_slug ?: null]);

        return back()->with('success', 'Store URL updated.');
    }

    public function bulkProductAction(Request $request)
    {
        $store = auth()->user()->store;
        abort_unless($store, 403);

        $request->validate([
            'action'      => 'required|in:activate,deactivate,delete',
            'product_ids' => 'required|array',
            'product_ids.*' => 'integer',
        ]);

        $products = \App\Models\Product::whereIn('id', $request->product_ids)
            ->where('store_id', $store->id)
            ->get();

        match($request->action) {
            'activate'   => $products->each(fn($p) => $p->update(['is_active' => true])),
            'deactivate' => $products->each(fn($p) => $p->update(['is_active' => false])),
            'delete'     => $products->each(fn($p) => $p->delete()),
        };

        return back()->with('success', ucfirst($request->action) . "d {$products->count()} product(s).");
    }
}
