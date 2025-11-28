@extends('layouts.app')

@section('title', 'Registro de Clientes')

@section('content')
<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                {{-- ENCABEZADO --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="card-title mb-0">Clientes Registrados</h4>
                        <p class="card-description mb-0">Lista de usuarios de la toma de agua</p>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        {{-- Buscador por nombre --}}
                        <div class="input-group mr-2" style="max-width: 260px;">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="mdi mdi-account-search"></i>
                                </span>
                            </div>
                            <input type="text"
                                   id="searchNombre"
                                   class="form-control"
                                   placeholder="Buscar por nombre...">
                        </div>

                        {{-- Buscador por contrato --}}
                        <div class="input-group mr-2" style="max-width: 260px;">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="mdi mdi-file-document-box"></i>
                                </span>
                            </div>
                            <input type="text"
                                   id="searchContrato"
                                   class="form-control"
                                   placeholder="Buscar por contrato...">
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

                {{-- TABLA DE CLIENTES --}}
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
                                <th>Contratos</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($clientes as $cliente)
                                @php
                                    $persona   = $cliente->persona;
                                    // Números de contrato activos (puede haber varios)
                                    $numsContratos = $cliente->contratos
                                        ? $cliente->contratos->pluck('num_contrato')->implode(', ')
                                        : '';
                                @endphp
                                <tr>
                                    <td>{{ $cliente->idCliente }}</td>
                                    <td class="col-nombre">
                                        {{ $persona->nombre ?? '' }}
                                    </td>
                                    <td>{{ $persona->ap_paterno ?? '' }}</td>
                                    <td>{{ $persona->ap_materno ?? '' }}</td>
                                    <td>{{ $persona->email ?? '' }}</td>
                                    <td>{{ $persona->telefono ?? '' }}</td>
                                    <td class="col-contrato">
                                        {{ $numsContratos !== '' ? $numsContratos : 'Sin contrato activo' }}
                                    </td>
                                    <td class="text-center">
                                        {{-- Botón editar --}}
                                        <button type="button"
                                                class="btn btn-sm btn-warning btn-editar"
                                                data-id="{{ $cliente->idCliente }}"
                                                data-nombre="{{ $persona->nombre }}"
                                                data-ap_paterno="{{ $persona->ap_paterno }}"
                                                data-ap_materno="{{ $persona->ap_materno }}"
                                                data-email="{{ $persona->email }}"
                                                data-telefono="{{ $persona->telefono }}"
                                                data-toggle="modal"
                                                data-target="#modalEditar">
                                            <i class="mdi mdi-pencil"></i>
                                        </button>

                                        {{-- Botón inactivar --}}
                                        <button type="button"
                                                class="btn btn-sm btn-danger btn-inactivar"
                                                data-id="{{ $cliente->idCliente }}"
                                                data-nombre-completo="{{ $persona->nombre }} {{ $persona->ap_paterno }} {{ $persona->ap_materno }}"
                                                data-toggle="modal"
                                                data-target="#modalInactivar">
                                            <i class="mdi mdi-account-off"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">
                                        No hay clientes registrados.
                                    </td>
                                </tr>
                            @endforelse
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
            {{-- Creamos PERSONA + CLIENTE --}}
            <form action="{{ route('clientes.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalCrearLabel">Agregar nuevo cliente</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    {{-- DATOS PERSONA --}}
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
                            <label for="ap_paterno">Apellido paterno</label>
                            <input type="text"
                                   class="form-control"
                                   id="ap_paterno"
                                   name="ap_paterno"
                                   required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="ap_materno">Apellido materno</label>
                            <input type="text"
                                   class="form-control"
                                   id="ap_materno"
                                   name="ap_materno">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="email">Correo</label>
                            <input type="email"
                                   class="form-control"
                                   id="email"
                                   name="email">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="telefono">Teléfono</label>
                            <input type="text"
                                   class="form-control"
                                   id="telefono"
                                   name="telefono">
                        </div>
                    </div>

                    {{-- Si luego quieres, aquí agregas calle, num_casa, etc. --}}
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
            {{-- El action se llena con JS --}}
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
                            <label for="edit_ap_paterno">Apellido paterno</label>
                            <input type="text"
                                   class="form-control"
                                   id="edit_ap_paterno"
                                   name="ap_paterno"
                                   required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="edit_ap_materno">Apellido materno</label>
                            <input type="text"
                                   class="form-control"
                                   id="edit_ap_materno"
                                   name="ap_materno">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="edit_email">Correo</label>
                            <input type="email"
                                   class="form-control"
                                   id="edit_email"
                                   name="email">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="edit_telefono">Teléfono</label>
                            <input type="text"
                                   class="form-control"
                                   id="edit_telefono"
                                   name="telefono">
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
     MODAL INACTIVAR CLIENTE
========================= --}}
<div class="modal fade" id="modalInactivar" tabindex="-1" role="dialog" aria-labelledby="modalInactivarLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            {{-- El action se llena con JS --}}
            <form id="formInactivar" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title" id="modalInactivarLabel">Inactivar cliente</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <p>¿Seguro que deseas <strong>inactivar</strong> al cliente
                        <strong id="inactivarNombre"></strong>?
                    </p>
                    <p class="text-muted mb-0">
                        (Se desactivarán sus contratos activos, pero no se borrará la información).
                    </p>
                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-light"
                            data-dismiss="modal">Cancelar</button>
                    <button type="submit"
                            class="btn btn-danger">Inactivar</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- =========================
     SCRIPTS
========================= --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if (session('success'))
    <script>
        Swal.fire({
            title: "¡Acción exitosa!",
            text: "{{ session('success') }}",
            icon: "success",
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
        });
    </script>
@endif

<script>
    // ===== FILTRO POR NOMBRE Y CONTRATO =====
    function filtrarTabla() {
        let filtroNombre   = $('#searchNombre').val().toLowerCase();
        let filtroContrato = $('#searchContrato').val().toLowerCase();

        $('#tablaClientes tbody tr').each(function () {
            let textoNombre   = $(this).find('.col-nombre').text().toLowerCase();
            let textoContrato = $(this).find('.col-contrato').text().toLowerCase();

            let coincideNombre   = filtroNombre === ''   || textoNombre.includes(filtroNombre);
            let coincideContrato = filtroContrato === '' || textoContrato.includes(filtroContrato);

            $(this).toggle(coincideNombre && coincideContrato);
        });
    }

    $('#searchNombre, #searchContrato').on('keyup change', filtrarTabla);

    // ===== LLENAR MODAL DE EDICIÓN =====
    $('.btn-editar').on('click', function () {
        let btn = $(this);

        let id = btn.data('id');
        $('#edit_idCliente').val(id);
        $('#edit_nombre').val(btn.data('nombre'));
        $('#edit_ap_paterno').val(btn.data('ap_paterno'));
        $('#edit_ap_materno').val(btn.data('ap_materno'));
        $('#edit_email').val(btn.data('email'));
        $('#edit_telefono').val(btn.data('telefono'));

        let url = "{{ url('clientes') }}/" + id; // PUT /clientes/{id}
        $('#formEditar').attr('action', url);
    });

    // ===== LLENAR MODAL DE INACTIVAR =====
    $('.btn-inactivar').on('click', function () {
        let btn = $(this);
        let id = btn.data('id');
        let nombreCompleto = btn.data('nombre-completo');

        $('#inactivarNombre').text(nombreCompleto);

        let url = "{{ url('clientes') }}/" + id; // DELETE /clientes/{id}
        $('#formInactivar').attr('action', url);
    });
</script>
@endsection
