<?php

use App\Http\Controllers\Api\V1\AuthTokenController;
use App\Http\Controllers\Api\V1\ExportController;
use App\Http\Controllers\Api\V1\TranslationController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::post('/auth/token', [AuthTokenController::class, 'store']);

    Route::middleware(['auth:sanctum'])->group(function (): void {
        Route::get('/translations', [TranslationController::class, 'index']);
        Route::post('/translations', [TranslationController::class, 'store']);
        Route::get('/translations/{translation}', [TranslationController::class, 'show']);
        Route::match(['put', 'patch'], '/translations/{translation}', [TranslationController::class, 'update']);
        Route::get('/export', [ExportController::class, 'index'])->middleware('throttle:export');
    });
});
