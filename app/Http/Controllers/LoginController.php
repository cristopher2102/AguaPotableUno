<?php

namespace App\Http\Controllers;

use App\Models\UsuarioSistema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validación normal (no va en try)
        $request->validate([
            'usuario'  => 'required|string',
            'password' => 'required|string',
        ]);

        try {
            $usuario  = $request->input('usuario');
            $password = $request->input('password');

            // Buscar usuario
            $user = UsuarioSistema::where('usuario', $usuario)->first();

            // Verificar credenciales
            if ($user && Hash::check($password, $user->password_hash)) {

                Auth::login($user);

                $nombre = $user->nombre ?? $user->usuario;

                return redirect()
                    ->route('usuario.cliente')
                    ->with('success', "Inicio de sesión exitoso. Bienvenido, {$nombre}");
            }

            // Credenciales incorrectas
            return back()
                ->with('error', 'Usuario o contraseña incorrectos')
                ->withInput();

        } catch (\Exception $e) {

            Log::error('Error en login: ' . $e->getMessage());

            return back()
                ->with('error', 'Ocurrió un error inesperado al iniciar sesión')
                ->withInput();
        }
    }

    public function logout(Request $request)
    {
        try {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->with('success', 'Sesión cerrada correctamente');

        } catch (\Exception $e) {

            Log::error('Error al cerrar sesión: ' . $e->getMessage());

            return redirect()
                ->route('login')
                ->with('error', 'Ocurrió un error al cerrar sesión.');
        }
    }
}
