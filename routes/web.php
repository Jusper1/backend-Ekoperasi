<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\FinancialController;
use App\Http\Controllers\Admin\StokbahanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderWebController;
use App\Http\Controllers\Admin\OrderItemController;


// Login Form
Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');

// Proses Login
Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login.submit');

// Logout
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');



Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    });



    Route::prefix('admin/orders')->name('admin.orders.')->group(function () {
        Route::get('/', [OrderWebController::class, 'index'])->name('index');
        Route::get('/history', [OrderWebController::class, 'history'])->name('history');
    });

    Route::prefix('admin/product')->name('admin.product.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/create', [ProductController::class, 'create'])->name('create');
    Route::post('/', [ProductController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [ProductController::class, 'edit'])->name('edit');
    Route::put('/{id}', [ProductController::class, 'update'])->name('update');
    Route::delete('/{id}', [ProductController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('admin/stokbahan')->name('admin.stokbahan.')->group(function () {
    Route::get('/', [StokbahanController::class, 'index'])->name('index');
    Route::get('/create', [StokbahanController::class, 'create'])->name('create');
    Route::post('/', [StokbahanController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [StokbahanController::class, 'edit'])->name('edit');
    Route::put('/{id}', [StokbahanController::class, 'update'])->name('update');
    Route::delete('/{id}', [StokbahanController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('admin/user')->name('admin.user.')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::get('/create', [UserController::class, 'create'])->name('create');
    Route::post('/', [UserController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');
    Route::put('/{id}', [UserController::class, 'update'])->name('update');
    Route::delete('/{id}', [UserController::class, 'destroy'])->name('destroy');
    });

    Route::get('/admin/financial', [FinancialController::class, 'index'])->name('admin.financial')->middleware(['auth', 'admin']);
    Route::put('/admin/orders/{id}/update-status', [OrderWebController::class, 'updateStatus'])->name('admin.orders.updateStatus');
    Route::get('/admin/orders/{orderId}/items', [OrderItemController::class, 'index'])->name('admin.orders.items');
    Route::get('/admin/orders/{id}/items', [OrderItemController::class, 'index'])->name('admin.orders.items');

});




// Route::fallback(function () {
//     return 'Fallback route dipanggil.';
// });

Route::get('/stokbahan/pdf', [StokBahanController::class, 'generatePDF'])->name('stokbahan.pdf');


Route::get('/financial/pdf', [FinancialController::class, 'generatePDF']);
