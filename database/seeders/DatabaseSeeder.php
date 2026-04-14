<?php

namespace Database\Seeders;

use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // ─── Admin ───────────────────────────────────────────────────────────
        User::updateOrCreate(
            ['email' => 'admin@ott.com'],
            [
                'name'               => 'OTT Admin',
                'username'           => 'ott_admin',
                'password'           => bcrypt('Admin@OTT2024!'),
                'role'               => 'admin',
                'is_active'          => true,
                'email_verified_at'  => now(),
            ]
        );

        // ─── Demo Seller ─────────────────────────────────────────────────────
        $seller = User::updateOrCreate(
            ['email' => 'seller@ott.com'],
            [
                'name'               => 'Demo Seller',
                'username'           => 'demo_seller',
                'password'           => bcrypt('Password@123'),
                'role'               => 'seller',
                'is_active'          => true,
                'email_verified_at'  => now(),
            ]
        );

        Store::updateOrCreate(
            ['user_id' => $seller->id],
            [
                'name'                => 'Demo Store',
                'slug'                => 'demo-store',
                'description'         => 'A sample store to demonstrate the OTT seller experience.',
                'category'            => 'Electronics',
                'is_active'           => true,
                'is_verified'         => true,
                'verification_type'   => 'manual',
                'verified_at'         => now(),
                'accepted_currencies' => ['BTC', 'USDT'],
            ]
        );

        // ─── Demo Buyer ───────────────────────────────────────────────────────
        User::updateOrCreate(
            ['email' => 'buyer@ott.com'],
            [
                'name'               => 'Demo Buyer',
                'username'           => 'demo_buyer',
                'password'           => bcrypt('Password@123'),
                'role'               => 'buyer',
                'is_active'          => true,
                'email_verified_at'  => now(),
            ]
        );
    }
}
