<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ClienteController;

// =========================
//  REDIRECCIÓN RAÍZ -> LOGIN
// =========================
Route::get('/', function() {
    return redirect()->route('login');
});

// =========================
//        AUTENTICACIÓN
// =========================

// Mostrar login
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

// Procesar login
Route::post('/login', [LoginController::class, 'login'])
    ->name('login.submit');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

// =========================
//      RUTAS PROTEGIDAS
// =========================

Route::middleware(['auth', 'prevent-back-history'])->group(function () {

    Route::get('/usuarioCliente', [ClienteController::class, 'index'])
        ->name('usuario.cliente');

    Route::post('/clientes', [ClienteController::class, 'store'])
        ->name('clientes.store');

    Route::put('/clientes/{id}', [ClienteController::class, 'update'])
        ->name('clientes.update');

    Route::delete('/clientes/{id}', [ClienteController::class, 'destroy'])
        ->name('clientes.destroy');
});

Route::put('/clientes/activar/{id}', [ClienteController::class, 'activar'])->name('clientes.activar');

