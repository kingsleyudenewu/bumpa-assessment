<?php

use App\Http\Controllers\Api\AchievementController;
use App\Http\Controllers\Api\PurchaseController;
use Illuminate\Support\Facades\Route;

Route::prefix('users/{user}')->group(function () {
    Route::get('achievements', [AchievementController::class, 'index']);
    Route::get('achievements/progress', [AchievementController::class, 'progress']);

    Route::get('purchases', [PurchaseController::class, 'index']);
    Route::post('purchases', [PurchaseController::class, 'store']);
});
