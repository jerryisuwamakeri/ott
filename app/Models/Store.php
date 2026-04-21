<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Store extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'name', 'slug', 'custom_slug', 'description', 'logo', 'banner',
        'category', 'phone', 'whatsapp', 'email', 'location',
        'is_active', 'is_verified', 'verification_type', 'verified_at',
        'holiday_mode', 'holiday_message',
        'accepted_currencies', 'payout_btc_address',
    ];

    protected $casts = [
        'is_active'            => 'boolean',
        'is_verified'          => 'boolean',
        'holiday_mode'         => 'boolean',
        'verified_at'          => 'datetime',
        'accepted_currencies'  => 'array',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function (Store $store) {
            if (empty($store->slug)) {
                $store->slug = Str::slug($store->name) . '-' . Str::random(4);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(StoreSubscription::class);
    }

    public function activeSubscription(): HasOne
    {
        return $this->hasOne(StoreSubscription::class)
            ->where('type', 'store')
            ->where('status', 'active')
            ->whereDate('expires_at', '>', now());
    }

    public function verificationSubscription(): HasOne
    {
        return $this->hasOne(StoreSubscription::class)
            ->where('type', 'verification')
            ->where('status', 'active')
            ->whereDate('expires_at', '>', now());
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(StoreVerification::class);
    }

    public function activeVerification(): HasOne
    {
        return $this->hasOne(StoreVerification::class)->where('is_active', true);
    }

    public function getLogoUrlAttribute(): string
    {
        return $this->logo
            ? asset('storage/' . $this->logo)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=1a1a2e&color=fff&size=128';
    }

    public function getBannerUrlAttribute(): string
    {
        return $this->banner ? asset('storage/' . $this->banner) : '';
    }

    public function hasActiveSubscription(): bool
    {
        return $this->activeSubscription()->exists();
    }

    public function currencyRequests(): HasMany
    {
        return $this->hasMany(StoreCurrencyRequest::class);
    }

    public function pendingCurrencyRequest(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(StoreCurrencyRequest::class)->where('status', 'pending')->latest();
    }

    public function getAcceptedCurrenciesListAttribute(): array
    {
        return $this->accepted_currencies ?? ['BTC'];
    }

    public function followers(): HasMany
    {
        return $this->hasMany(StoreFollower::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function promotionalBanners(): HasMany
    {
        return $this->hasMany(PromotionalBanner::class);
    }

    public function getAverageRatingAttribute(): float
    {
        return round($this->reviews()->where('is_visible', true)->avg('rating') ?? 0, 1);
    }

    public function getReviewsCountAttribute(): int
    {
        return $this->reviews()->where('is_visible', true)->count();
    }

    public function isFollowedByAuthUser(): bool
    {
        if (!auth()->check()) return false;
        return $this->followers()->where('user_id', auth()->id())->exists();
    }

    public function getRouteSlug(): string
    {
        return $this->custom_slug ?? $this->slug;
    }
}
