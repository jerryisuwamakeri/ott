<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'store_id', 'name', 'slug', 'description', 'price', 'currency',
        'category', 'tags', 'images', 'stock', 'in_stock', 'is_active', 'views',
    ];

    protected $casts = [
        'images'   => 'array',
        'tags'     => 'array',
        'in_stock' => 'boolean',
        'is_active'=> 'boolean',
        'price'    => 'decimal:2',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function (Product $p) {
            if (empty($p->slug)) {
                $p->slug = Str::slug($p->name) . '-' . Str::random(6);
            }
        });
    }

    public function store() { return $this->belongsTo(Store::class); }

    public function wishlists() { return $this->hasMany(Wishlist::class); }

    public function isWishlisted(): bool
    {
        if (!auth()->check()) return false;
        return $this->wishlists()->where('user_id', auth()->id())->exists();
    }

    public function getFirstImageAttribute(): string
    {
        $images = $this->images ?? [];
        if (empty($images)) {
            return 'https://placehold.co/400x400/f3f4f6/9ca3af?text=No+Image';
        }
        $img = $images[0];
        return str_starts_with($img, 'http') ? $img : asset('storage/' . $img);
    }
}
