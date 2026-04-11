<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\StoreCurrencyRequest;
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
            'phone'       => 'nullable|string|max:20',
            'whatsapp'    => 'nullable|string|max:20',
            'email'       => 'nullable|email',
            'location'    => 'nullable|string|max:200',
            'logo'        => 'nullable|image|max:2048',
            'banner'      => 'nullable|image|max:4096',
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

        return redirect()->route('subscription.store', $store)
            ->with('success', 'Store created! Now subscribe to activate it.');
    }

    public function edit(Store $store)
    {
        $this->authorize('update', $store);
        return view('stores.edit', compact('store'));
    }

    public function update(Request $request, Store $store)
    {
        $this->authorize('update', $store);

        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
            'category'    => 'nullable|string|max:50',
            'phone'       => 'nullable|string|max:20',
            'whatsapp'    => 'nullable|string|max:20',
            'email'       => 'nullable|email',
            'location'    => 'nullable|string|max:200',
            'logo'        => 'nullable|image|max:2048',
            'banner'      => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('stores/logos', 'public');
        }
        if ($request->hasFile('banner')) {
            $data['banner'] = $request->file('banner')->store('stores/banners', 'public');
        }

        $store->update($data);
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

        $recentOrders = \App\Models\Order::where('store_id', $store->id)
            ->with('buyer')
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        $stats = [
            'total_products'   => $store->products()->count(),
            'in_stock'         => $store->products()->where('in_stock', true)->count(),
            'total_orders'     => \App\Models\Order::where('store_id', $store->id)->count(),
            'completed_orders' => \App\Models\Order::where('store_id', $store->id)->where('status', 'completed')->count(),
            'total_earnings'   => \App\Models\Order::where('store_id', $store->id)->where('status', 'completed')->sum('seller_payout'),
            'pending_orders'   => \App\Models\Order::where('store_id', $store->id)->whereIn('status', ['pending','payment_received','in_progress'])->count(),
        ];

        // Orders last 6 months for chart
        $ordersChart = collect(range(5, 0))->map(function ($monthsAgo) use ($store) {
            $date = now()->subMonths($monthsAgo);
            return [
                'month' => $date->format('M'),
                'count' => \App\Models\Order::where('store_id', $store->id)
                            ->whereYear('created_at', $date->year)
                            ->whereMonth('created_at', $date->month)
                            ->count(),
            ];
        });

        $pendingCurrencyRequest = $store->pendingCurrencyRequest;

        return view('seller.dashboard', compact('store', 'recentOrders', 'stats', 'ordersChart', 'pendingCurrencyRequest'));
    }

    public function currencyRequest(Request $request, Store $store)
    {
        // Only the store owner can submit
        if (auth()->id() !== $store->user_id) {
            abort(403);
        }

        // Block if there's already a pending request
        if ($store->pendingCurrencyRequest()->exists()) {
            return back()->with('error', 'You already have a pending currency change request.');
        }

        $request->validate([
            'currencies' => ['required', 'array', 'min:1'],
            'currencies.*' => ['string', 'in:BTC,USDT,ETH,LTC,BNB,XRP,SOL,DOGE'],
        ]);

        $currencyRequest = StoreCurrencyRequest::create([
            'store_id'             => $store->id,
            'current_currencies'   => $store->accepted_currencies ?? ['BTC'],
            'requested_currencies' => $request->currencies,
            'status'               => 'pending',
        ]);

        // Notify all admins
        app(NotificationService::class)->notifyCurrencyRequestSubmitted($store, $currencyRequest);

        return back()->with('success', 'Currency change request submitted. Admin will review shortly.');
    }
}
