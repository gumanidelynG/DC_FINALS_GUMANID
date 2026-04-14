<?php

use App\Http\Controllers\Api\BidController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

// Public API endpoints
Route::prefix('v1')->group(function () {
    // Public item endpoints
    Route::get('items', [ItemController::class, 'index']);
    Route::get('items/{item}', [ItemController::class, 'show']);
    
    // Public bid endpoints (read-only)
    Route::get('items/{item}/bids', [BidController::class, 'index']);
    
    // Authenticated endpoints
    Route::middleware('auth:sanctum')->group(function () {
        // User management
        Route::get('user', [UserController::class, 'show']);
        Route::put('user', [UserController::class, 'update']);
        
        // Bid management
        Route::post('items/{item}/bids', [BidController::class, 'store']);
        Route::get('user/bids', [BidController::class, 'userBids']);
        Route::put('bids/{bid}', [BidController::class, 'update']);
        Route::delete('bids/{bid}', [BidController::class, 'destroy']);
        
        // Item management
        Route::post('items', [ItemController::class, 'store']);
        Route::put('items/{item}', [ItemController::class, 'update']);
        Route::delete('items/{item}', [ItemController::class, 'destroy']);
        Route::get('user/items', [ItemController::class, 'userItems']);
    });
    
    // Admin endpoints
    Route::middleware('auth:sanctum', 'admin')->group(function () {
        // Admin user management
        Route::get('admin/users', [UserController::class, 'index']);
        Route::get('admin/users/{user}', [UserController::class, 'adminShow']);
        Route::post('admin/users', [UserController::class, 'store']);
        Route::put('admin/users/{user}', [UserController::class, 'adminUpdate']);
        Route::delete('admin/users/{user}', [UserController::class, 'destroy']);
        
        // Admin bid management
        Route::get('admin/bids', [BidController::class, 'adminIndex']);
        Route::get('admin/bids/{bid}', [BidController::class, 'adminShow']);
        Route::put('admin/bids/{bid}', [BidController::class, 'adminUpdate']);
        Route::delete('admin/bids/{bid}', [BidController::class, 'adminDestroy']);
        
        // Admin item management
        Route::get('admin/items', [ItemController::class, 'adminIndex']);
        Route::get('admin/items/{item}', [ItemController::class, 'adminShow']);
        Route::put('admin/items/{item}', [ItemController::class, 'adminUpdate']);
        Route::delete('admin/items/{item}', [ItemController::class, 'adminDestroy']);
    });
});
