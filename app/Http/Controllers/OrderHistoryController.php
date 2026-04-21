<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use Illuminate\Http\Request;

class OrderHistoryController extends Controller
{
    public function index(Request $request)
    {
        $user  = auth()->user();
        $query = Conversation::with(['product.store', 'seller'])
            ->where('participant_a_id', $user->id)
            ->where('type', 'buyer_admin')
            ->orderByDesc('updated_at');

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->whereHas('product', fn($q) => $q->where('name', 'like', '%' . $request->search . '%'));
        }

        $orders  = $query->paginate(15)->withQueryString();
        $statuses = Conversation::where('participant_a_id', $user->id)
            ->where('type', 'buyer_admin')
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        return view('orders.history', compact('orders', 'statuses'));
    }
}
