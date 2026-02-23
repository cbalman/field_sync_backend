<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\InspectionController;
use App\Http\Controllers\FormTemplateController;
use App\Http\Controllers\MediaController;
use Illuminate\Support\Facades\Route;

// ── Auth (público) ────────────────────────────────────────────────────────────
Route::prefix('v1')->group(function () {
    Route::post('auth/login', [AuthController::class, 'login']);

    // ── Rutas protegidas por Sanctum ─────────────────────────────────────────
    Route::middleware('auth:sanctum')->group(function () {

        // Auth
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::get('auth/me', [AuthController::class, 'me']);

        // Assets
        Route::get('assets', [AssetController::class, 'index']);
        Route::get('assets/{asset}', [AssetController::class, 'show']);
        Route::post('assets', [AssetController::class, 'store']);
        Route::put('assets/{asset}', [AssetController::class, 'update']);

        // Inspections
        Route::get('inspections', [InspectionController::class, 'index']);
        Route::get('inspections/{inspection}', [InspectionController::class, 'show']);
        Route::post('inspections/sync', [InspectionController::class, 'sync']); // batch sync

        // Form templates
        Route::get('form-templates', [FormTemplateController::class, 'index']);
        Route::get('form-templates/{formId}', [FormTemplateController::class, 'show']);
        Route::post('form-templates', [FormTemplateController::class, 'store']);

        // Media
        Route::post('media/upload', [MediaController::class, 'upload']);
    });
});
