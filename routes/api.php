<?php

use App\Http\Controllers\api\v1\admin\CategoryController;
use App\Http\Controllers\api\v1\auth\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\v1\public\ProductController as PublicProductController;
use App\Http\Controllers\api\v1\admin\ProductController as AdminProductController;
use App\Http\Controllers\api\v1\public\CartController;
use App\Http\Controllers\api\v1\public\OrderController;

Route::prefix('v1')->group(function () {

    // =========================
    // AUTH
    // =========================
    Route::prefix('auth')->group(function () {
        Route::post('/login', [AuthController::class, 'login'])
            ->middleware('throttle:10,1');

        Route::post('/register', [AuthController::class, 'register'])
            ->middleware('throttle:5,1');
    });

    // =========================
    // PUBLIC API
    // =========================
    Route::prefix('products')->group(function () {
        Route::get('/featured', [PublicProductController::class, 'featured']);
        Route::get('/', [PublicProductController::class, 'index']);
        Route::get('/{product}', [PublicProductController::class, 'show']);
    });

    // =========================
    // AUTHENTICATED USERS
    // =========================
    Route::middleware('auth:sanctum')->group(function () {

        Route::prefix('auth')->group(function () {
            Route::get('/me', [AuthController::class, 'me']);
            Route::post('/logout', [AuthController::class, 'logout']);
            Route::post('/user/address', [AuthController::class, 'store']);
        });

        Route::prefix('cart')->group(function () {
            Route::get('/', [CartController::class, 'index']);
            Route::post('/add', [CartController::class, 'add']);
            Route::put('/update/{item}', [CartController::class, 'update']);
            Route::delete('/remove/{item}', [CartController::class, 'remove']);
            Route::delete('/clear', [CartController::class, 'clear']);
        });

        Route::prefix('orders')->group(function () {
            Route::post('/checkout', [OrderController::class, 'checkout']);
            Route::get('/', [OrderController::class, 'index']);
            Route::get('/{order}', [OrderController::class, 'show']);
        });

        // =========================
        // ADMIN AREA
        // =========================
        Route::prefix('admin')
            ->middleware('role:admin')
            ->group(function () {
                Route::apiResource('categories', CategoryController::class);
                Route::apiResource('products', AdminProductController::class);
            });
    });
});
