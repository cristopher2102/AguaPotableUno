<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ResetPasswordController;

Route::get('/', function() {
    return redirect()->route('login');
});

// Mostrar login
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

// Procesar login
Route::post('/login', [LoginController::class, 'login'])
    ->name('login.submit');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

Route::middleware(['auth', 'prevent-back-history'])->group(function () {

    Route::get('/usuarioCliente', [ClienteController::class, 'index'])->name('usuario.cliente');
    Route::post('/clientes', [ClienteController::class, 'store'])->name('clientes.store');
    Route::put('/clientes/{id}', [ClienteController::class, 'update'])->name('clientes.update');
    Route::delete('/clientes/{id}', [ClienteController::class, 'destroy'])->name('clientes.destroy');
    Route::put('/clientes/activar/{id}', [ClienteController::class, 'activar'])->name('clientes.activar');
});


Route::put('/clientes/activar/{id}', [ClienteController::class, 'activar'])->name('clientes.activar');

Route::get('/correo-cambio-contrasenia/{id}', [ResetPasswordController::class, 'enviarCorreoCambioContrasenia'])
    ->name('correo.cambioContrasenia');

// Mostrar formulario "¿Olvidaste tu contraseña?"
Route::get('/password/forgot', [ResetPasswordController::class, 'showResetForm'])
    ->name('password.request');

// Enviar correo con el enlace (usa el correo que escriben)
Route::put('/password/email', [ResetPasswordController::class, 'sendResetLinkEmail'])
    ->name('password.email');

// Mostrar formulario para cambiar la contraseña (cuando entran desde el correo)
Route::get('/password/reset/{token}', [ResetPasswordController::class, 'showResetFormWithToken'])
    ->name('password.reset');

// Guardar la nueva contraseña
Route::put('/password/reset', [ResetPasswordController::class, 'resetPassword'])
    ->name('password.update');

