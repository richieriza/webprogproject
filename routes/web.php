<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\ProductController;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::get('/', [ProductController::class, 'home']);
Route::get('/search', [ProductController::class, 'search']);
Route::get('/products/{product}', [ProductController::class, 'show']);

Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function() {
    Route::resource('products', AdminProductController::class)->except(['show', 'destroy']);
    Route::resource('categories', AdminCategoryController::class)->only(['index', 'store', 'update']);
});

Route::get('/dev-login/{role}', function ($role) {
    Auth::login(User::where('role', $role)->firstOrFail());
    return redirect('/');
});
Route::get('/dev-logout', function () {
    Auth::logout();
    return redirect('/');
});

Route::post('/cart', function (Request $request) {
    $product = Product::findOrFail($request->product_id);
    $request->merge(['quantity' => $request->filled('quantity') ? $request->quantity : 1]);
    $request->validate(['quantity' => "required|integer|min:1|max:{$product->stock}"]);

    return redirect('/')->with('success', 'Added to cart (stub)');
})->name('cart.add');
