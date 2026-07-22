<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FinanzasController;
use App\Http\Controllers\GrupoController;
use App\Http\Controllers\PerfilController;

Route::get('/', function () {
    return view('index');
});

Route::get('/login', function () {
    return view('login');
});

Route::post('/login', [AuthController::class, 'login']);

Route::post('/registro', [AuthController::class, 'registro']);

Route::get('/logout', [AuthController::class, 'logout']);

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/finanzas', function () {
    return view('finanzas');
});

Route::get('/grupos', function () {
    return view('grupos');
});

Route::get('/perfil', function () {
    return view('perfil');
});

Route::get('/prueba', function () {
    return 'Ruta funcionando';
});

Route::prefix('api')->group(function () {
    Route::get('movimientos', [FinanzasController::class, 'transactions']);
    Route::post('movimientos', [FinanzasController::class, 'storeTransaction']);
    Route::get('metas', [FinanzasController::class, 'metas']);
    Route::post('metas', [FinanzasController::class, 'storeMeta']);

    Route::get('grupos', [GrupoController::class, 'index']);
    Route::post('grupos', [GrupoController::class, 'store']);
    Route::post('grupos/aportes', [GrupoController::class, 'storeAporte']);

    Route::post('perfil', [PerfilController::class, 'update']);
});
