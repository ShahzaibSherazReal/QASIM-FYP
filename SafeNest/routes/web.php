<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\CategoryManageController;
use App\Http\Controllers\Admin\OrderManageController;
use App\Http\Controllers\Admin\ProductManageController;
use App\Http\Controllers\Admin\ReportExportController;
use App\Http\Controllers\Admin\SupportChatManageController;
use App\Http\Controllers\Admin\UserManageController;
use App\Http\Controllers\Ai\ChatbotController;
use App\Http\Controllers\Ai\RecommendationController;
use App\Http\Controllers\Ai\RiskAnalyzerController;
use App\Http\Controllers\Consultant\ConsultantDashboardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Profile\AddressController;
use App\Http\Controllers\Profile\NotificationSettingsController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\CheckoutController;
use App\Http\Controllers\Shop\OrderController;
use App\Http\Controllers\Shop\OrderTrackingController;
use App\Http\Controllers\Shop\ProductController;
use App\Http\Controllers\Shop\ReviewController;
use App\Http\Controllers\Support\SupportDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/shop', [ProductController::class, 'index'])->name('shop.index');
Route::get('/shop/ajax/search', [ProductController::class, 'ajaxSearch'])->name('shop.ajax-search');
Route::get('/shop/{product:slug}', [ProductController::class, 'show'])->name('shop.show');
Route::get('/track-order', [OrderTrackingController::class, 'index'])->name('orders.track');
Route::post('/track-order', [OrderTrackingController::class, 'search'])->name('orders.track.search');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
Route::delete('/cart/coupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');
Route::patch('/cart/{line}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{line}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

Route::middleware(['auth', 'verified', 'not_blocked', 'inactivity'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');

    Route::post('/shop/{product:slug}/reviews', [ReviewController::class, 'store'])->name('shop.reviews.store');

    Route::get('/ai/recommendations', [RecommendationController::class, 'index'])->name('ai.recommendations');
    Route::post('/ai/recommendations/generate', [RecommendationController::class, 'generate'])->middleware('throttle:30,1')->name('ai.recommendations.generate');
    Route::get('/ai/risk-analyzer', [RiskAnalyzerController::class, 'index'])->name('ai.risk');
    Route::post('/ai/risk-analyzer/analyze', [RiskAnalyzerController::class, 'analyze'])->middleware('throttle:30,1')->name('ai.risk.analyze');
    Route::get('/ai/chatbot', [ChatbotController::class, 'index'])->name('ai.chatbot');
    Route::post('/ai/chatbot/ask', [ChatbotController::class, 'ask'])->middleware('throttle:45,1')->name('ai.chatbot.ask');
});

Route::middleware(['auth', 'verified', 'not_blocked', 'inactivity', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboardController::class)->middleware('perm:admin.dashboard.view')->name('dashboard');

    Route::resource('products', ProductManageController::class)->except(['show'])->middleware('perm:admin.products.manage');
    Route::delete('products', [ProductManageController::class, 'destroyAll'])->middleware('perm:admin.products.manage')->name('products.destroy-all');
    Route::post('products/{product}/images', [ProductManageController::class, 'uploadImages'])->middleware('perm:admin.products.manage')->name('products.images');

    Route::get('categories', [CategoryManageController::class, 'index'])->middleware('perm:admin.categories.manage')->name('categories.index');
    Route::post('categories', [CategoryManageController::class, 'store'])->middleware('perm:admin.categories.manage')->name('categories.store');
    Route::delete('categories', [CategoryManageController::class, 'destroyAll'])->middleware('perm:admin.categories.manage')->name('categories.destroy-all');
    Route::put('categories/{category}', [CategoryManageController::class, 'update'])->middleware('perm:admin.categories.manage')->name('categories.update');
    Route::delete('categories/{category}', [CategoryManageController::class, 'destroy'])->middleware('perm:admin.categories.manage')->name('categories.destroy');

    Route::get('orders', [OrderManageController::class, 'index'])->middleware('perm:admin.orders.manage')->name('orders.index');
    Route::get('orders/{order}', [OrderManageController::class, 'show'])->middleware('perm:admin.orders.manage')->name('orders.show');
    Route::post('orders/{order}/status', [OrderManageController::class, 'updateStatus'])->middleware('perm:admin.orders.manage')->name('orders.status');
    Route::post('orders/{order}/refund', [OrderManageController::class, 'createRefund'])->middleware('perm:admin.orders.manage')->name('orders.refund');
    Route::post('returns/{returnRequest}/status', [OrderManageController::class, 'updateReturn'])->middleware('perm:admin.orders.manage')->name('returns.status');

    Route::get('users', [UserManageController::class, 'index'])->middleware('perm:admin.users.manage')->name('users.index');
    Route::delete('users', [UserManageController::class, 'destroyAll'])->middleware('perm:admin.users.manage')->name('users.destroy-all');
    Route::get('users/{user}', [UserManageController::class, 'show'])->middleware('perm:admin.users.manage')->name('users.show');
    Route::post('users/{user}/block', [UserManageController::class, 'toggleBlock'])->middleware('perm:admin.users.manage')->name('users.block');
    Route::post('users/{user}/role', [UserManageController::class, 'assignRole'])->middleware('perm:admin.users.manage')->name('users.role');

    Route::get('support/chats', [SupportChatManageController::class, 'index'])->middleware('perm:admin.support.manage')->name('support.chats');
    Route::post('support/chats/assign', [SupportChatManageController::class, 'assign'])->middleware('perm:admin.support.manage')->name('support.chats.assign');

    Route::get('analytics', AnalyticsController::class)->middleware('perm:admin.analytics.view')->name('analytics');
    Route::get('reports/orders.csv', [ReportExportController::class, 'ordersCsv'])->middleware('perm:admin.reports.export')->name('reports.orders.csv');
});

Route::middleware(['auth', 'verified', 'not_blocked', 'inactivity', 'role:support'])->prefix('support')->name('support.')->group(function () {
    Route::get('/dashboard', SupportDashboardController::class)->name('dashboard');
});

Route::middleware(['auth', 'verified', 'not_blocked', 'inactivity', 'role:consultant'])->prefix('consultant')->name('consultant.')->group(function () {
    Route::get('/dashboard', ConsultantDashboardController::class)->name('dashboard');
});

Route::middleware(['auth', 'not_blocked', 'inactivity'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/profile/addresses', [AddressController::class, 'index'])->name('profile.addresses.index');
    Route::post('/profile/addresses', [AddressController::class, 'store'])->name('profile.addresses.store');
    Route::put('/profile/addresses/{address}', [AddressController::class, 'update'])->name('profile.addresses.update');
    Route::delete('/profile/addresses/{address}', [AddressController::class, 'destroy'])->name('profile.addresses.destroy');

    Route::get('/profile/notifications', [NotificationSettingsController::class, 'edit'])->name('profile.notifications.edit');
    Route::post('/profile/notifications', [NotificationSettingsController::class, 'update'])->name('profile.notifications.update');
});

require __DIR__.'/auth.php';
