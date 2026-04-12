<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FlutterwaveService
{
    private string $secretKey;
    private string $webhookHash;

    public function __construct()
    {
        $this->secretKey   = config('justinex.flw_secret_key');
        $this->webhookHash = config('justinex.flw_webhook_hash');
    }

    /**
     * Verify a transaction with Flutterwave API.
     * Returns the transaction data array on success, null on failure.
     */
    public function verifyTransaction(int $transactionId): ?array
    {
        try {
            $response = Http::timeout(15)
                ->withHeaders(['Authorization' => 'Bearer ' . $this->secretKey])
                ->get("https://api.flutterwave.com/v3/transactions/{$transactionId}/verify");

            if ($response->successful()) {
                $body = $response->json();
                if (($body['status'] ?? '') === 'success' && ($body['data']['status'] ?? '') === 'successful') {
                    return $body['data'];
                }
            }

            Log::warning('FLW verify returned non-success', [
                'tx_id'    => $transactionId,
                'response' => $response->body(),
            ]);
        } catch (\Throwable $e) {
            Log::error('FLW verify exception: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Validate the webhook hash header.
     */
    public function verifyWebhookHash(?string $hash): bool
    {
        return !empty($this->webhookHash) && $hash === $this->webhookHash;
    }

    /**
     * Build a unique tx_ref for subscriptions.
     * Format: SUB-{storeId}-{type}-{plan}-{timestamp}
     */
    public static function subTxRef(int $storeId, string $type, string $plan): string
    {
        return 'SUB-' . $storeId . '-' . $type . '-' . $plan . '-' . time();
    }

    /**
     * Build a unique tx_ref for order payments.
     * Format: ORD-{refCode}-{timestamp}
     */
    public static function orderTxRef(string $refCode): string
    {
        return 'ORD-' . $refCode . '-' . time();
    }
}
