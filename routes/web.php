<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Trang chủ
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::post('/logout', function () {
    Auth::logout();
    return redirect()->route('login');
})->name('logout');

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Các route cần đăng nhập
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DANH MỤC
    |--------------------------------------------------------------------------
    */

    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

    /*
    |--------------------------------------------------------------------------
    | SẢN PHẨM
    |--------------------------------------------------------------------------
    */

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');

    /*
    |--------------------------------------------------------------------------
    | TỒN KHO
    |--------------------------------------------------------------------------
    */

    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');

    /*
    |--------------------------------------------------------------------------
    | KHÁCH HÀNG
    |--------------------------------------------------------------------------
    */

    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');

    Route::get('/customers/find', [SaleController::class, 'findCustomer'])->name('customers.find');

    Route::post('/customers/quick-store', [SaleController::class, 'quickStoreCustomer'])->name('customers.quick-store');

    /*
    |--------------------------------------------------------------------------
    | BÁN HÀNG
    |--------------------------------------------------------------------------
    */

    Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');

    Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');

    Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');

    Route::get('/sales/{sale}', [SaleController::class, 'show'])
        ->whereNumber('sale')
        ->name('sales.show');

    /*
    |--------------------------------------------------------------------------
    | NHÀ CUNG CẤP
    |--------------------------------------------------------------------------
    */

    Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');

    /*
    |--------------------------------------------------------------------------
    | PHIẾU NHẬP
    |--------------------------------------------------------------------------
    */

    Route::get('/purchases', [PurchaseController::class, 'index'])->name('purchases.index');

    Route::get('/purchases/create', [PurchaseController::class, 'create'])->name('purchases.create');

    Route::post('/purchases', [PurchaseController::class, 'store'])->name('purchases.store');

    Route::get('/purchases/{purchase}', [PurchaseController::class, 'show'])
        ->whereNumber('purchase')
        ->name('purchases.show');


    /*
    |--------------------------------------------------------------------------
    | ROUTE CHỈ ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:admin'])->group(function () {

        /*
        | USERS
        */

        Route::resource('users', UserController::class);

        /*
        | CATEGORY CRUD
        */

        Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');

        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');

        Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');

        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');

        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        /*
        | PRODUCT CRUD
        */

        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');

        Route::post('/products', [ProductController::class, 'store'])->name('products.store');

        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');

        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');

        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

        /*
        | INVENTORY
        */

        Route::get('/inventory/{product}/adjust', [InventoryController::class, 'edit'])->name('inventory.edit');

        Route::post('/inventory/{product}/adjust', [InventoryController::class, 'update'])->name('inventory.update');

        /*
        | CUSTOMER CRUD
        */

        Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');

        Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');

        Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');

        Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');

        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');

        /*
        | SUPPLIER CRUD
        */

        Route::get('/suppliers/create', [SupplierController::class, 'create'])->name('suppliers.create');

        Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');

        Route::get('/suppliers/{supplier}/edit', [SupplierController::class, 'edit'])->name('suppliers.edit');

        Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])->name('suppliers.update');

        Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');

        /*
        | ADMIN PAGE
        */

        Route::get('/admin', function () {
            return "Trang quản trị Admin";
        })->name('admin.page');
    });


    /*
    |--------------------------------------------------------------------------
    | STAFF PAGE
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:staff'])->group(function () {

        Route::get('/staff', function () {
            return "Trang nhân viên";
        })->name('staff.page');

    });

});