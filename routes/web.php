<?php

use App\Models\Category;

Route::get('/', function () {
    return view('welcome');
});

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinancialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderWebController;
use App\Http\Controllers\Admin\OrderItemController;
use App\Http\Controllers\Admin\StokbahanController;
use App\Http\Controllers\FinancialReportController;
use App\Http\Controllers\Admin\CreditAdminController;


// Login Form
Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');

// Proses Login
Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login.submit');

// Logout
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');



Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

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
    Route::get('/{id}/detail', [StokbahanController::class, 'detail'])->name('detail');
    Route::get('/{productId}/detail', [StokbahanController::class, 'detail'])->name('detail');
    Route::delete('/{id}/destroy-product', [StokbahanController::class, 'destroyProduct'])->name('destroyProduct');
    Route::post('/{productId}/tambah', [StokbahanController::class, 'tambahStok'])->name('tambah');
    Route::post('/{productId}/kurang', [StokbahanController::class, 'kurangiStok'])->name('kurang');
});


    Route::get('/categories', function () {
    return response()->json(Category::all());
});



    Route::prefix('admin/user')->name('admin.user.')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::get('/create', [UserController::class, 'create'])->name('create');
    Route::post('/', [UserController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');
    Route::put('/{id}', [UserController::class, 'update'])->name('update');
    Route::delete('/{id}', [UserController::class, 'destroy'])->name('destroy');
    Route::patch('/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('toggleStatus');
    });

    Route::prefix('admin/financial')->name('admin.financial.')->group(function () {
    Route::get('/', [FinancialController::class, 'index'])->name('index');
    });

    Route::put('/admin/orders/{id}/update-status', [OrderWebController::class, 'updateStatus'])->name('admin.orders.updateStatus');
    Route::get('/admin/orders/{orderId}/items', [OrderItemController::class, 'index'])->name('admin.orders.items');
    Route::get('/admin/orders/{id}/items', [OrderItemController::class, 'index'])->name('admin.orders.items');

   Route::prefix('admin')->name('admin.')->group(function () {
    // ⬇️ Letakkan history di atas
    Route::get('/credits/history', [CreditAdminController::class, 'history'])->name('credits.history');

    // ⬇️ Baru letakkan yang pakai {id}
    Route::get('/credits', [CreditAdminController::class, 'indexWeb'])->name('credits.index');
    Route::get('/credits/{id}', [CreditAdminController::class, 'show'])->name('credits.show');
    Route::post('/credits/{id}/mark-paid', [CreditAdminController::class, 'markAsPaidWeb'])->name('credits.markPaid');
});

Route::get('/laporan', [FinancialReportController::class, 'index'])->name('admin.laporan.index');
Route::get('/admin/laporan/pdf', [FinancialReportController::class, 'exportPdf'])
    ->name('admin.laporan.pdf');


});




// Route::fallback(function () {
//     return 'Fallback route dipanggil.';
// });

Route::get('/stokbahan/pdf', [StokBahanController::class, 'generatePDF'])->name('stokbahan.pdf');
Route::get('/admin/financial', [FinancialController::class, 'index'])->name('admin.financial.index');



Route::get('/financial/pdf', [FinancialController::class, 'generatePDF']);
