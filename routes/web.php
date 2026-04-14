<?php

use App\Http\Controllers\Admin\ChatPortalController;
use App\Http\Controllers\Admin\CurrencyController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\RevenueController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VerificationController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

// ─── Flutterwave Webhook (no CSRF — verified by hash) ────────────────────────
Route::post('/webhook/flutterwave', [App\Http\Controllers\FlutterwaveController::class, 'webhook'])
    ->name('flutterwave.webhook');

// ─── Public Routes ───────────────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/stores', [StoreController::class, 'index'])->name('stores.index');
Route::get('/stores/{store:slug}', [StoreController::class, 'show'])->name('stores.show');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create')
    ->middleware(['auth', 'verified', 'App\Http\Middleware\CheckUserActive', 'App\Http\Middleware\UpdateLastSeen']);
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');

// Static Pages
Route::get('/about',   [PageController::class, 'about'])->name('page.about');
Route::get('/faq',     [PageController::class, 'faq'])->name('page.faq');
Route::get('/contact', [PageController::class, 'contact'])->name('page.contact');
Route::post('/contact',[PageController::class, 'contactSubmit'])->middleware('throttle:contact')->name('page.contact.submit');
Route::get('/terms',   [PageController::class, 'terms'])->name('page.terms');
Route::get('/privacy', [PageController::class, 'privacy'])->name('page.privacy');
Route::get('/pricing', [PageController::class, 'pricing'])->name('page.pricing');

// ─── Auth Routes ─────────────────────────────────────────────────────────────
Route::middleware(['auth', 'App\Http\Middleware\CheckUserActive', 'App\Http\Middleware\UpdateLastSeen'])->group(function () {

    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->isAdmin()) return redirect()->route('admin.dashboard');
        if ($user->isSeller()) return redirect()->route('seller.dashboard');
        return redirect()->route('chat.my-chats');
    })->name('dashboard');

    // Profile — no email verification required (user may need to update email)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ── Routes that require a verified email ──────────────────────────────────
    Route::middleware('verified')->group(function () {

        // Buyer: Order Chat
        Route::get('/order/{product:slug}', [ChatController::class, 'openOrder'])->name('chat.order');
        Route::get('/my-orders', [ChatController::class, 'myChats'])->name('chat.my-chats');
        Route::get('/chat/{conversation}', [ChatController::class, 'show'])->name('chat.show');
        Route::post('/chat/{conversation}/send', [ChatController::class, 'sendMessage'])
            ->middleware('throttle:chat-send')->name('chat.send');
        Route::post('/chat/{conversation}/cancel', [ChatController::class, 'cancelOrder'])
            ->middleware('throttle:order-cancel')->name('chat.cancel');

        // Stores
        Route::get('/create-store', [StoreController::class, 'create'])->name('stores.create');
        Route::post('/create-store', [StoreController::class, 'store'])->name('stores.store');
        Route::get('/stores/{store}/edit', [StoreController::class, 'edit'])->name('stores.edit');
        Route::patch('/stores/{store}', [StoreController::class, 'update'])->name('stores.update');

        // Seller Dashboard
        Route::get('/seller/dashboard', [StoreController::class, 'sellerDashboard'])->name('seller.dashboard');

        // Products (seller)
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::patch('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

        // Currency requests (seller)
        Route::post('/stores/{store}/currency-request', [StoreController::class, 'currencyRequest'])
            ->name('stores.currency-request');

        // Subscriptions
        Route::get('/subscribe/store/{store}', [SubscriptionController::class, 'storeSubscription'])->name('subscription.store');
        Route::get('/subscribe/verification/{store}', [SubscriptionController::class, 'verificationSubscription'])->name('subscription.verification');
        Route::post('/subscribe/{store}/pay', [SubscriptionController::class, 'submitPayment'])->name('subscription.submit');

        // Flutterwave payment callbacks
        Route::post('/flutterwave/verify-subscription', [App\Http\Controllers\FlutterwaveController::class, 'verifySubscription'])
            ->middleware('throttle:flw-verify')->name('flutterwave.verify-subscription');
        Route::post('/flutterwave/verify-order', [App\Http\Controllers\FlutterwaveController::class, 'verifyOrderPayment'])
            ->middleware('throttle:flw-verify')->name('flutterwave.verify-order');

        // Seller payout BTC address
        Route::post('/seller/payout/save', function(\Illuminate\Http\Request $request) {
            $request->validate(['store_id' => 'required|integer', 'payout_btc_address' => 'nullable|string|max:200']);
            $store = \App\Models\Store::where('id', $request->store_id)->where('user_id', auth()->id())->firstOrFail();
            $store->update(['payout_btc_address' => trim($request->payout_btc_address ?? '')]);
            return back()->with('payout_success', 'BTC payout address saved successfully.');
        })->name('seller.payout.save');

    }); // end verified

    // FCM token — no verification required (notifications should work pre-verification)
    Route::post('/fcm-token', [ChatController::class, 'saveFcmToken'])
        ->middleware('throttle:fcm')->name('chat.fcm-token');

});

// ─── Admin Routes ─────────────────────────────────────────────────────────────
Route::middleware(['auth', 'App\Http\Middleware\AdminMiddleware'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Admin Profile & Financials
    Route::get('/profile',                    [AdminProfileController::class, 'show'])->name('profile');
    Route::patch('/profile',                  [AdminProfileController::class, 'updateProfile'])->name('profile.update');
    Route::patch('/profile/wallets',          [AdminProfileController::class, 'updateWallets'])->name('profile.wallets');
    Route::patch('/profile/password',         [AdminProfileController::class, 'updatePassword'])->name('profile.password');
    Route::patch('/profile/payout/{order}',   [AdminProfileController::class, 'markSellerPaid'])->name('profile.payout.paid');

    // Chat Portal
    Route::get('/chat', [ChatPortalController::class, 'index'])->name('chat.portal');
    Route::get('/chat/{conversation}', [ChatPortalController::class, 'show'])->name('chat.show');
    Route::post('/chat/{conversation}/send', [ChatPortalController::class, 'sendMessage'])
        ->middleware('throttle:chat-send')->name('chat.send');
    Route::post('/chat/{conversation}/link-seller', [ChatPortalController::class, 'linkSeller'])->name('chat.link-seller');
    Route::patch('/chat/{conversation}/status', [ChatPortalController::class, 'updateStatus'])->name('chat.status');

    // Subscriptions
    Route::get('/subscriptions/pending', [SubscriptionController::class, 'adminPending'])->name('subscriptions.pending');
    Route::patch('/subscriptions/{subscription}/confirm', [SubscriptionController::class, 'adminConfirm'])->name('subscriptions.confirm');

    // Verification
    Route::get('/verification', [VerificationController::class, 'index'])->name('verification.index');
    Route::get('/verification/manual-log', [VerificationController::class, 'manualLog'])->name('verification.manual-log');
    Route::post('/verification/{store}/grant', [VerificationController::class, 'grantManual'])->name('verification.grant');
    Route::delete('/verification/{verification}/revoke', [VerificationController::class, 'revokeManual'])->name('verification.revoke');

    // Revenue & Payouts
    Route::get('/revenue', [RevenueController::class, 'index'])->name('revenue.index');
    Route::patch('/revenue/seller-paid/{order}', [RevenueController::class, 'markSellerPaid'])->name('revenue.seller-paid');

    // Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/suspend', [UserController::class, 'suspend'])->name('users.suspend');
    Route::patch('/users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');

    // Currency Requests
    Route::get('/currencies', [CurrencyController::class, 'index'])->name('currencies.index');
    Route::patch('/currencies/{currencyRequest}/approve', [CurrencyController::class, 'approve'])->name('currencies.approve');
    Route::patch('/currencies/{currencyRequest}/reject', [CurrencyController::class, 'reject'])->name('currencies.reject');
    Route::post('/currencies/stores/{store}/set', [CurrencyController::class, 'setCurrencies'])->name('currencies.set');
});

require __DIR__.'/auth.php';
