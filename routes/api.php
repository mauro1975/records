<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ArtistController;
use App\Http\Controllers\API\TrackingController;

// Public routes
Route::get('artists', [ArtistController::class, 'index']);
Route::get('artists/{id}', [ArtistController::class, 'show']);

// Analytics tracking (rate-limited, no auth required)
Route::middleware('throttle:60,1')->prefix('track')->group(function () {
    Route::post('/session',     [TrackingController::class, 'storeSession']);
    Route::post('/pageview',    [TrackingController::class, 'storePageview']);
    Route::post('/event',       [TrackingController::class, 'storeEvent']);
    Route::post('/performance', [TrackingController::class, 'storePerformance']);
    Route::post('/pageleave',   [TrackingController::class, 'updatePageleave']);
});

Route::middleware('auth:api')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('artists', [ArtistController::class, 'store']);
    Route::put('artists/{id}', [ArtistController::class, 'update']);
    Route::delete('artists/{id}', [ArtistController::class, 'destroy']);
});
