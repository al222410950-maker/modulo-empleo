<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SolicitanteController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\VacanteController;

Route::get('/', function () {

    return view('welcome');

});

Route::get('/registro', [SolicitanteController::class, 'create']);

Route::post('/registro', [SolicitanteController::class, 'store']);

// ADMIN

Route::get('/admin', [AdminController::class, 'index']);

Route::post('/admin', [AdminController::class, 'validar']);

Route::get('/dashboard', [AdminController::class, 'dashboard']);

Route::get('/logout', [AdminController::class, 'logout']);

Route::get('/solicitantes', [SolicitanteController::class, 'index']);

Route::resource('vacantes', VacanteController::class);

Route::resource('vacantes', App\Http\Controllers\VacanteController::class);