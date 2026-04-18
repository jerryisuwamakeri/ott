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
        'category', 'images', 'stock', 'in_stock', 'is_active', 'views',
    ];

    protected $casts = [
        'images'   => 'array',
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

    public function getFirstImageAttribute(): string
    {
        $images = $this->images ?? [];
        return count($images) > 0 ? asset('storage/' . $images[0]) : asset('images/default-product.png');
    }
}
