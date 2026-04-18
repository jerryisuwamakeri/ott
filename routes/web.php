<?php

use App\Http\Controllers\Admin\ChatPortalController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\RevenueController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VerificationController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::post('/webhook/flutterwave', [App\Http\Controllers\FlutterwaveController::class, 'webhook'])
    ->name('flutterwave.webhook');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/stores', [StoreController::class, 'index'])->name('stores.index');
Route::get('/stores/{store:slug}', [StoreController::class, 'show'])->name('stores.show');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create')
    ->middleware(['auth', 'verified', 'App\Http\Middleware\CheckUserActive', 'App\Http\Middleware\UpdateLastSeen']);
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');


Route::get('/about',   [PageController::class, 'about'])->name('page.about');
Route::get('/faq',     [PageController::class, 'faq'])->name('page.faq');
Route::get('/contact', [PageController::class, 'contact'])->name('page.contact');
Route::post('/contact',[PageController::class, 'contactSubmit'])->middleware('throttle:contact')->name('page.contact.submit');
Route::get('/terms',   [PageController::class, 'terms'])->name('page.terms');
Route::get('/privacy', [PageController::class, 'privacy'])->name('page.privacy');
Route::get('/pricing', [PageController::class, 'pricing'])->name('page.pricing');

Route::middleware(['auth', 'App\Http\Middleware\CheckUserActive', 'App\Http\Middleware\UpdateLastSeen'])->group(function () {

    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->isAdmin()) return redirect()->route('admin.dashboard');
        if ($user->isSeller()) return redirect()->route('seller.dashboard');
        return redirect()->route('chat.my-chats');
    })->name('dashboard');

    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ── Chat & Messaging — no email verification required (core functionality) ──
    Route::get('/order/{product:slug}', [ChatController::class, 'openOrder'])->name('chat.order');
    Route::get('/my-orders', [ChatController::class, 'myChats'])->name('chat.my-chats');
    Route::get('/contact-admin', [ChatController::class, 'buyerContactAdmin'])->name('chat.contact-admin');
    Route::get('/chat/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{conversation}/send', [ChatController::class, 'sendMessage'])
        ->middleware('throttle:chat-send')->name('chat.send');
    Route::post('/chat/{conversation}/cancel', [ChatController::class, 'cancelOrder'])
        ->middleware('throttle:order-cancel')->name('chat.cancel');
    Route::get('/seller/chat-admin', [ChatController::class, 'sellerChatAdmin'])->name('seller.chat-admin');

    // ── Routes that require a verified email ──────────────────────────────────
    Route::middleware('verified')->group(function () {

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

        
        Route::get('/subscribe/store/{store}', [SubscriptionController::class, 'storeSubscription'])->name('subscription.store');
        Route::get('/subscribe/verification/{store}', [SubscriptionController::class, 'verificationSubscription'])->name('subscription.verification');
        Route::post('/subscribe/{store}/pay', [SubscriptionController::class, 'submitPayment'])->name('subscription.submit');

        
        Route::post('/flutterwave/verify-subscription', [App\Http\Controllers\FlutterwaveController::class, 'verifySubscription'])
            ->middleware('throttle:flw-verify')->name('flutterwave.verify-subscription');

        
        Route::post('/seller/payout/save', function(\Illuminate\Http\Request $request) {
            $request->validate(['store_id' => 'required|integer', 'payout_btc_address' => 'nullable|string|max:200']);
            $store = \App\Models\Store::where('id', $request->store_id)->where('user_id', auth()->id())->firstOrFail();
            $store->update(['payout_btc_address' => trim($request->payout_btc_address ?? '')]);
            return back()->with('payout_success', 'BTC payout address saved successfully.');
        })->name('seller.payout.save');

    }); 

    
    Route::get('/receipt/{conversation}', [App\Http\Controllers\ReceiptController::class, 'show'])->name('receipt.show');

    
    Route::post('/fcm-token', [ChatController::class, 'saveFcmToken'])
        ->middleware('throttle:fcm')->name('chat.fcm-token');

    
    Route::get('/notifications/poll', [NotificationController::class, 'poll'])
        ->middleware('throttle:60,1')->name('notifications.poll');
    Route::post('/notifications/mark-read', [NotificationController::class, 'markRead'])
        ->name('notifications.mark-read');

});

Route::middleware(['auth', 'App\Http\Middleware\AdminMiddleware'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    
    Route::get('/setup/storage-link', function () {
        $target = storage_path('app/public');
        $link   = public_path('storage');
        if (file_exists($link) || is_link($link)) {
            return response()->json(['status' => 'already_exists', 'message' => 'Storage link already exists.']);
        }
        symlink($target, $link);
        return response()->json(['status' => 'created', 'message' => 'Storage symlink created. Pictures will now load correctly.']);
    })->name('admin.storage-link');

    
    Route::get('/profile',                    [AdminProfileController::class, 'show'])->name('profile');
    Route::patch('/profile',                  [AdminProfileController::class, 'updateProfile'])->name('profile.update');
    Route::patch('/profile/wallets',          [AdminProfileController::class, 'updateWallets'])->name('profile.wallets');
    Route::patch('/profile/btc-rate',         [AdminProfileController::class, 'updateBtcRate'])->name('profile.btc-rate');
    Route::patch('/profile/password',         [AdminProfileController::class, 'updatePassword'])->name('profile.password');
    Route::patch('/profile/payout/{order}',   [AdminProfileController::class, 'markSellerPaid'])->name('profile.payout.paid');

    
    Route::get('/chat', [ChatPortalController::class, 'index'])->name('chat.portal');
    Route::get('/chat/{conversation}', [ChatPortalController::class, 'show'])->name('chat.show');
    Route::post('/chat/{conversation}/send', [ChatPortalController::class, 'sendMessage'])
        ->middleware('throttle:chat-send')->name('chat.send');
    Route::patch('/chat/{conversation}/status', [ChatPortalController::class, 'updateStatus'])->name('chat.status');

    
    Route::get('/subscriptions/pending', [SubscriptionController::class, 'adminPending'])->name('subscriptions.pending');
    Route::patch('/subscriptions/{subscription}/confirm', [SubscriptionController::class, 'adminConfirm'])->name('subscriptions.confirm');

    
    Route::get('/verification', [VerificationController::class, 'index'])->name('verification.index');
    Route::get('/verification/manual-log', [VerificationController::class, 'manualLog'])->name('verification.manual-log');
    Route::post('/verification/{store}/grant', [VerificationController::class, 'grantManual'])->name('verification.grant');
    Route::delete('/verification/{verification}/revoke', [VerificationController::class, 'revokeManual'])->name('verification.revoke');

    
    Route::get('/revenue', [RevenueController::class, 'index'])->name('revenue.index');
    Route::get('/revenue/export', [RevenueController::class, 'export'])->name('revenue.export');

    
    Route::get('/stores/{store}/edit', [StoreController::class, 'edit'])->name('stores.admin-edit');
    Route::patch('/stores/{store}', [StoreController::class, 'update'])->name('stores.admin-update');

    
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/export', [UserController::class, 'export'])->name('users.export');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/suspend', [UserController::class, 'suspend'])->name('users.suspend');
    Route::patch('/users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');
    Route::get('/users/{user}/message', [UserController::class, 'messageUser'])->name('users.message');

});

require __DIR__.'/auth.php';
