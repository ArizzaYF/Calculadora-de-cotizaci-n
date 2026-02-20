<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CotizacionController;

Route::get('/', [CotizacionController::class, 'index']);
Route::post('/calcular', [CotizacionController::class, 'calcular']);