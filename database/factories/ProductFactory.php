<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Store;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = fake()->words(3, true);
        return [
            'store_id'    => Store::factory(),
            'name'        => ucwords($name),
            'slug'        => Str::slug($name).'-'.Str::random(6),
            'description' => fake()->sentence(),
            'price'       => fake()->randomFloat(2, 5, 500),
            'currency'    => 'USD',
            'images'    => ['https://placehold.co/400x400.jpg'],
            'in_stock'  => true,
            'is_active' => true,
        ];
    }
}
