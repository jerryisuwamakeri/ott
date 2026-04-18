<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    public function show(Conversation $conversation)
    {
        // Buyer can only view their own receipt
        $user = auth()->user();
        if (!$user->isAdmin() && $conversation->participant_a_id !== $user->id) {
            abort(403);
        }

        // Only show receipt when payment has been confirmed or order completed
        if (!in_array($conversation->status, ['payment_confirmed', 'completed', 'shipped', 'delivered'])) {
            abort(404, 'Receipt not available yet — payment has not been confirmed.');
        }

        $conversation->load(['buyer', 'product', 'store', 'messages']);

        $platformFeePercent = config('justinex.platform_fee_percent', 3);
        $amountUsd          = $conversation->product?->price ?? 0;
        $platformFeeUsd     = round($amountUsd * $platformFeePercent / 100, 2);
        $sellerPayoutUsd    = round($amountUsd - $platformFeeUsd, 2);

        return view('receipts.show', compact(
            'conversation',
            'platformFeePercent',
            'amountUsd',
            'platformFeeUsd',
            'sellerPayoutUsd'
        ));
    }
}
