<?php

namespace App\Services;

use App\Models\AppSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BtcRateService
{
    private const CACHE_KEY = 'btc_usd_live_rate';
    private const CACHE_TTL = 600; // 10 minutes

    /**
     * The rate actually used for conversions.
     * Returns the admin's custom override if set, otherwise the live rate.
     * Falls back to the last known cached rate if the API is unavailable.
     */
    public function getEffectiveRate(): ?float
    {
        $override = AppSetting::get('btc_rate_override');
        if ($override && (float) $override > 0) {
            return (float) $override;
        }

        return $this->getLiveRate();
    }

    /**
     * Fetch the current BTC/USD price from CoinGecko.
     * Result is cached for 10 minutes. Returns null if unavailable.
     */
    public function getLiveRate(): ?float
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return $this->fetchFromApi();
        });
    }

    /**
     * Force a fresh fetch from the API, bypassing the cache.
     */
    public function refreshLiveRate(): ?float
    {
        $rate = $this->fetchFromApi();
        if ($rate) {
            Cache::put(self::CACHE_KEY, $rate, self::CACHE_TTL);
        }
        return $rate;
    }

    /**
     * Convert a USD amount to BTC using the effective rate.
     * Returns null if rate is unavailable.
     */
    public function usdToBtc(float $usd): ?float
    {
        $rate = $this->getEffectiveRate();
        if (!$rate) return null;
        return round($usd / $rate, 8);
    }

    /**
     * Convert a BTC amount to USD using the effective rate.
     */
    public function btcToUsd(float $btc): ?float
    {
        $rate = $this->getEffectiveRate();
        if (!$rate) return null;
        return round($btc * $rate, 2);
    }

    public function getOverrideRate(): ?float
    {
        $val = AppSetting::get('btc_rate_override');
        return ($val && (float) $val > 0) ? (float) $val : null;
    }

    public function setOverrideRate(?float $rate): void
    {
        AppSetting::set('btc_rate_override', $rate > 0 ? (string) $rate : null);
    }

    public function clearOverrideRate(): void
    {
        AppSetting::set('btc_rate_override', null);
    }

    private function fetchFromApi(): ?float
    {
        try {
            $response = Http::timeout(8)
                ->get('https://api.coingecko.com/api/v3/simple/price', [
                    'ids'           => 'bitcoin',
                    'vs_currencies' => 'usd',
                ]);

            if ($response->successful()) {
                $rate = $response->json('bitcoin.usd');
                if ($rate && $rate > 0) {
                    Log::info('BTC rate fetched', ['rate' => $rate]);
                    return (float) $rate;
                }
            }

            Log::warning('BTC rate API returned unexpected response', ['body' => $response->body()]);
        } catch (\Throwable $e) {
            Log::error('BTC rate fetch failed: ' . $e->getMessage());
        }

        return null;
    }
}
