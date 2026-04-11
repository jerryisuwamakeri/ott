<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\StoreCurrencyRequest;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    public const ALL_CURRENCIES = ['BTC', 'USDT', 'ETH', 'LTC', 'BNB', 'XRP', 'SOL', 'DOGE'];

    public function index()
    {
        $pending  = StoreCurrencyRequest::with('store.user')
            ->where('status', 'pending')
            ->latest()
            ->get();

        $history = StoreCurrencyRequest::with('store.user', 'reviewer')
            ->whereIn('status', ['approved', 'rejected'])
            ->latest('reviewed_at')
            ->take(20)
            ->get();

        $stores = Store::with('user')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $allCurrencies = self::ALL_CURRENCIES;

        return view('admin.currencies.index', compact('pending', 'history', 'stores', 'allCurrencies'));
    }

    public function setCurrencies(Request $request, Store $store)
    {
        $request->validate([
            'currencies'   => ['required', 'array', 'min:1'],
            'currencies.*' => ['string', 'in:' . implode(',', self::ALL_CURRENCIES)],
        ]);

        $store->update(['accepted_currencies' => $request->currencies]);

        return back()->with('success', "Currencies updated for {$store->name}.");
    }

    public function approve(Request $request, StoreCurrencyRequest $currencyRequest)
    {
        if ($currencyRequest->status !== 'pending') {
            return back()->with('error', 'This request has already been reviewed.');
        }

        $currencyRequest->update([
            'status'      => 'approved',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'admin_note'  => $request->input('admin_note'),
        ]);

        // Apply currencies to the store
        $currencyRequest->store->update([
            'accepted_currencies' => $currencyRequest->requested_currencies,
        ]);

        // Notify seller
        app(NotificationService::class)->notifyCurrencyRequestReviewed(
            $currencyRequest->store->user,
            $currencyRequest,
            'approved'
        );

        return back()->with('success', 'Currency request approved and applied to the store.');
    }

    public function reject(Request $request, StoreCurrencyRequest $currencyRequest)
    {
        if ($currencyRequest->status !== 'pending') {
            return back()->with('error', 'This request has already been reviewed.');
        }

        $currencyRequest->update([
            'status'      => 'rejected',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'admin_note'  => $request->input('admin_note'),
        ]);

        // Notify seller
        app(NotificationService::class)->notifyCurrencyRequestReviewed(
            $currencyRequest->store->user,
            $currencyRequest,
            'rejected'
        );

        return back()->with('success', 'Currency request rejected.');
    }
}
