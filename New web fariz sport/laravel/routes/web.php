<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\HelpController;
use Illuminate\Support\Facades\Route;

// ─── Public Routes ────────────────────────────────────────────────────────────

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/categories/{slug}', [ProductController::class, 'byCategory'])->name('products.category');
Route::get('/search', [ProductController::class, 'search'])->name('products.search');
Route::get('/help', [HelpController::class, 'index'])->name('help');
Route::get('/help/faq', [HelpController::class, 'faq'])->name('help.faq');
Route::get('/help/return-policy', [HelpController::class, 'returnPolicy'])->name('help.return');

// ─── Authenticated User Routes ────────────────────────────────────────────────

Route::middleware(['auth', 'check.active'])->group(function () {

    // Cart
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/add', [CartController::class, 'add'])->name('add');
        Route::patch('/{id}', [CartController::class, 'update'])->name('update');
        Route::delete('/{id}', [CartController::class, 'remove'])->name('remove');
        Route::delete('/', [CartController::class, 'clear'])->name('clear');
    });

    // Checkout
    Route::prefix('checkout')->name('checkout.')->group(function () {
        Route::get('/', [CheckoutController::class, 'index'])->name('index');
        Route::post('/', [CheckoutController::class, 'process'])->name('process');
        Route::get('/shipping-cost', [CheckoutController::class, 'getShippingCost'])->name('shipping.cost');
        Route::post('/coupon/apply', [CheckoutController::class, 'applyCoupon'])->name('coupon.apply');
        Route::delete('/coupon/remove', [CheckoutController::class, 'removeCoupon'])->name('coupon.remove');
    });

    // Orders
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/{orderNumber}', [OrderController::class, 'show'])->name('show');
        Route::get('/{orderNumber}/invoice', [OrderController::class, 'invoice'])->name('invoice');
        Route::post('/{orderNumber}/cancel', [OrderController::class, 'cancel'])->name('cancel');
        Route::post('/{orderNumber}/confirm-delivery', [OrderController::class, 'confirmDelivery'])->name('confirm.delivery');
    });

    // DISABLED: Callback pembayaran dinonaktifkan karena gateway masih simulasi.
    // Aktifkan kembali HANYA setelah:
    // 1. MIDTRANS_SERVER_KEY dikonfigurasi dengan key asli
    // 2. Verifikasi signature diimplementasikan
    // 3. Rute dipindahkan ke jalur API dengan CSRF exception
    //
    // Route::post('/payment/notification', [CheckoutController::class, 'paymentNotification'])->name('payment.notification')->withoutMiddleware(['auth']);

    // Account
    Route::prefix('account')->name('account.')->group(function () {
        Route::get('/profile', [AccountController::class, 'profile'])->name('profile');
        Route::put('/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
        Route::put('/password', [AccountController::class, 'updatePassword'])->name('password.update');
        Route::get('/orders', [AccountController::class, 'orders'])->name('orders');
        Route::get('/addresses', [AccountController::class, 'addresses'])->name('addresses');
        Route::post('/addresses', [AccountController::class, 'storeAddress'])->name('addresses.store');
        Route::put('/addresses/{id}', [AccountController::class, 'updateAddress'])->name('addresses.update');
        Route::delete('/addresses/{id}', [AccountController::class, 'deleteAddress'])->name('addresses.delete');
        Route::post('/addresses/{id}/default', [AccountController::class, 'setDefaultAddress'])->name('addresses.default');
    });

});

// ─── Admin Routes ─────────────────────────────────────────────────────────────

Route::middleware(['auth', 'admin', 'check.active'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', fn() => redirect()->route('admin.dashboard'));

    // Dashboard
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::resource('products', Admin\ProductController::class);
    Route::post('/products/{id}/toggle-featured', [Admin\ProductController::class, 'toggleFeatured'])->name('products.toggle-featured');
    Route::post('/products/{id}/toggle-active', [Admin\ProductController::class, 'toggleActive'])->name('products.toggle-active');
    Route::delete('/products/{id}/images/{imageId}', [Admin\ProductController::class, 'deleteImage'])->name('products.images.delete');

    // Categories
    Route::resource('categories', Admin\CategoryController::class)->except(['show']);

    // Orders
    Route::get('/orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{id}/invoice', [Admin\OrderController::class, 'invoice'])->name('orders.invoice');
    Route::patch('/orders/{id}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/orders/{id}/shipment', [Admin\OrderController::class, 'addShipment'])->name('orders.shipment');

    // Customers
    Route::get('/customers', [Admin\CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{id}', [Admin\CustomerController::class, 'show'])->name('customers.show');
    Route::patch('/customers/{id}/toggle-active', [Admin\CustomerController::class, 'toggleActive'])->name('customers.toggle');

    // Payments
    Route::get('/payments', [Admin\PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{id}', [Admin\PaymentController::class, 'show'])->name('payments.show');
    Route::post('/payments/{id}/verify', [Admin\PaymentController::class, 'verify'])->name('payments.verify');
    Route::post('/payments/{id}/refund', [Admin\PaymentController::class, 'refund'])->name('payments.refund');

    // Promotions & Coupons
    Route::resource('promotions', Admin\PromotionController::class)->except(['show']);
    Route::patch('/promotions/{id}/toggle', [Admin\PromotionController::class, 'toggle'])->name('promotions.toggle');

    // Reports
    Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/print', [Admin\ReportController::class, 'exportPdf'])->name('reports.print');

    // Admin Users Management
    Route::resource('users', Admin\UserController::class)->except(['show']);
    Route::patch('/users/{id}/toggle-active', [Admin\UserController::class, 'toggleActive'])->name('users.toggle');
});

// ─── Auth Routes (Breeze) ─────────────────────────────────────────────────────
require __DIR__.'/auth.php';
