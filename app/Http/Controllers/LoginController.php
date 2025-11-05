<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Mostrar el formulario de login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Procesar el login
    public function login(Request $request)
    {
        $request->validate([
            'usuario' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('usuario', 'password');

        // Intentar iniciar sesión
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $nombre = $user->nombre ?? $user->usuario;
            //Redirigir al formulario de clientes con alerta SweetAlert2
            return redirect()
                ->route('clientes.create')
                ->with('success', "Inicio de sesión exitoso. Bienvenido, {$nombre}");
        }

        //Volver con mensaje de error para SweetAlert2
        return back()
            ->with('error', 'Usuario o contraseña incorrectos')
            ->withInput();
    }

    // Cerrar sesión
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Sesión cerrada correctamente 👋');
    }
}
