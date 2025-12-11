<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\cambiarcontrasenniaMailable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class ResetPasswordController extends Controller
{
    // 1) Formulario inicial: "¿Olvidaste tu contraseña?"
    public function showResetForm()
    {
        return view('ResetPasswordViews.olvidosucontrasennia');
    }

    // 2) Procesar correo y enviar enlace
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
        ]);

        try {
            $correo = $request->input('correo');

            // Buscar usuario
            $usuario = DB::table('persona as p')
                ->join('usuario_sistema as us', 'p.idPersona', '=', 'us.idPersona')
                ->select(
                    'us.idUsuarioSistema',
                    'us.activo',
                    DB::raw("CONCAT(p.nombre,' ',p.ap_paterno,' ',p.ap_materno) as nombre_completo"),
                    'p.email'
                )
                ->where('p.email', $correo)
                ->first();

            if (!$usuario) {
                return redirect()
                    ->route('password.request')
                    ->with('sessionRecuperarContrasennia', 'false')
                    ->with('mensaje', 'No existe un usuario con ese correo registrado.');
            }

            if (!$usuario->activo) {
                return redirect()
                    ->route('password.request')
                    ->with('sessionRecuperarContrasennia', 'false')
                    ->with('mensaje', 'El usuario está inactivo. No se puede recuperar la contraseña.');
            }

            // Crear token
            $token = Str::random(64);
            $expiraEn = Carbon::now()->addMinutes(30);

            // Guardar token en BD
            DB::table('usuario_sistema')
                ->where('idUsuarioSistema', $usuario->idUsuarioSistema)
                ->update([
                    'token_recuperacion' => $token,
                    'token_expiracion'   => $expiraEn,
                ]);

            // Enviar el correo
            Mail::to($correo)->send(new cambiarcontrasenniaMailable($usuario->nombre_completo, $token));

            return redirect()
                ->route('password.request')
                ->with('sessionRecuperarContrasennia', 'false')
                ->with('mensaje', 'Te enviamos un correo con las instrucciones para cambiar tu contraseña.');

        } catch (\Exception $e) {

            Log::error("Error en envío de correo de recuperación: " . $e->getMessage());

            return redirect()
                ->route('password.request')
                ->with('sessionRecuperarContrasennia', 'false')
                ->with('mensaje', 'Ocurrió un error al enviar el correo. Intenta nuevamente.');
        }
    }

    // 3) Formulario donde el usuario escribe la nueva contraseña
    public function showResetFormWithToken($token)
    {
        try {
            $registro = DB::table('usuario_sistema')
                ->select('token_expiracion')
                ->where('token_recuperacion', $token)
                ->first();

            if (!$registro) {
                return redirect()
                    ->route('password.request')
                    ->with('sessionRecuperarContrasennia', 'false')
                    ->with('mensaje', 'El enlace de recuperación no es válido.');
            }

            if (Carbon::parse($registro->token_expiracion)->isPast()) {
                return redirect()
                    ->route('password.request')
                    ->with('sessionRecuperarContrasennia', 'false')
                    ->with('mensaje', 'El enlace de recuperación ha expirado.');
            }

            return view('ResetPasswordViews.cambiarcontrasennia', [
                'token' => $token,
            ]);

        } catch (\Exception $e) {

            Log::error("Error en showResetFormWithToken: " . $e->getMessage());

            return redirect()
                ->route('password.request')
                ->with('mensaje', 'Ocurrió un error al procesar el enlace de recuperación.');
        }
    }

    // 4) Guardar la nueva contraseña
    public function resetPassword(Request $request)
    {
        $request->validate([
            'mytoken'        => 'required',
            'contrasennia'   => 'required|min:8',
            'recontrasennia' => 'required|same:contrasennia',
        ]);

        try {
            $token = $request->input('mytoken');
            $contraseniaNueva = $request->input('contrasennia');

            // Buscar usuario por token
            $usuario = DB::table('usuario_sistema')
                ->where('token_recuperacion', $token)
                ->first();

            if (!$usuario) {
                return redirect()
                    ->route('password.reset', ['token' => $token])
                    ->with('sessionCambiarContrasennia', 'false')
                    ->with('mensaje', 'El enlace de recuperación no es válido.');
            }

            // Verificar expiración
            if (Carbon::parse($usuario->token_expiracion)->isPast()) {
                return redirect()
                    ->route('password.request')
                    ->with('sessionRecuperarContrasennia', 'false')
                    ->with('mensaje', 'El enlace ha expirado, solicita uno nuevo.');
            }

            // Cifrar contraseña
            $contraseniaCifrada = Hash::make($contraseniaNueva);

            // Actualizar BD
            DB::table('usuario_sistema')
                ->where('idUsuarioSistema', $usuario->idUsuarioSistema)
                ->update([
                    'password_hash'      => $contraseniaCifrada,
                    'token_recuperacion' => null,
                    'token_expiracion'   => null,
                ]);

            return redirect()
                ->route('login')
                ->with('sessionCambiarContrasennia', 'false')
                ->with('mensaje', 'Tu contraseña se ha actualizado correctamente.');

        } catch (\Exception $e) {

            Log::error("Error al actualizar contraseña: " . $e->getMessage());

            return redirect()
                ->route('password.reset', ['token' => $request->mytoken])
                ->with('sessionCambiarContrasennia', 'false')
                ->with('mensaje', 'Ocurrió un error al cambiar tu contraseña.');
        }
    }
}
