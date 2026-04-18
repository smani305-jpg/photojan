<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Photographer\PhotographerDashboardController;
use App\Http\Controllers\Customer\SearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/feed', [App\Http\Controllers\FeedController::class, 'index'])->name('feed');
    
    Route::get('/post/create', [App\Http\Controllers\PostController::class, 'create'])->name('post.create');
    Route::post('/post', [App\Http\Controllers\PostController::class, 'store'])->name('post.store');
    
    Route::post('/posts/{post}/like', [App\Http\Controllers\InteractionController::class, 'toggleLike'])->name('post.like');
    Route::post('/posts/{post}/comment', [App\Http\Controllers\InteractionController::class, 'storeComment'])->name('post.comment');
    
    // Public User Profile Route
    // Messaging Routes
    Route::get('/messages', [App\Http\Controllers\MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/search', [App\Http\Controllers\MessageController::class, 'searchUsers'])->name('messages.search');
    Route::get('/messages/{user}', [App\Http\Controllers\MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages', [App\Http\Controllers\MessageController::class, 'store'])->name('messages.store');

    // Booking Routes
    Route::post('/bookings', [App\Http\Controllers\BookingController::class, 'store'])->name('bookings.store');
    Route::patch('/bookings/{booking}/status', [App\Http\Controllers\BookingController::class, 'updateStatus'])->name('bookings.status');

    // Review Routes
    Route::post('/reviews', [App\Http\Controllers\ReviewController::class, 'store'])->name('reviews.store');


    
    Route::get('/u/{user}', [App\Http\Controllers\Photographer\PhotographerDashboardController::class, 'show'])->name('photographer.profile');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'role:photographer'])->prefix('photographer')->name('photographer.')->group(function () {
    Route::get('/dashboard', [PhotographerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/discover', [PhotographerDashboardController::class, 'discover'])->name('discover');
});

Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/explore', [SearchController::class, 'index'])->name('explore');
});

require __DIR__.'/auth.php';
