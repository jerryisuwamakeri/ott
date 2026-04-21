<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\AppNotification;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'username', 'email', 'password', 'phone', 'avatar', 'role',
        'is_active', 'suspension_reason', 'suspended_at', 'last_seen_at', 'wallet_btc',
        'two_factor_secret', 'two_factor_enabled', 'two_factor_recovery_codes',
        'registration_status', 'spam_score',
    ];

    protected $hidden = ['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'];

    protected function casts(): array
    {
        return [
            'email_verified_at'   => 'datetime',
            'last_seen_at'        => 'datetime',
            'suspended_at'        => 'datetime',
            'password'            => 'hashed',
            'is_active'           => 'boolean',
            'two_factor_enabled'  => 'boolean',
        ];
    }

    public function isSuspended(): bool
    {
        return !$this->is_active;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSeller(): bool
    {
        return $this->role === 'seller';
    }

    public function store(): HasOne
    {
        return $this->hasOne(Store::class);
    }

    public function storeSubscriptions(): HasMany
    {
        return $this->hasMany(StoreSubscription::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Order::class, 'seller_id');
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class, 'participant_a_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function fcmTokens(): HasMany
    {
        return $this->hasMany(FcmToken::class);
    }

    public function appNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class);
    }

    public function unreadNotificationsCount(): int
    {
        return $this->appNotifications()->whereNull('read_at')->count();
    }

    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar
            ? asset('storage/' . $this->avatar)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=0D8ABC&color=fff';
    }

    public function wishlists(): HasMany        { return $this->hasMany(Wishlist::class); }
    public function adminNotes(): HasMany       { return $this->hasMany(AdminNote::class, 'user_id'); }
    public function reviews(): HasMany          { return $this->hasMany(Review::class); }
    public function reports(): HasMany          { return $this->hasMany(Report::class, 'reporter_id'); }
    public function followedStores(): HasMany   { return $this->hasMany(StoreFollower::class); }

    public function isPendingApproval(): bool   { return $this->registration_status === 'pending'; }
    public function isApproved(): bool          { return $this->registration_status === 'approved'; }
    public function isSpam(): bool              { return $this->spam_score >= 50; }
}
