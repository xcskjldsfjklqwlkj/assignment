<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\PriceController;
use App\Http\Controllers\Api\SearchJobController;

Route::middleware('api')->group(function () {
    // Product endpoints
    Route::apiResource('products', ProductController::class);

    // Price endpoints
    Route::apiResource('prices', PriceController::class);

    // Search job endpoints
    Route::apiResource('search-jobs', SearchJobController::class)->only(['index', 'show']);
    Route::get('search-jobs/{id}/progress', [SearchJobController::class, 'progress']);

    // Health check
    Route::get('/health', function (Request $request) {
        return response()->json(['status' => 'ok']);
    });
});
