<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Review;
use App\Models\Store;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Store $store)
    {
        $data = $request->validate([
            'rating'          => 'required|integer|min:1|max:5',
            'comment'         => 'nullable|string|max:1000',
            'conversation_id' => 'nullable|exists:conversations,id',
        ]);

        // Ensure user had an order with this store
        $hasOrder = Conversation::where('participant_a_id', auth()->id())
            ->where('store_id', $store->id)
            ->whereIn('status', ['completed', 'released'])
            ->exists();

        if (!$hasOrder) {
            return back()->with('error', 'You can only review stores you have ordered from.');
        }

        Review::updateOrCreate(
            ['user_id' => auth()->id(), 'store_id' => $store->id, 'conversation_id' => $data['conversation_id'] ?? null],
            ['rating' => $data['rating'], 'comment' => $data['comment'] ?? null]
        );

        return back()->with('success', 'Review submitted. Thank you!');
    }

    public function destroy(Review $review)
    {
        abort_unless(auth()->user()->isAdmin() || $review->user_id === auth()->id(), 403);
        $review->delete();
        return back()->with('success', 'Review removed.');
    }
}
