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

    $productStock = InventoryTransaction::select(
        'product_id',
        DB::raw("SUM(CASE WHEN type = 'stock-in' THEN quantity ELSE -quantity END) as stock")
    )
        ->groupBy('product_id')
        ->pluck('stock', 'product_id');

    $outOfStockProducts = Product::whereIn(
        'id', collect($productStock)->filter(fn ($qty) => $qty <= 0)->keys()
    )->get();

    $expiredProducts = Product::whereNotNull('expiration_date')
        ->whereDate('expiration_date', '<', now())
        ->get();

    $allProducts = Product::all();

    return view('dashboard', compact('allProducts', 'outOfStockProducts', 'expiredProducts'));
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
