<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Product;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    /**
     * Buyer clicks "Order / Message Admin" on a product page.
     * Opens or resumes a buyer-admin conversation.
     */
    public function openOrder(Request $request, Product $product)
    {
        $existing = Conversation::where('participant_a_id', auth()->id())
            ->where('product_id', $product->id)
            ->where('type', 'buyer_admin')
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->first();

        if ($existing) {
            return redirect()->route('chat.show', $existing);
        }

        $conversation = Conversation::create([
            'participant_a_id' => auth()->id(),
            'product_id'       => $product->id,
            'store_id'         => $product->store_id,
            'type'             => 'buyer_admin',
            'status'           => 'open',
            'last_message_at'  => now(),
        ]);

        // Auto-send initial message
        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => auth()->id(),
            'body'            => "Hi! I'm interested in ordering: {$product->name} (\${$product->price}). Please help me proceed.",
        ]);

        $conversation->update(['last_message_at' => now()]);

        // Notify admin via FCM
        app(\App\Services\NotificationService::class)->notifyAdminNewOrder($conversation, $product);

        return redirect()->route('chat.show', $conversation);
    }

    /**
     * Show a buyer's conversation.
     */
    public function show(Conversation $conversation)
    {
        if (auth()->id() !== $conversation->participant_a_id && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $conversation->load(['messages.sender', 'product', 'store']);

        // Mark messages as read
        $conversation->messages()
            ->where('sender_id', '!=', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return view('chat.show', compact('conversation'));
    }

    /**
     * Buyer sends a message.
     */
    public function sendMessage(Request $request, Conversation $conversation)
    {
        if (auth()->id() !== $conversation->participant_a_id && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $request->validate(['body' => 'required|string|max:5000']);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => auth()->id(),
            'body'            => $request->body,
        ]);

        $conversation->update(['last_message_at' => now()]);

        // Notify the other party
        app(\App\Services\NotificationService::class)->notifyNewMessage($message, $conversation);

        return response()->json(['message' => $message->load('sender'), 'success' => true]);
    }

    /**
     * List buyer's own conversations.
     */
    public function myChats()
    {
        $conversations = Conversation::with(['product', 'latestMessage'])
            ->where('participant_a_id', auth()->id())
            ->where('type', 'buyer_admin')
            ->orderByDesc('last_message_at')
            ->get();

        return view('chat.my-chats', compact('conversations'));
    }

    /**
     * Buyer cancels their order.
     */
    public function cancelOrder(Request $request, Conversation $conversation)
    {
        if (auth()->id() !== $conversation->participant_a_id) {
            abort(403);
        }

        if (in_array($conversation->status, ['payment_confirmed', 'completed', 'cancelled'])) {
            return back()->with('error', 'This order cannot be cancelled at this stage.');
        }

        $request->validate([
            'reason' => 'required|string|max:200',
        ]);

        $conversation->update(['status' => 'cancelled', 'last_message_at' => now()]);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => auth()->id(),
            'body'            => '🚫 Order cancelled by buyer. Reason: ' . $request->reason,
        ]);

        // Also cancel the linked seller conversation if one exists
        Conversation::where('reference_code', $conversation->reference_code)
            ->where('type', 'admin_seller')
            ->update(['status' => 'cancelled', 'last_message_at' => now()]);

        app(\App\Services\NotificationService::class)->notifyAdmins(
            'order_cancelled',
            'Order cancelled',
            'Buyer cancelled order #' . $conversation->reference_code . '. Reason: ' . $request->reason,
            route('admin.chat.portal')
        );

        return back()->with('info', 'Your order has been cancelled.');
    }

    /**
     * Save FCM token for push notifications.
     */
    public function saveFcmToken(Request $request)
    {
        $request->validate(['token' => 'required|string']);

        auth()->user()->fcmTokens()->updateOrCreate(
            ['token' => $request->token],
            ['device_type' => $request->device_type ?? 'web']
        );

        return response()->json(['success' => true]);
    }
}
