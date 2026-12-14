<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Public Storefront
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalog/{category}', [CatalogController::class, 'index'])->name('catalog.category');
Route::get('/catalog/{category}/{product}', [CatalogController::class, 'show'])->name('catalog.product');
Route::get('/collections/{collection}', [CatalogController::class, 'collection'])->name('collections.show');
Route::get('/search', [CatalogController::class, 'search'])->name('search');

// Information & Legal Pages
Route::get('/wholesale', [PageController::class, 'wholesale'])->name('wholesale');
Route::get('/hotels', [PageController::class, 'hotels'])->name('hotels');
Route::get('/private-label', [PageController::class, 'privateLabel'])->name('private-label');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/delivery', [PageController::class, 'delivery'])->name('delivery');
Route::get('/payment', [PageController::class, 'payment'])->name('payment');
Route::get('/returns', [PageController::class, 'returns'])->name('returns');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/contacts', [PageController::class, 'contacts'])->name('contacts');
Route::get('/blog', [PageController::class, 'blogIndex'])->name('blog.index');
Route::get('/blog/{slug}', [PageController::class, 'blogShow'])->name('blog.show');
Route::get('/legal/{slug}', [PageController::class, 'legal'])->name('legal.show');
Route::get('/company-card.pdf', [PageController::class, 'companyCardPdf'])->name('company-card.pdf');

// Leads
Route::post('/leads', [LeadController::class, 'store'])->name('leads.store');

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{itemId}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/comment', [CartController::class, 'updateComment'])->name('cart.comment');
Route::get('/cart/preliminary-pdf', [CartController::class, 'preliminaryPdf'])->name('cart.preliminary-pdf');

// Authentication & E-mail Verification
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [AuthController::class, 'verificationNotice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [AuthController::class, 'resendVerification'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});

// Checkout (requires auth + verified email!)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/success/{number}', [CheckoutController::class, 'success'])->name('checkout.success');
});

// Personal Account
Route::middleware('auth')->prefix('account')->name('account.')->group(function () {
    Route::get('/', [AccountController::class, 'index'])->name('index');
    Route::post('/profile', [AccountController::class, 'updateProfile'])->name('profile');
    Route::post('/password', [AccountController::class, 'updatePassword'])->name('password');
    Route::delete('/delete', [AccountController::class, 'deleteAccount'])->name('delete');

    Route::get('/companies', [AccountController::class, 'companies'])->name('companies');
    Route::post('/companies', [AccountController::class, 'storeCompany'])->name('companies.store');

    Route::get('/addresses', [AccountController::class, 'addresses'])->name('addresses');
    Route::post('/addresses', [AccountController::class, 'storeAddress'])->name('addresses.store');
    Route::delete('/addresses/{address}', [AccountController::class, 'deleteAddress'])->name('addresses.delete');

    Route::get('/orders', [AccountController::class, 'orders'])->name('orders');
    Route::get('/orders/{number}', [AccountController::class, 'showOrder'])->name('orders.show');
    Route::post('/orders/{number}/cancel', [AccountController::class, 'cancelOrder'])->name('orders.cancel');
    Route::post('/orders/{number}/reorder', [AccountController::class, 'reorder'])->name('orders.reorder');
    Route::get('/orders/{number}/invoice', [AccountController::class, 'downloadInvoice'])->name('orders.invoice');

    Route::get('/wishlist', [AccountController::class, 'wishlist'])->name('wishlist');
    Route::post('/wishlist/toggle', [AccountController::class, 'toggleWishlist'])->name('wishlist.toggle');

    Route::get('/pricelist', [AccountController::class, 'downloadPriceList'])->name('pricelist');
});
