<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\cambiarcontrasenniaMailable;
use Illuminate\Support\Facades\Hash;

class ResetPasswordController extends Controller
{
    // 1) Mostrar pantalla "¿Olvidaste tu contraseña?"
    public function showResetForm()
    {
        return view('ResetPasswordViews.olvidosucontrasennia');
    }



    // 2) Procesar el correo y enviar el mail con el enlace
    public function sendResetLinkEmail(Request $request)
    {
        // Validar que venga un correo válido
        $request->validate([
            'correo' => 'required|email',
        ]);

        $correo = $request->input('correo');

        // Buscar el usuario por correo en la tabla persona
        // y unir con usuario_sistema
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

        // Si no existe, regresamos con mensaje
        if (!$usuario) {
            return redirect()
                ->route('password.request')
                ->with('sessionRecuperarContrasennia', 'false')
                ->with('mensaje', 'No existe un usuario con ese correo registrado.');
        }

        // Si el usuario está inactivo
        if (!$usuario->activo) {
            return redirect()
                ->route('password.request')
                ->with('sessionRecuperarContrasennia', 'false')
                ->with('mensaje', 'El usuario está inactivo. No se puede recuperar la contraseña.');
        }

        // Generar token y tiempo de expiración (ej. 30 minutos)
        $token    = Str::random(64);
        $expiraEn = Carbon::now()->addMinutes(30);

        // Guardar token y expiración en usuario_sistema
        DB::table('usuario_sistema')
            ->where('idUsuarioSistema', $usuario->idUsuarioSistema)
            ->update([
                'token_recuperacion' => $token,
                'token_expiracion'   => $expiraEn,
            ]);

        // Enviar el correo
        Mail::to($correo)
            ->send(new cambiarcontrasenniaMailable($usuario->nombre_completo, $token));

        return redirect()
            ->route('password.request')
            ->with('sessionRecuperarContrasennia', 'false')
            ->with('mensaje', 'Te enviamos un correo con las instrucciones para cambiar tu contraseña.');
    }

    // 3) Mostrar formulario para escribir la nueva contraseña
    public function showResetFormWithToken($token)
    {
        // Verificar que el token exista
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

        // Verificar expiración
        if (Carbon::parse($registro->token_expiracion)->isPast()) {
            return redirect()
                ->route('password.request')
                ->with('sessionRecuperarContrasennia', 'false')
                ->with('mensaje', 'El enlace de recuperación ha expirado, solicita uno nuevo.');
        }

        // Mostrar la vista de cambio de contraseña
        return view('ResetPasswordViews.cambiarcontrasennia', [
            'token' => $token,
        ]);
    }

    // 4) Guardar la nueva contraseña
    public function resetPassword(Request $request)
    {
        // Validar datos que vienen del formulario
        $request->validate([
            'mytoken'        => 'required',
            'contrasennia'   => 'required|min:8',
            'recontrasennia' => 'required|same:contrasennia',
        ]);

        $token     = $request->input('mytoken');
        $contraseniaNueva = $request->input('contrasennia');

        // Buscar al usuario por token
        $usuario = DB::table('usuario_sistema')
            ->where('token_recuperacion', $token)
            ->first();

        if (!$usuario) {
            return redirect()
                ->route('password.reset', ['token' => $token])
                ->with('sessionCambiarContrasennia', 'false')
                ->with('mensaje', 'El enlace de recuperación no es válido.');
        }

        // Verificar que el token no haya expirado
        if (Carbon::parse($usuario->token_expiracion)->isPast()) {
            return redirect()
                ->route('password.request')
                ->with('sessionRecuperarContrasennia', 'false')
                ->with('mensaje', 'El enlace de recuperación ha expirado, solicita uno nuevo.');
        }

        // Cifrar la nueva contraseña
        $contraseniaCifrada = Hash::make($contraseniaNueva);

        // Actualizar password y limpiar token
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
    }
}
