<?php

use App\Http\Controllers\Backend\UserProfile\UserProfileUpdateController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('backend.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


//* BACKEND

Route::prefix('profile-update')->name('profile.')->group(function () {
    Route::get('/index', [UserProfileUpdateController::class,'index'])->name('user.update');
    Route::put('/user-info', [UserProfileUpdateController::class,'userInfoUpdate'])->name('user.info.update');
});











require __DIR__.'/auth.php';
