<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;

class ChatPortalController extends Controller
{
    /**
     * Main admin chat portal — split panel:
     * Left: buyer conversation  |  Right: seller search + conversation
     */
    public function index()
    {
        $buyerConversations = Conversation::with(['buyer', 'product', 'store', 'latestMessage'])
            ->where('type', 'buyer_admin')
            ->orderByDesc('last_message_at')
            ->get();

        return view('admin.chat.portal', compact('buyerConversations'));
    }

    /**
     * Open a buyer conversation (left panel).
     */
    public function show(Conversation $conversation)
    {
        $conversation->load(['buyer', 'product', 'store', 'messages.sender']);

        // Find paired seller conversation if exists
        $sellerConversation = null;
        if ($conversation->type === 'buyer_admin') {
            $sellerConversation = Conversation::with(['seller', 'messages.sender'])
                ->where('reference_code', $conversation->reference_code)
                ->where('type', 'admin_seller')
                ->first();
        }

        return view('admin.chat.show', compact('conversation', 'sellerConversation'));
    }

    /**
     * Admin sends a message in any conversation.
     */
    public function sendMessage(Request $request, Conversation $conversation)
    {
        $request->validate(['body' => 'required|string|max:5000']);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => auth()->id(),
            'body'            => $request->body,
        ]);

        $conversation->update(['last_message_at' => now()]);

        // Fire notification to the other party
        app(\App\Services\NotificationService::class)->notifyNewMessage($message, $conversation);

        return response()->json(['message' => $message->load('sender'), 'success' => true]);
    }

    /**
     * Search for a store and open/create a seller conversation.
     */
    public function linkSeller(Request $request, Conversation $buyerConversation)
    {
        $request->validate(['store_slug' => 'required|string']);

        $store = Store::where('slug', $request->store_slug)
            ->orWhere('name', 'like', '%' . $request->store_slug . '%')
            ->with('user')
            ->firstOrFail();

        // Create seller-side conversation linked by same reference_code
        $sellerConversation = Conversation::firstOrCreate(
            [
                'reference_code' => $buyerConversation->reference_code,
                'type'           => 'admin_seller',
            ],
            [
                'participant_a_id' => $store->user_id,
                'participant_b_id' => null,
                'store_id'         => $store->id,
                'product_id'       => $buyerConversation->product_id,
                'status'           => 'open',
            ]
        );

        // Update buyer conversation status
        $buyerConversation->update([
            'store_id' => $store->id,
            'status'   => 'awaiting_seller',
        ]);

        // Notify seller
        app(\App\Services\NotificationService::class)->notifySellerLinked($sellerConversation, $store->user);

        return response()->json([
            'success'            => true,
            'seller_conversation'=> $sellerConversation->load(['seller', 'messages.sender']),
            'store'              => $store->only(['id', 'name', 'slug', 'logo']),
        ]);
    }

    /**
     * Update order/conversation status.
     */
    public function updateStatus(Request $request, Conversation $conversation)
    {
        $request->validate(['status' => 'required|string']);
        $conversation->update(['status' => $request->status]);
        return response()->json(['success' => true]);
    }
}
