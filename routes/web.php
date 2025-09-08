<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AppController;

Route::get('/', [AppController::class, 'index'])->name('inicio');
Route::get('/clientes', [AppController::class, 'clientes'])->name('clientes');
Route::get('/citas', [AppController::class, 'citas'])->name('citas');
