<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Santa cruz Analco - Recuperar contraseña</title>

    <!-- CSS de tu plantilla -->
    <link rel="stylesheet" href="{{ asset('assets/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/flag-icon-css/css/flag-icon.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/demo_1/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/modals.css') }}">
</head>

<body>
<div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
        <div class="content-wrapper d-flex align-items-center auth px-0">
            <div class="row w-100 mx-0">
                <div class="col-lg-4 mx-auto">
                    <div class="auth-form-light text-left py-5 px-4 px-sm-5">
                        <div class="brand-logo text-center mb-3">
                            {{-- Aquí puedes poner tu logo si quieres --}}
                            <h3 class="mb-0">Sistema Agua Potable</h3>
                            <small>Santa Cruz Analco</small>
                        </div>

                        <h4 class="mb-2">¿Olvidaste tu contraseña?</h4>
                        <p class="mb-4">Escribe el correo con el que estás registrado y te enviaremos un enlace para restablecerla.</p>

                        {{-- Mensaje desde el controlador --}}
                        @if (session('mensaje'))
                            <div class="alert alert-info">
                                {{ session('mensaje') }}
                            </div>
                        @endif

                        <form id="registroForm" action="{{ route('password.email') }}" method="POST" class="pt-3">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="correo">Correo electrónico</label>
                                <input type="email"
                                       class="form-control form-control-lg @error('correo') is-invalid @enderror"
                                       id="correo"
                                       name="correo"
                                       placeholder="correo@ejemplo.com"
                                       value="{{ old('correo') }}">
                                @error('correo')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            <div class="mt-3">
                                <button type="submit" class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">
                                    Solicitar nueva contraseña
                                </button>
                            </div>

                            <div class="mt-3 text-center">
                                <a href="{{ route('login') }}" class="auth-link text-black">
                                    Volver al inicio de sesión
                                </a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
        <!-- content-wrapper ends -->
    </div>
    <!-- page-body-wrapper ends -->
</div>
<!-- container-scroller -->

<!-- JS de tu plantilla -->
<script src="{{ asset('assets/vendors/js/vendor.bundle.base.js') }}"></script>
<script src="{{ asset('assets/js/off-canvas.js') }}"></script>
<script src="{{ asset('assets/js/hoverable-collapse.js') }}"></script>
<script src="{{ asset('assets/js/misc.js') }}"></script>
<script src="{{ asset('assets/js/settings.js') }}"></script>
<script src="{{ asset('assets/js/todolist.js') }}"></script>

</body>
</html>
