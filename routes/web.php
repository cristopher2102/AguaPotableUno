<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ClienteController;

// Redirigir raíz al login
Route::get('/', function() {
    return redirect()->route('login');
});

// Mostrar login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');

// Procesar login
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// =========================
//   RUTA NUEVA DE CLIENTE
// =========================

Route::get('/usuarioCliente', function () {
    return view('clientes.UsuarioCliente');// resources/views/usuarioCliente.blade.php
})->middleware('auth')->name('usuario.cliente');

// =========================
//     CRUD CLIENTES
// =========================

// Mostrar formulario de registro de clientes
Route::get('/clientes/create', [ClienteController::class, 'create'])
    ->middleware('auth')
    ->name('clientes.create');

// Guardar cliente
Route::post('/clientes', [ClienteController::class, 'store'])
    ->middleware('auth')
    ->name('clientes.store');
