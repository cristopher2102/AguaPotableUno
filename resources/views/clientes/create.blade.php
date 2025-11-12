@extends('layouts.app')

@section('title', 'Crear Registro') {{-- nombre de la vista en la web--}}

@section('content')
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Registro de usuarios</h4>

                    <form  class="cmxform" action="{{ route('clientes.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <fieldset>
                            <div class="form-group">
                                <label for="PrimerNombre">Primer nombre</label>
                                <input id="PrimerNombre" class="form-control" name="PrimerNombre" type="text" placeholder="Primer nombre" required>
                            </div>
                            <div class="form-group">
                                <labe form="SegundoNombre">Segundo nombre</labe>
                                <input id="SegundoNombre" class="form-control" name="SegundoNombre" type="text" placeholder="Segundo nombre">
                            </div>
                            <div class="form-group">
                                <labe form="ApePaterno">Apellido paterno</labe>
                                <input id="ApePaterno" class="form-control" name="ApePaterno" type="text" placeholder="Apellido paterno" required>
                            </div>
                            <div class="form-group">
                                <labe form="ApeMaterno">Apellido materno</labe>
                                <input id="ApeMaterno" class="form-control" name="ApeMaterno" type="text" placeholder="Apellido materno" required>
                            </div>
                            <div class="form-group">
                                <labe form="NumServicio">Número de servicio</labe>
                                <input id="NumServicio" class="form-control" name="NumServicio" type="text" required>
                            </div>
                            <div class="form-group">
                                <labe form="NumToma">Número de toma</labe>
                                <input id="NumToma" class="form-control" name="NumToma" type="text" placeholder="Número de toma" required>
                            </div>
                            <div class="form-group">
                                <labe form="CalleUno">Calle principal</labe>
                                <input id="CalleUno" class="form-control" name="CalleUno" type="text" placeholder="Calle principal" required>
                            </div>
                            <div class="form-group">
                                <labe form="CalleDos">Calle 1</labe>
                                <input id="CalleDos" class="form-control" name="CalleDos" type="text" placeholder="Calle 1" required>
                            </div>
                            <div class="form-group">
                                <labe form="CalleTres">Calle 2</labe>
                                <input id="CalleTres" class="form-control" name="CalleTres" type="text" placeholder="Calle 2" required>
                            </div>
                            <div class="form-group">
                                <labe form="Tel">Número de teléfono</labe>
                                <input id="Tel" class="form-control" name="Tel" type="tel" placeholder="2484566576" required>
                            </div>
                            <div class="form-group">
                                <labe form="Cor">Correo electrónico</labe>
                                <input id="Cor" class="form-control" name="Cor" type="email" placeholder="ejemplo@gmail.com" required>
                            </div>
                        </fieldset>

                        <button type="submit" class="btn btn-primary mt-3">Guardar datos</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('success'))
        <script>
            Swal.fire({
                title: "¡Bienvenido!",
                text: "{{ session('success') }}",
                icon: "success",
                draggable: true,
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });
        </script>
    @endif

@endsection
