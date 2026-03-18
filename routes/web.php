<?php

use Illuminate\Support\Facades\Route;
use App\Models\Artist;
use App\Http\Controllers\API\ContactsApiController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminContactsController;
use App\Http\Controllers\Admin\AdminArtistsController;
use App\Http\Controllers\Admin\AdminAnalyticsController;

Route::get('/', function () {
    $artists = Artist::with(['coverImage', 'images'])->get();
    return view('welcome', compact('artists'));
});

// Updated to reflect new structure
Route::get('/artists', function () {
    return view('artists.index');
});

Route::get('/artists/{id}', function ($id) {
    $artist = \App\Models\Artist::with(['images', 'coverImage'])->findOrFail($id);
    return view('artists.show', compact('artist'));
})->name('artists.show');

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/cookies', function () {
    return view('cookies');
})->name('cookies');

Route::post('/contact', [ContactsApiController::class, 'store'])->name('contact.store');

// ─── Admin ────────────────────────────────────────────────────────────────────

// /admin → redirect to login
Route::get('/admin', function () {
    return redirect()->route('admin.login');
});

// Guest-only login routes
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
});

// Authenticated admin area
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    Route::get('/contacts', [AdminContactsController::class, 'index'])->name('contacts.index');

    // Artists CRUD
    Route::get('/artists',           [AdminArtistsController::class, 'index'])->name('artists.index');
    Route::get('/artists/create',    [AdminArtistsController::class, 'create'])->name('artists.create');
    Route::post('/artists',          [AdminArtistsController::class, 'store'])->name('artists.store');
    Route::get('/artists/{id}/edit', [AdminArtistsController::class, 'edit'])->name('artists.edit');
    Route::post('/artists/{id}',     [AdminArtistsController::class, 'update'])->name('artists.update');
    Route::delete('/artists/{id}',   [AdminArtistsController::class, 'destroy'])->name('artists.destroy');

    // Analytics
    Route::get('/analytics', [AdminAnalyticsController::class, 'index'])->name('analytics');
});

