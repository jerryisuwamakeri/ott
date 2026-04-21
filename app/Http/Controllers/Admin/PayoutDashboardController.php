<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminRevenue;
use App\Models\Conversation;
use App\Models\Store;
use Illuminate\Http\Request;

class PayoutDashboardController extends Controller
{
    public function index(Request $request)
    {
        // Completed/released orders that need seller payout
        $query = Conversation::with(['store.user', 'product'])
            ->where('type', 'buyer_admin')
            ->whereIn('status', ['completed', 'released'])
            ->orderByDesc('updated_at');

        if ($request->search) {
            $query->whereHas('store', fn($q) => $q->where('name', 'like', '%' . $request->search . '%'));
        }

        if ($request->payout === 'paid') {
            $query->whereNotNull('seller_paid_at');
        } elseif ($request->payout === 'unpaid') {
            $query->whereNull('seller_paid_at');
        }

        $orders = $query->paginate(20)->withQueryString();

        $stats = [
            'total_completed' => Conversation::where('type', 'buyer_admin')->whereIn('status', ['completed', 'released'])->count(),
            'pending_payout'  => Conversation::where('type', 'buyer_admin')->whereIn('status', ['completed', 'released'])->whereNull('seller_paid_at')->count(),
            'paid_out'        => Conversation::where('type', 'buyer_admin')->whereIn('status', ['completed', 'released'])->whereNotNull('seller_paid_at')->count(),
        ];

        $storePayoutSummary = Store::with('user')
            ->withCount(['products'])
            ->whereHas('user', fn($q) => $q->where('is_active', true))
            ->where('payout_btc_address', '!=', '')
            ->whereNotNull('payout_btc_address')
            ->take(10)
            ->get();

        return view('admin.payout.index', compact('orders', 'stats', 'storePayoutSummary'));
    }
}
