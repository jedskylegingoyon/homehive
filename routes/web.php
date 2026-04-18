<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\ShopController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==========================================
// PUBLIC ROUTES (No authentication required)
// ==========================================

// Home page
Route::get('/', [ShopController::class, 'index'])->name('home');

// Shop routes (public)
Route::prefix('shop')->name('shop.')->group(function () {
    Route::get('/', [ShopController::class, 'index'])->name('index');
    Route::get('/product/{product}', [ShopController::class, 'show'])->name('show');
});

// ==========================================
// GUEST ROUTES (Only for non-logged in users)
// ==========================================
Route::middleware('guest')->group(function () {
    
    // User Authentication Routes
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    
    // Admin Authentication Routes
    Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
});

// ==========================================
// AUTHENTICATED ROUTES (Requires login)
// ==========================================
Route::middleware('auth')->group(function () {
    
    // User Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    // Admin Logout (separate route outside admin middleware)
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
    
    // Dashboard Redirect
    Route::get('/dashboard', function () {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('shop.index');
    })->name('dashboard');
    
    // ==========================================
    // USER SHOPPING ROUTES
    // ==========================================
    Route::prefix('shop')->name('shop.')->group(function () {
        // Cart Routes
        Route::get('/cart', [ShopController::class, 'cart'])->name('cart');
        Route::post('/cart/add/{product}', [ShopController::class, 'addToCart'])->name('add-to-cart');
        Route::put('/cart/update/{cart}', [ShopController::class, 'updateCart'])->name('update-cart');
        Route::delete('/cart/remove/{cart}', [ShopController::class, 'removeFromCart'])->name('remove-from-cart');
        
        // Checkout Routes
        Route::get('/checkout', [ShopController::class, 'checkout'])->name('checkout');
        Route::post('/place-order', [ShopController::class, 'placeOrder'])->name('place-order');
    });
    
    // ==========================================
    // USER PROFILE ROUTES
    // ==========================================
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ShopController::class, 'profile'])->name('index');
        Route::put('/', [ShopController::class, 'updateProfile'])->name('update');
        Route::get('/orders', [ShopController::class, 'orders'])->name('orders');
        Route::get('/orders/{order}', [ShopController::class, 'orderShow'])->name('order-show');
        
        // Cancel Order Route
        Route::put('/orders/{order}/cancel', [ShopController::class, 'cancelOrder'])->name('order-cancel');
    });
});

// ==========================================
// GOOGLE OAUTH ROUTES
// ==========================================
Route::get('auth/google', [GoogleAuthController::class, 'redirect'])->name('google.login');
Route::get('auth/google/callback', [GoogleAuthController::class, 'callback']);

// ==========================================
// ADMIN ROUTES (Requires authentication AND admin role)
// ==========================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Admin Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Products Management (Full CRUD)
    Route::resource('products', ProductController::class);
    
    // Categories Management (Full CRUD)
    Route::resource('categories', CategoryController::class);
    
    // Orders Management - Allow all CRUD operations except create and store
    // DESTROY is now enabled for deleting orders
    Route::resource('orders', OrderController::class)->except(['create', 'store']);
    
    // Orders Status Update
    Route::put('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
    
    // Users Management (Read, Update, Delete)
    Route::resource('users', UserController::class)->except(['create', 'store']);
});

// ==========================================
// FALLBACK ROUTE (404 page)
// ==========================================
Route::fallback(function () {
    return view('errors.404');
});