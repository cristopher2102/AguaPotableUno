@extends('layouts.app')

@section('title', 'Registro de Clientes')

@section('content')
<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="card-title mb-0">Clientes Registrados</h4>
                        <p class="card-description mb-0">Lista de usuarios de la toma de agua</p>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        {{-- Buscador --}}
                        <div class="input-group mr-2">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="mdi mdi-magnify"></i>
                                </span>
                            </div>
                            <input type="text"
                                   id="searchInput"
                                   class="form-control"
                                   placeholder="Buscar por nombre...">
                        </div>

                        {{-- Botón agregar --}}
                        <button type="button"
                                class="btn btn-success btn-icon-text"
                                data-toggle="modal"
                                data-target="#modalCrear">
                            <i class="mdi mdi-account-plus btn-icon-prepend"></i>
                            Nuevo cliente
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped" id="tablaClientes">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Apellido paterno</th>
                                <th>Apellido materno</th>
                                <th>Correo</th>
                                <th>Teléfono</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($clientes as $cliente)
                                <tr>
                                    <td>{{ $cliente->idCliente }}</td>
                                    <td>{{ $cliente->nombre }}</td>
                                    <td>{{ $cliente->apaterno }}</td>
                                    <td>{{ $cliente->amaterno }}</td>
                                    <td>{{ $cliente->correo }}</td>
                                    <td>{{ $cliente->telefono }}</td>
                                    <td class="text-center">
                                        {{-- Botón editar --}}
                                        <button type="button"
                                                class="btn btn-sm btn-warning btn-editar"
                                                data-id="{{ $cliente->idCliente }}"
                                                data-nombre="{{ $cliente->nombre }}"
                                                data-apaterno="{{ $cliente->apaterno }}"
                                                data-amaterno="{{ $cliente->amaterno }}"
                                                data-correo="{{ $cliente->correo }}"
                                                data-telefono="{{ $cliente->telefono }}"
                                                data-toggle="modal"
                                                data-target="#modalEditar">
                                            <i class="mdi mdi-pencil"></i>
                                        </button>

                                        {{-- Botón eliminar --}}
                                        <button type="button"
                                                class="btn btn-sm btn-danger btn-eliminar"
                                                data-id="{{ $cliente->idCliente }}"
                                                data-nombre="{{ $cliente->nombre }}"
                                                data-toggle="modal"
                                                data-target="#modalEliminar">
                                            <i class="mdi mdi-delete"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach

                            @if ($clientes->isEmpty())
                                <tr>
                                    <td colspan="7" class="text-center">
                                        No hay clientes registrados.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- =========================
     MODAL CREAR CLIENTE
========================= --}}
<div class="modal fade" id="modalCrear" tabindex="-1" role="dialog" aria-labelledby="modalCrearLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="{{ route('clientes.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalCrearLabel">Agregar nuevo cliente</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="nombre">Nombre</label>
                            <input type="text"
                                   class="form-control"
                                   id="nombre"
                                   name="nombre"
                                   required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="apaterno">Apellido paterno</label>
                            <input type="text"
                                   class="form-control"
                                   id="apaterno"
                                   name="apaterno"
                                   required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="amaterno">Apellido materno</label>
                            <input type="text"
                                   class="form-control"
                                   id="amaterno"
                                   name="amaterno"
                                   required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="correo">Correo</label>
                            <input type="email"
                                   class="form-control"
                                   id="correo"
                                   name="correo"
                                   required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="telefono">Teléfono</label>
                            <input type="number"
                                   class="form-control"
                                   id="telefono"
                                   name="telefono"
                                   required>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-light"
                            data-dismiss="modal">Cancelar</button>
                    <button type="submit"
                            class="btn btn-success">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- =========================
     MODAL EDITAR CLIENTE
========================= --}}
<div class="modal fade" id="modalEditar" tabindex="-1" role="dialog" aria-labelledby="modalEditarLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            {{-- El id real se llenará con JS --}}
            <form id="formEditar" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditarLabel">Editar cliente</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="edit_idCliente" name="idCliente">

                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="edit_nombre">Nombre</label>
                            <input type="text"
                                   class="form-control"
                                   id="edit_nombre"
                                   name="nombre"
                                   required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="edit_apaterno">Apellido paterno</label>
                            <input type="text"
                                   class="form-control"
                                   id="edit_apaterno"
                                   name="apaterno"
                                   required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="edit_amaterno">Apellido materno</label>
                            <input type="text"
                                   class="form-control"
                                   id="edit_amaterno"
                                   name="amaterno"
                                   required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="edit_correo">Correo</label>
                            <input type="email"
                                   class="form-control"
                                   id="edit_correo"
                                   name="correo"
                                   required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="edit_telefono">Teléfono</label>
                            <input type="number"
                                   class="form-control"
                                   id="edit_telefono"
                                   name="telefono"
                                   required>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-light"
                            data-dismiss="modal">Cancelar</button>
                    <button type="submit"
                            class="btn btn-primary">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- =========================
     MODAL ELIMINAR CLIENTE
========================= --}}
<div class="modal fade" id="modalEliminar" tabindex="-1" role="dialog" aria-labelledby="modalEliminarLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            {{-- El id real se llenará con JS --}}
            <form id="formEliminar" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEliminarLabel">Eliminar cliente</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <p>¿Seguro que deseas eliminar al cliente
                        <strong id="eliminarNombre"></strong>?
                    </p>
                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-light"
                            data-dismiss="modal">Cancelar</button>
                    <button type="submit"
                            class="btn btn-danger">Eliminar</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- =========================
     SCRIPTS
========================= --}}
{{-- SweetAlert2 --}}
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

<script>
    // Filtro por texto (busca en todas las columnas, incluyendo nombre)
    $('#searchInput').on('keyup', function () {
        let value = $(this).val().toLowerCase();
        $('#tablaClientes tbody tr').filter(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });

    // Llenar modal de edición
    $('.btn-editar').on('click', function () {
        let btn = $(this);

        let id = btn.data('id');
        $('#edit_idCliente').val(id);
        $('#edit_nombre').val(btn.data('nombre'));
        $('#edit_apaterno').val(btn.data('apaterno'));
        $('#edit_amaterno').val(btn.data('amaterno'));
        $('#edit_correo').val(btn.data('correo'));
        $('#edit_telefono').val(btn.data('telefono'));

        // Cambiar la acción del formulario con la ruta de Laravel
        let url = "{{ url('clientes') }}/" + id; // equivalente a route('clientes.update', id)
        $('#formEditar').attr('action', url);
    });

    // Llenar modal de eliminación
    $('.btn-eliminar').on('click', function () {
        let btn = $(this);
        let id = btn.data('id');
        let nombre = btn.data('nombre');

        $('#eliminarNombre').text(nombre);

        let url = "{{ url('clientes') }}/" + id; // equivalente a route('clientes.destroy', id)
        $('#formEliminar').attr('action', url);
    });
</script>
@endsection
