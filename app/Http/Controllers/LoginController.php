<?php

namespace App\Http\Controllers;

use App\Models\UsuarioSistema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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
            'usuario'  => 'required|string',
            'password' => 'required|string',
        ]);

        $usuario  = $request->input('usuario');
        $password = $request->input('password');

        // Buscar al usuario en la tabla usuario_sistema
        $user = UsuarioSistema::where('usuario', $usuario)->first();

        // Verificar que exista y que la contraseña sea correcta
        if ($user && Hash::check($password, $user->password_hash)) {

            // Iniciar sesión manualmente
            Auth::login($user);

            $nombre = $user->nombre ?? $user->usuario;

            return redirect()
                ->route('usuario.cliente')
                ->with('success', "Inicio de sesión exitoso. Bienvenido, {$nombre}");
        }

        // Si falla, regresar al login con mensaje de error
        return back()
            ->with('error', 'Usuario o contraseña incorrectos')
            ->withInput();
    }

    // Cerrar sesión
    public function logout(Request $request)
    {
        Auth::logout();

        // 💡 Esto es importante para que la sesión se invalide bien
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Sesión cerrada correctamente 👋');
    }
}
