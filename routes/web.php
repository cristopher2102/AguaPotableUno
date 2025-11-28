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
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');

// Procesar login
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// =========================
//      CLIENTES (VISTA)
// =========================

// Listado de clientes (vista UsuarioCliente.blade.php)
Route::get('/usuarioCliente', [ClienteController::class, 'index'])
    ->middleware('auth')
    ->name('usuario.cliente');


// =========================
//       CRUD CLIENTES
// =========================

// (Opcional) Mostrar formulario de registro de clientes en una vista aparte.
// Úsalo solo si tienes el método create() en el controlador y una vista.
// Si no lo usas, puedes comentar o eliminar esta ruta.
/*
Route::get('/clientes/create', [ClienteController::class, 'create'])
    ->middleware('auth')
    ->name('clientes.create');
*/

// Guardar cliente (desde el modal "Nuevo cliente")
Route::post('/clientes', [ClienteController::class, 'store'])
    ->middleware('auth')
    ->name('clientes.store');

// Actualizar cliente (desde el modal "Editar cliente")
Route::put('/clientes/{id}', [ClienteController::class, 'update'])
    ->middleware('auth')
    ->name('clientes.update');

// Inactivar cliente (desde el modal "Inactivar cliente")
Route::delete('/clientes/{id}', [ClienteController::class, 'destroy'])
    ->middleware('auth')
    ->name('clientes.destroy');
