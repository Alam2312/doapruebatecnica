<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\AppointmentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Rutas para Clientes
Route::apiResource('clientes', CustomerController::class);

// Rutas para Citas
Route::apiResource('citas', AppointmentController::class);

// Rutas adicionales para filtros de citas
Route::get('citas/filter/status/{status}', [AppointmentController::class, 'index']);
Route::get('citas/filter/date-range', [AppointmentController::class, 'index']);
