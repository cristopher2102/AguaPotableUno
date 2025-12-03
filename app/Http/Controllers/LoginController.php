<?php

namespace App\Http\Controllers;

use App\Models\UsuarioSistema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'usuario'  => 'required|string',
            'password' => 'required|string',
        ]);

        $usuario  = $request->input('usuario');
        $password = $request->input('password');

        // Buscar al usuario
        $user = UsuarioSistema::where('usuario', $usuario)->first();

        // Verificar
        if ($user && Hash::check($password, $user->password_hash)) {

            Auth::login($user);

            $nombre = $user->nombre ?? $user->usuario;

            return redirect()
                ->route('usuario.cliente')
                ->with('success', "Inicio de sesión exitoso. Bienvenido, {$nombre}");
        }

        // error de contraseña o usuario
        return back()
            ->with('error', 'Usuario o contraseña incorrectos')
            ->withInput();
    }

    // Cerrar sesion
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Sesión cerrada correctamente');
    }
}
