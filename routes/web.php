<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\ProductDetailController;
use App\Http\Controllers\ContactController;

use App\Http\Controllers\Buyer\CartController;
use App\Http\Controllers\Buyer\CheckoutController;
use App\Http\Controllers\Buyer\DashboardController as BuyerDashboardController;
use App\Http\Controllers\Buyer\OrderController;
use App\Http\Controllers\PaymentProofFileController;
use App\Http\Controllers\Buyer\PaymentProofController;
use App\Http\Controllers\Buyer\OrderController as BuyerOrderController;
use App\Http\Controllers\Buyer\ReviewController;

use App\Http\Controllers\Farmer\DashboardController as FarmerDashboardController;
use App\Http\Controllers\Farmer\ProductController;
use App\Http\Controllers\Farmer\OrderController as FarmerOrderController;
use App\Http\Controllers\Farmer\PaymentController as FarmerPaymentController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FarmerController as AdminFarmerController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\AuditLogController;

use App\Http\Controllers\Account\ProfileController;
use App\Http\Controllers\Account\AddressController;
use App\Http\Controllers\Account\PasswordController;

Route::view('/', 'public.home')->name('home');
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/marketplace', [MarketplaceController::class, 'index'])
    ->name('marketplace');

Route::view('/about', 'public.about')->name('about');

Route::view('/contact', 'public.contact')->name('contact');

Route::get('/products/{id}', [ProductDetailController::class, 'show'])
    ->name('products.show');


Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.store');
});


Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
        
    Route::get('/payments/{id}/proof', [PaymentProofFileController::class, 'show'])
    ->name('payments.proof.show');


    Route::prefix('buyer')
        ->name('buyer.')
        ->middleware('role:buyer')
        ->group(function () {
            Route::get('/dashboard', [BuyerDashboardController::class, 'index'])
                ->name('dashboard');

            Route::get('/cart', [CartController::class, 'index'])
                ->name('cart.index');

            Route::post('/cart', [CartController::class, 'store'])
                ->name('cart.store');

            Route::patch('/cart/{item}', [CartController::class, 'update'])
                ->name('cart.update');

            Route::delete('/cart/{item}', [CartController::class, 'destroy'])
                ->name('cart.destroy');

            Route::get('/checkout', [CheckoutController::class, 'create'])
                ->name('checkout');

            Route::post('/checkout', [CheckoutController::class, 'store'])
                ->name('checkout.store');
            Route::get('/orders', [OrderController::class, 'index'])
                ->name('orders.index');

            Route::get('/orders/{id}', [OrderController::class, 'show'])
                ->name('orders.show');
            Route::post('/orders/{id}/payment/proof', [PaymentProofController::class, 'store'])
                ->name('orders.payment.proof.store');
            Route::post('/orders/{id}/complete', [BuyerOrderController::class, 'complete'])
                ->name('orders.complete');
            Route::post('/orders/{order}/items/{item}/review', [ReviewController::class, 'store'])
                ->name('orders.items.review.store');
        });


    Route::prefix('farmer')
        ->name('farmer.')
        ->middleware('role:farmer')
        ->group(function () {
            Route::get('/dashboard', [FarmerDashboardController::class, 'index'])
                ->name('dashboard');

            Route::resource('products', ProductController::class)
                ->except(['show']);
            Route::get('/orders', [FarmerOrderController::class, 'index'])
                    ->name('orders.index');
            Route::get('/orders/{id}', [FarmerOrderController::class, 'show'])
                ->name('orders.show');

            Route::post('/orders/{id}/accept', [FarmerOrderController::class, 'accept'])
                ->name('orders.accept');

            Route::post('/orders/{id}/reject', [FarmerOrderController::class, 'reject'])
                ->name('orders.reject');
            Route::post('/orders/{id}/payment/confirm', [FarmerPaymentController::class, 'confirm'])
                ->name('orders.payment.confirm');
            Route::post('/orders/{id}/payment/reject', [FarmerPaymentController::class, 'reject'])
                ->name('orders.payment.reject');
        });
        


    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {
            Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])
                ->name('dashboard');
            
        Route::get('/farmers', [AdminFarmerController::class, 'index'])
            ->name('farmers.index');

        Route::get('/farmers/{id}', [AdminFarmerController::class, 'show'])
            ->name('farmers.show');

        Route::post('/farmers/{id}/approve', [AdminFarmerController::class, 'approve'])
            ->name('farmers.approve');

        Route::post('/farmers/{id}/reject', [AdminFarmerController::class, 'reject'])
            ->name('farmers.reject');
        Route::get('/users', [AdminUserController::class, 'index'])
        ->name('users.index');
        Route::patch('/users/{id}/toggle-status', [AdminUserController::class, 'toggleStatus'])
        ->name('users.toggle-status');
        Route::resource('categories', AdminCategoryController::class)
        ->except('show');
        Route::get('/products', [AdminProductController::class, 'index'])
        ->name('products.index');

        Route::get('/products/{product}', [AdminProductController::class, 'show'])
        ->name('products.show');

        Route::patch('/products/{product}/activate', [AdminProductController::class, 'activate'])
        ->name('products.activate');

        Route::patch('/products/{product}/deactivate', [AdminProductController::class, 'deactivate'])
        ->name('products.deactivate');
        Route::get('/reports', [AdminReportController::class, 'index'])
            ->name('reports.index');
        Route::get('/reports/{report}', [AdminReportController::class, 'show'])
            ->name('reports.show');
        Route::patch('/reports/{report}/status', [AdminReportController::class, 'updateStatus'])
            ->name('reports.update-status');
        Route::get('/audit-logs', [AuditLogController::class, 'index'])
        ->name('audit-logs.index');

        Route::get('/audit-logs/{auditLog}', [AuditLogController::class, 'show'])
        ->name('audit-logs.show');
    });     

Route::prefix('account')
    ->name('account.')
    ->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

        Route::get('/password', [PasswordController::class, 'edit'])
            ->name('password.edit');

        Route::put('/password', [PasswordController::class, 'update'])
            ->name('password.update');

        Route::middleware('role:buyer')->group(function () {
            Route::get('/addresses', [AddressController::class, 'index'])
                ->name('addresses.index');

            Route::post('/addresses', [AddressController::class, 'store'])
                ->name('addresses.store');

            Route::put('/addresses/{address}', [AddressController::class, 'update'])
                ->name('addresses.update');

            Route::delete('/addresses/{address}', [AddressController::class, 'destroy'])
                ->name('addresses.destroy');
        });
    });


});

// Halaman kontak
Route::get('/contact', function () {
    return view('public.contact');
})->name('contact');

// Proses kirim pesan
Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');