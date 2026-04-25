<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Photographer\PhotographerDashboardController;
use App\Http\Controllers\Customer\SearchController;
use App\Http\Controllers\Customer\CustomerDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    return redirect()->route('hub');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/feed', [App\Http\Controllers\FeedController::class, 'index'])->name('feed');
    
    Route::resource('posts', App\Http\Controllers\PostController::class);
    
    Route::post('/posts/{post}/like', [App\Http\Controllers\InteractionController::class, 'toggleLike'])->name('post.like');
    Route::post('/posts/{post}/comment', [App\Http\Controllers\InteractionController::class, 'storeComment'])->name('post.comment');
    
    // Public User Profile Route
    // Messaging Routes
    Route::get('/messages/search', [App\Http\Controllers\MessageController::class, 'searchUsers'])->name('messages.search');
    Route::resource('messages', App\Http\Controllers\MessageController::class)->only(['index', 'show', 'store']);

    // Booking Routes
    Route::resource('bookings', App\Http\Controllers\BookingController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::patch('/bookings/{booking}/status', [App\Http\Controllers\BookingController::class, 'updateStatus'])->name('bookings.status');

    // Review Routes
    Route::post('/reviews', [App\Http\Controllers\ReviewController::class, 'store'])->name('reviews.store');


    
    Route::get('/explore', [App\Http\Controllers\Customer\SearchController::class, 'index'])->name('customer.explore');
    
    Route::get('/u/{user}', [App\Http\Controllers\Photographer\PhotographerDashboardController::class, 'show'])->name('photographer.profile');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Shared Creation Routes
    Route::get('/create', [PhotographerDashboardController::class, 'create'])->name('photographer.create');
    Route::get('/sell/create', [App\Http\Controllers\MarketplaceController::class, 'createSell'])->name('photographer.sell.create');
    Route::get('/rent/create', [App\Http\Controllers\MarketplaceController::class, 'createRent'])->name('photographer.rent.create');
    Route::get('/assistant/create', [App\Http\Controllers\MarketplaceController::class, 'createAssistant'])->name('photographer.assistant.create');
    Route::get('/wedding-company/create', [App\Http\Controllers\MarketplaceController::class, 'createWeddingCompany'])->name('photographer.wedding_company.create');
    Route::post('/marketplace/store', [App\Http\Controllers\MarketplaceController::class, 'store'])->name('photographer.marketplace.store');

    // Discovery Hub Routes
    Route::get('/hub', [App\Http\Controllers\MarketplaceController::class, 'hub'])->name('hub');
    Route::get('/marketplace', [App\Http\Controllers\MarketplaceController::class, 'index'])->name('marketplace.index');
    Route::get('/marketplace/suggestions', [App\Http\Controllers\MarketplaceController::class, 'suggestions'])->name('marketplace.suggestions');
    Route::get('/photographers/discover', [PhotographerDashboardController::class, 'discover'])->name('photographer.discover');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'role:photographer'])->prefix('photographer')->name('photographer.')->group(function () {
    Route::get('/dashboard', [PhotographerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/schedule', [\App\Http\Controllers\Photographer\ScheduleController::class, 'index'])->name('schedule');
    Route::post('/schedule', [\App\Http\Controllers\Photographer\ScheduleController::class, 'store'])->name('schedule.store');
});

Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [CustomerDashboardController::class, 'profile'])->name('profile');
});

require __DIR__.'/auth.php';
