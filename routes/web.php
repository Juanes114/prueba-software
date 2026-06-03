<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ChackoutController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\SupplyController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceDownController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [ShopController::class, 'index'])->name('shop.index');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::get('/chackout', [ChackoutController::class, 'index'])->name('chackout.index');
Route::post('/chackout/finalize', [ChackoutController::class, 'finalizeOrder'])->name('chackout.finalize');
Route::get('/invoice/down/{invoiceId}', [InvoiceDownController::class, 'index'])
    ->name('invoice.down');
Route::get('/invoice/download/{invoiceId}', [InvoiceController::class, 'downloadInvoice'])
     ->name('invoice.download');

    
Route::get('/home', [ShopController::class, 'home'])->name('home');


Route::get('/proceed-checkout', [OrderController::class, 'proceedCheckout'])->name('proceed.checkout');

Auth::routes();

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/'); 
})->name('logout');


Route::middleware(['auth'])->group(function() {
    Route::get('/', function() {
        return view('home');
    })->name('home');
});


// Route::middleware(['auth'])->group(function() {
//     Route::get('/', [ShopController::class, 'index']);
// });

Route::middleware(['auth', 'role:Admin'])->group(function() {
    Route::prefix('admin')->group(function () {
        Route::get('/dashboardCharts', [DashboardController::class, 'dashboardCharts'])->name('dashboard.dashboardCharts');
        Route::prefix('users')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('users.index');
            Route::post('/', [UserController::class, 'store'])->name('users.store');
            Route::get('/create', [UserController::class, 'create'])->name('users.create');
            Route::get('/report', [UserController::class, 'report'])->name('users.report');
            Route::get('/{id}', [UserController::class, 'show'])->name('users.show');
            Route::get('/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
            Route::put('/{id}', [UserController::class, 'update'])->name('users.update');
            Route::delete('/{id}', [UserController::class, 'destroy'])->name('users.destroy');
        });

        Route::prefix('roles')->group(function () {
            Route::get('/', [RoleController::class, 'index'])->name('roles.index');
            Route::post('/', [RoleController::class, 'store'])->name('roles.store');
            Route::get('/create', [RoleController::class, 'create'])->name('roles.create');
            Route::get('/{id}', [RoleController::class, 'show'])->name('roles.show');
            Route::get('/{id}/edit', [RoleController::class, 'edit'])->name('roles.edit');
            Route::put('/{id}', [RoleController::class, 'update'])->name('roles.update');
            Route::delete('/{id}', [RoleController::class, 'destroy'])->name('roles.destroy');
        });
    });
});

Route::middleware(['auth', 'role:employee|Admin'])->group(function() {
    Route::prefix('employee')->group(function () {
        Route::get('/dashboardCharts', [DashboardController::class, 'dashboardCharts'])->name('dashboard.dashboardCharts');
        Route::prefix('products')->group(function () {
            Route::get('/', [ProductController::class, 'index'])->name('products.index');
            Route::post('/', [ProductController::class, 'store'])->name('products.store');
            Route::get('/create', [ProductController::class, 'create'])->name('products.create');
            Route::get('/report', [ProductController::class, 'report'])->name('products.report');
            Route::get('/{id}', [ProductController::class, 'show'])->name('products.show');
            Route::get('/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
            Route::put('/{id}', [ProductController::class, 'update'])->name('products.update');
            Route::delete('/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
        });

        Route::prefix('recipes')->group(function () {
            Route::get('/', [RecipeController::class, 'index'])->name('recipes.index');
            Route::post('/', [RecipeController::class, 'store'])->name('recipes.store');
            Route::get('/create', [RecipeController::class, 'create'])->name('recipes.create');
            Route::get('/{id}', [RecipeController::class, 'show'])->name('recipes.show');
            Route::get('/{id}/edit', [RecipeController::class, 'edit'])->name('recipes.edit');
            Route::put('/{id}', [RecipeController::class, 'update'])->name('recipes.update');
            Route::delete('/{id}', [RecipeController::class, 'destroy'])->name('recipes.destroy');
        });

        Route::prefix('providers')->group(function () {
            Route::get('/', [ProviderController::class, 'index'])->name('providers.index');
            Route::post('/', [ProviderController::class, 'store'])->name('providers.store');
            Route::get('/create', [ProviderController::class, 'create'])->name('providers.create');
            Route::get('/{id}', [ProviderController::class, 'show'])->name('providers.show');
            Route::get('/{id}/edit', [ProviderController::class, 'edit'])->name('providers.edit');
            Route::put('/{id}', [ProviderController::class, 'update'])->name('providers.update');
            Route::delete('/{id}', [ProviderController::class, 'destroy'])->name('providers.destroy');
        });

        Route::prefix('supplies')->group(function () {
            Route::get('/', [SupplyController::class, 'index'])->name('supplies.index');
            Route::post('/', [SupplyController::class, 'store'])->name('supplies.store');
            Route::get('/create', [SupplyController::class, 'create'])->name('supplies.create');
            Route::get('/{id}', [SupplyController::class, 'show'])->name('supplies.show');
            Route::get('/{id}/edit', [SupplyController::class, 'edit'])->name('supplies.edit');
            Route::put('/{id}', [SupplyController::class, 'update'])->name('supplies.update');
            Route::delete('/{id}', [SupplyController::class, 'destroy'])->name('supplies.destroy');
        });

        Route::prefix('invoices')->group(function () {
            Route::get('/', [InvoiceController::class, 'index'])->name('invoices.index');
            Route::post('/', [InvoiceController::class, 'store'])->name('invoices.store');
            Route::get('/create', [InvoiceController::class, 'create'])->name('invoices.create');
            Route::get('/{id}', [InvoiceController::class, 'show'])->name('invoices.show');
            Route::get('/{id}/edit', [InvoiceController::class, 'edit'])->name('invoices.edit');
            Route::put('/{id}', [InvoiceController::class, 'update'])->name('invoices.update');
            Route::delete('/{id}', [InvoiceController::class, 'destroy'])->name('invoices.destroy');
        });

        Route::prefix('orders')->group(function () {
            Route::get('/', [OrderController::class, 'index'])->name('orders.index');
            Route::post('/', [OrderController::class, 'store'])->name('orders.store');
            Route::get('/create', [OrderController::class, 'create'])->name('orders.create');
            Route::get('/{id}', [OrderController::class, 'show'])->name('orders.show');
            Route::get('/{id}/edit', [OrderController::class, 'edit'])->name('orders.edit');
            Route::put('/{id}', [OrderController::class, 'update'])->name('orders.update');
            Route::delete('/{id}', [OrderController::class, 'destroy'])->name('orders.destroy');
        });
    });
});

Route::middleware(['auth', 'role:User|Admin'])->group(function() {
    Route::prefix('user')->group(function () {
        Route::get('/', [ShopController::class, 'index'])->name('shop.index');
        Route::get('/cart', [ShopController::class, 'cart'])->name('cart');
        Route::get('/chackout', [ShopController::class, 'chackout'])->name('chackout');
        Route::get('/home', [ShopController::class, 'home'])->name('home');
        // Add more user routes here
    });
});

Route::middleware(['auth', 'role:User|Admin'])->group(function() {
    Route::get('/', [ShopController::class, 'index'])->name('shop.index');
});

// Route::middleware(['auth', 'role:Admin|employee'])->group(function() {
//     Route::get('/dashboard/charts', [DashboardController::class, 'dashboardCharts'])->name('dashboard.dashboardCharts');
// });