{{-- resources/views/ResetPasswordViews/cambiarcontrasennia.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cambio de contraseña</title>
</head>
<body>
    <h1>Hola {{ $usuario->nombre ?? 'usuario' }}</h1>

    <p>Se ha solicitado un cambio de contraseña para tu cuenta del sistema de agua potable.</p>

    <p>Si tú hiciste esta solicitud, sigue las instrucciones que se te proporcionen en el sistema.</p>

    <p>Si no fuiste tú, por favor repórtalo al comité.</p>

    <p>Saludos,<br> Sistema de Agua Potable</p>
</body>
</html>
