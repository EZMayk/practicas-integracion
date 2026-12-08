<?php

use App\Http\Controllers\HealthController;
use App\Http\Controllers\SolicitudController;
use App\Http\Middleware\CorrelateProbe;
use Illuminate\Support\Facades\Route;

Route::middleware(CorrelateProbe::class)->group(function (): void {
    Route::get('/health', [HealthController::class, 'health']);
    Route::get('/ready', [HealthController::class, 'ready']);
});

Route::post('/solicitudes', [SolicitudController::class, 'store']);
Route::get('/solicitudes/{solicitud}', [SolicitudController::class, 'show']);
