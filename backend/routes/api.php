<?php

use App\Domain\Identity\Http\Controllers\IssueMobileTokenController;
use App\Domain\Identity\Http\Controllers\ListDevicesController;
use App\Domain\Identity\Http\Controllers\RevokeDeviceController;
use App\Domain\Identity\Http\Controllers\RotateMobileTokenController;
use App\Domain\Tenancy\Http\Controllers\ShowTenantContextController;
use App\Http\Controllers\Api\V1\HealthController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function (): void {
    Route::get('/health', HealthController::class)->name('health');

    Route::prefix('auth')->name('auth.')->group(function (): void {
        Route::post('/mobile/token', IssueMobileTokenController::class)
            ->middleware('throttle:mobile-token')->name('mobile-token');

        Route::middleware(['auth:sanctum', 'verified'])->group(function (): void {
            Route::get('/devices', ListDevicesController::class)->name('devices.index');
            Route::delete('/devices/{publicId}', RevokeDeviceController::class)->name('devices.destroy');
            Route::post('/mobile/token/rotate', RotateMobileTokenController::class)->name('mobile-token.rotate');
        });
    });

    Route::middleware(['auth:sanctum', 'verified', 'tenant'])
        ->prefix('tenant')->name('tenant.')->group(function (): void {
            Route::get('/context', ShowTenantContextController::class)->name('context');
        });
});
