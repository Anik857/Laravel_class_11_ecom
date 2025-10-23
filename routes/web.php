<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Backend\Cart\CartController;
use App\Http\Controllers\Backend\Product\ProductController;
use App\Http\Controllers\Backend\Category\CategoryController;
use App\Http\Controllers\Backend\UserProfile\UserProfileUpdateController;

Route::get('/', [CartController::class, 'homeCart'])->name('welcome');

Route::get('/dashboard', function () {
    return view('backend.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


//* BACKEND

Route::middleware('auth')->prefix('profile-update')->name('profile.')->group(function () {
    Route::get('/index', [UserProfileUpdateController::class, 'index'])->name('user.update');
    Route::put('/user-info', [UserProfileUpdateController::class, 'userInfoUpdate'])->name('user.info.update');
    Route::put('/user-profile-update', [UserProfileUpdateController::class, 'userprofileUpdate'])->name('profile.update');
});


//* CATEGORY

Route::middleware('auth')->prefix('category')->name('category.')->group(function () {
    Route::get('/index', [CategoryController::class, 'index'])->name('index');
    Route::post('/index', [CategoryController::class, 'store'])->name('store');
    Route::get('/show', [CategoryController::class, 'show'])->name('show');
    Route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [CategoryController::class, 'update'])->name('update');
    Route::get('/delete/{id}', [CategoryController::class, 'delete'])->name('delete');
});


//* PRODUCT

Route::middleware('auth')->prefix('product')->name('product.')->group(function () {
    Route::get('/index', [ProductController::class, 'index'])->name('index');
    Route::post('/index', [ProductController::class, 'storeProduct'])->name('store');
    Route::get('/show', [ProductController::class, 'showProduct'])->name('show');
    Route::get('/edit/{id}', [ProductController::class, 'editProduct'])->name('edit');
    Route::put('/update/{id}', [ProductController::class, 'updateProduct'])->name('update');
    Route::get('/delete/{id}', [ProductController::class, 'deleteProduct'])->name('delete');
    Route::get('/product.images', [ProductController::class, 'productImages'])->name('product.images');
    Route::post('/product.images.store', [ProductController::class, 'storeProductImages'])->name('images.store');
    Route::get('/product-images-show', [ProductController::class, 'showProductImages'])->name('images-show');
    Route::get('/product-images-edit/{id}', [ProductController::class, 'editProductImages'])->name('images-edit');
    Route::get('/delete-product-image/{id}', [ProductController::class, 'deleteProductImage'])->name('delete-image');
    Route::put('/update-product-images/{id}', [ProductController::class, 'updateProductImages'])->name('update-images');
    Route::get('/product-images-delete/{id}', [ProductController::class, 'deleteProductImages'])->name('images-delete');
});




Route::get('/add-to-cart/{id}', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart-details', [CartController::class, 'cartDetails'])->name('cart.details');
Route::post('/cart-update', [CartController::class, 'cartUpdate'])->name('cart.update');
Route::get('/cart-checkout', [CartController::class, 'cartCheckout'])->name('cart.checkout');







require __DIR__ . '/auth.php';
