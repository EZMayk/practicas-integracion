<?php

use App\Http\Controllers\SolicitudController;
use Illuminate\Support\Facades\Route;

Route::post('/solicitudes', [SolicitudController::class, 'store']);
Route::get('/solicitudes/{solicitud}', [SolicitudController::class, 'show']);
