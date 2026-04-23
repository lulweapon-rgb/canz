<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| RUTAS DE VISTAS (PANTALLAS) - Usan GET
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/login'); 
});

Route::get('/registro', function () {
    return view('registro'); 
});

// AQUÍ ESTÁ EL CAMBIO: Se agregó ->name('login')
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/dashboard', function () {
    return view('dashboard'); 
})->middleware('auth'); 

Route::get('/verificar-2fa', function () {
    if (!session()->has('usuario_en_espera_2fa')) {
        return redirect('/login');
    }
    return view('verificar-2fa');
});

/*
|--------------------------------------------------------------------------
| RUTAS DE PROCESAMIENTO (JAVASCRIPT) - Usan el prefijo /api
|--------------------------------------------------------------------------
*/
Route::prefix('api')->group(function () {
    Route::post('/registro', [AuthController::class, 'registrar']);
    Route::get('/obtener-todos-los-usuarios', [AuthController::class, 'obtenerTodos']); 
    Route::post('/login-biometrico', [AuthController::class, 'loginBiometrico']);
});

/*
|--------------------------------------------------------------------------
| RUTA PARA PROCESAR EL CÓDIGO 2FA
|--------------------------------------------------------------------------
*/
Route::post('/verificar-2fa', [AuthController::class, 'verificarCodigo']);