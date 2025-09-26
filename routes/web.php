<?php

use App\Http\Controllers\InventoryTransactionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Models\InventoryTransaction;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    // Calculate stock per product

    $allProducts = Product::all();

    // Out of stock
    $outOfStockProducts = Product::where('stock_quantity', '<=', 0)->get();

    // Expired products
    $expiredProducts = Product::whereDate('expiration_date', '<', now())->get();

    // Stats per product (purchase, expired, damaged)
    $transactionStats = InventoryTransaction::select(
        'product_id',
        DB::raw("SUM(CASE WHEN type = 'sold' THEN stock_quantity ELSE 0 END) as total_sold"),
        DB::raw("SUM(CASE WHEN type = 'expiry' THEN stock_quantity ELSE 0 END) as total_expired"),
        DB::raw("SUM(CASE WHEN type = 'damaged' THEN stock_quantity ELSE 0 END) as total_damaged")
    )
        ->groupBy('product_id')
        ->get()
        ->keyBy('product_id'); // Easier lookup in Blade

    return view('dashboard', compact(
        'allProducts',
        'outOfStockProducts',
        'expiredProducts',
        'transactionStats'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/staff/dashboard', [ProductController::class, 'index'])->name('product.index');
    Route::post('/staff/products', [ProductController::class, 'store'])->name('staff.products.store');

    Route::put('/staff/products/update/{product}', [ProductController::class, 'update'])->name('staff.products.update');
    Route::delete('/staff/products/destroy/{product}', [ProductController::class, 'destroy'])->name('staff.products.destroy');

    Route::resource('products', ProductController::class);

    Route::get('/staff/Inventory', [InventoryTransactionController::class, 'index'])->name('inventory.index');
    Route::post('/staff/StoreInventory', [InventoryTransactionController::class, 'store'])->name('inventory.store');

    Route::resource('transactions', App\Http\Controllers\InventoryTransactionController::class);
});

require __DIR__.'/auth.php';
