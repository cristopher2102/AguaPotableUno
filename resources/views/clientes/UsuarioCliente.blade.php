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
                            <p class="card-description mb-0">
                                Lista de usuarios de la toma de agua
                                <span class="badge badge-info ml-2">
                                    Total: {{ $clientes->count() }}
                                </span>
                            </p>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            {{-- Buscador por nombre --}}
                            <div class="input-group mr-2" style="max-width: 260px;">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                        <i class="mdi mdi-account-search"></i>
                                    </span>
                                </div>
                                <input type="text" id="searchNombre" class="form-control"
                                    placeholder="Buscar por nombre...">
                            </div>

                            {{-- Buscador por contrato --}}
                            <div class="input-group mr-2" style="max-width: 260px;">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                        <i class="mdi mdi-file-document-box"></i>
                                    </span>
                                </div>
                                <input type="text" id="searchContrato" class="form-control"
                                    placeholder="Buscar por contrato...">
                            </div>

                            {{-- Botón agregar --}}
                            <button type="button" class="btn btn-success btn-icon-text" data-toggle="modal"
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
                                    {{-- Ya no mostramos ID por seguridad --}}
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
                                        $persona = $cliente->persona;
                                        $contratos = $cliente->contratos ?? collect();
                                        $ineUrl = $cliente->ine_path ? asset('storage/' . $cliente->ine_path) : '';
                                    @endphp
                                    <tr>
                                        <td class="col-nombre">
                                            {{ $persona->nombre ?? '' }}
                                        </td>
                                        <td>{{ $persona->ap_paterno ?? '' }}</td>
                                        <td>{{ $persona->ap_materno ?? '' }}</td>
                                        <td>{{ $persona->email ?? '' }}</td>
                                        <td>{{ $persona->telefono ?? '' }}</td>
                                        <td class="col-contrato">
                                            @if ($contratos->isEmpty())
                                                <span class="badge badge-secondary">Sin contrato activo</span>
                                            @else
                                                @foreach ($contratos as $contrato)
                                                    <span class="badge badge-success d-inline-block mb-1">
                                                        {{ $contrato->num_contrato }}
                                                    </span>
                                                @endforeach
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            {{-- Botón ver --}}
                                            <button type="button" class="btn btn-sm btn-info btn-ver"
                                                data-id="{{ $cliente->idCliente }}" data-nombre="{{ $persona->nombre }}"
                                                data-ap-paterno="{{ $persona->ap_paterno }}"
                                                data-ap-materno="{{ $persona->ap_materno }}" data-email="{{ $persona->email }}"
                                                data-telefono="{{ $persona->telefono }}" data-calle="{{ $persona->calle }}"
                                                data-num-casa="{{ $persona->num_casa }}" data-curp="{{ $persona->curp }}"
                                                data-ine-url="{{ $ineUrl }}" data-toggle="modal" data-target="#modalVer">
                                                <i class="mdi mdi-eye"></i>
                                            </button>

                                            {{-- Botón editar --}}
                                            <button type="button" class="btn btn-sm btn-warning btn-editar"
                                                data-id="{{ $cliente->idCliente }}" data-nombre="{{ $persona->nombre }}"
                                                data-ap-paterno="{{ $persona->ap_paterno }}"
                                                data-ap-materno="{{ $persona->ap_materno }}" data-email="{{ $persona->email }}"
                                                data-telefono="{{ $persona->telefono }}" data-calle="{{ $persona->calle }}"
                                                data-num-casa="{{ $persona->num_casa }}" data-curp="{{ $persona->curp }}"
                                                data-ine-url="{{ $ineUrl }}" data-toggle="modal" data-target="#modalEditar">
                                                <i class="mdi mdi-pencil"></i>
                                            </button>

                                            {{-- Botón inactivar --}}
                                            <button type="button" class="btn btn-sm btn-danger btn-inactivar"
                                                data-id="{{ $cliente->idCliente }}"
                                                data-nombre-completo="{{ $persona->nombre }} {{ $persona->ap_paterno }} {{ $persona->ap_materno }}"
                                                data-toggle="modal" data-target="#modalInactivar">
                                                <i class="mdi mdi-account-off"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">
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
    <div class="modal fade" id="modalCrear" tabindex="-1" role="dialog" aria-labelledby="modalCrearLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                {{-- Creamos PERSONA + CLIENTE (con INE) --}}
                <form action="{{ route('clientes.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalCrearLabel">Agregar nuevo cliente</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        {{-- ERRORES DE VALIDACIÓN (opcional) --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <h6 class="font-weight-bold mb-2">
                                    <i class="mdi mdi-alert-circle-outline"></i> Hay errores en el formulario
                                </h6>
                                <ul class="mb-0 pl-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- DATOS PERSONA --}}
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="nombre">Nombre</label>
                                <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="nombre"
                                    name="nombre" value="{{ old('nombre') }}" required>
                                @error('nombre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group col-md-4">
                                <label for="ap_paterno">Apellido paterno</label>
                                <input type="text" class="form-control @error('ap_paterno') is-invalid @enderror"
                                    id="ap_paterno" name="ap_paterno" value="{{ old('ap_paterno') }}" required>
                                @error('ap_paterno')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group col-md-4">
                                <label for="ap_materno">Apellido materno</label>
                                <input type="text" class="form-control @error('ap_materno') is-invalid @enderror"
                                    id="ap_materno" name="ap_materno" value="{{ old('ap_materno') }}">
                                @error('ap_materno')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="email">Correo</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                    name="email" value="{{ old('email') }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="telefono">Teléfono</label>
                                <input type="text" class="form-control @error('telefono') is-invalid @enderror"
                                    id="telefono" name="telefono" value="{{ old('telefono') }}">
                                @error('telefono')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- DOMICILIO / CURP --}}
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="calle">Calle</label>
                                <input type="text" class="form-control @error('calle') is-invalid @enderror" id="calle"
                                    name="calle" value="{{ old('calle') }}">
                                @error('calle')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group col-md-3">
                                <label for="num_casa">Número de casa</label>
                                <input type="text" class="form-control @error('num_casa') is-invalid @enderror"
                                    id="num_casa" name="num_casa" value="{{ old('num_casa') }}">
                                @error('num_casa')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group col-md-3">
                                <label for="curp">CURP</label>
                                <input type="text" class="form-control @error('curp') is-invalid @enderror" id="curp"
                                    name="curp" value="{{ old('curp') }}">
                                @error('curp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- INE (archivo) --}}
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="ine">INE (foto o escaneo)</label>
                                <input type="file" class="form-control-file @error('ine') is-invalid @enderror" id="ine"
                                    name="ine" accept="image/*,application/pdf">
                                @error('ine')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">
                                    Formatos permitidos: JPG, PNG o PDF. Máx 2 MB.
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- =========================
    MODAL VER CLIENTE
    ========================= --}}
    <div class="modal fade" id="modalVer" tabindex="-1" role="dialog" aria-labelledby="modalVerLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalVerLabel">Detalles del cliente</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Nombre completo</dt>
                        <dd class="col-sm-9" id="ver_nombre_completo"></dd>

                        <dt class="col-sm-3">Correo</dt>
                        <dd class="col-sm-9" id="ver_email"></dd>

                        <dt class="col-sm-3">Teléfono</dt>
                        <dd class="col-sm-9" id="ver_telefono"></dd>

                        <dt class="col-sm-3">Dirección</dt>
                        <dd class="col-sm-9" id="ver_direccion"></dd>

                        <dt class="col-sm-3">Número de casa</dt>
                        <dd class="col-sm-9" id="ver_num_casa"></dd>

                        <dt class="col-sm-3">CURP</dt>
                        <dd class="col-sm-9" id="ver_curp"></dd>

                        <dt class="col-sm-3">INE</dt>
                        <dd class="col-sm-9">
                            <a href="#" id="ver_ine_link" target="_blank" style="display:none;">
                                Ver archivo de INE
                            </a>
                            <span id="ver_ine_no" class="text-muted">
                                No se ha registrado INE.
                            </span>
                        </dd>
                    </dl>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    {{-- =========================
    MODAL EDITAR CLIENTE
    ========================= --}}
    <div class="modal fade" id="modalEditar" tabindex="-1" role="dialog" aria-labelledby="modalEditarLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                {{-- El action se llena con JS --}}
                <form id="formEditar" method="POST" enctype="multipart/form-data">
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
                                <input type="text" class="form-control" id="edit_nombre" name="nombre" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="edit_ap_paterno">Apellido paterno</label>
                                <input type="text" class="form-control" id="edit_ap_paterno" name="ap_paterno" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="edit_ap_materno">Apellido materno</label>
                                <input type="text" class="form-control" id="edit_ap_materno" name="ap_materno">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="edit_email">Correo</label>
                                <input type="email" class="form-control" id="edit_email" name="email">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="edit_telefono">Teléfono</label>
                                <input type="text" class="form-control" id="edit_telefono" name="telefono">
                            </div>
                        </div>

                        {{-- DOMICILIO / CURP --}}
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="edit_calle">Calle</label>
                                <input type="text" class="form-control" id="edit_calle" name="calle">
                            </div>
                            <div class="form-group col-md-3">
                                <label for="edit_num_casa">Número de casa</label>
                                <input type="text" class="form-control" id="edit_num_casa" name="num_casa">
                            </div>
                            <div class="form-group col-md-3">
                                <label for="edit_curp">CURP</label>
                                <input type="text" class="form-control" id="edit_curp" name="curp">
                            </div>
                        </div>

                        {{-- INE --}}
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="edit_ine">Actualizar INE (opcional)</label>
                                <input type="file" class="form-control-file" id="edit_ine" name="ine"
                                    accept="image/*,application/pdf">
                                <small class="form-text text-muted">
                                    Si seleccionas un archivo, se reemplazará la INE actual.
                                </small>
                                <div class="mt-1">
                                    <a href="#" id="edit_ine_actual" target="_blank" style="display:none;">
                                        Ver INE actual
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- =========================
    MODAL INACTIVAR CLIENTE
    ========================= --}}
    <div class="modal fade" id="modalInactivar" tabindex="-1" role="dialog" aria-labelledby="modalInactivarLabel"
        aria-hidden="true">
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
                        <button type="button" class="btn btn-light" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger">Inactivar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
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
            let filtroNombre = $('#searchNombre').val().toLowerCase();
            let filtroContrato = $('#searchContrato').val().toLowerCase();

            $('#tablaClientes tbody tr').each(function () {
                let textoNombre = $(this).find('.col-nombre').text().toLowerCase();
                let textoContrato = $(this).find('.col-contrato').text().toLowerCase();

                let coincideNombre = !filtroNombre || textoNombre.includes(filtroNombre);
                let coincideContrato = !filtroContrato || textoContrato.includes(filtroContrato);

                $(this).toggle(coincideNombre && coincideContrato);
            });
        }

        $(document).ready(function () {

            $('#searchNombre, #searchContrato').on('keyup change', filtrarTabla);

            // ===== LLENAR MODAL DE VER =====
            $('.btn-ver').on('click', function () {
                let btn = $(this);

                let nombre = btn.data('nombre') || '';
                let apPaterno = btn.data('apPaterno') || '';
                let apMaterno = btn.data('apMaterno') || '';
                let email = btn.data('email') || '';
                let telefono = btn.data('telefono') || '';
                let calle = btn.data('calle') || '';
                let numCasa = btn.data('numCasa') || '';
                let curp = btn.data('curp') || '';
                let ineUrl = btn.data('ineUrl') || '';

                $('#ver_nombre_completo').text(
                    (nombre + ' ' + apPaterno + ' ' + apMaterno).trim()
                );
                $('#ver_email').text(email || 'Sin correo');
                $('#ver_telefono').text(telefono || 'Sin teléfono');

                let direccion = '';
                if (calle || numCasa) {
                    direccion = calle;
                    if (numCasa) {
                        direccion += ' #' + numCasa;
                    }
                } else {
                    direccion = 'Sin dirección registrada';
                }
                $('#ver_direccion').text(direccion);

                // Nuevo: mostrar número de casa explícito
                $('#ver_num_casa').text(numCasa || 'Sin número de casa');

                $('#ver_curp').text(curp || 'Sin CURP registrada');


                if (ineUrl) {
                    $('#ver_ine_link').attr('href', ineUrl).show();
                    $('#ver_ine_no').hide();
                } else {
                    $('#ver_ine_link').hide();
                    $('#ver_ine_no').show();
                }
            });

            // ===== LLENAR MODAL DE EDICIÓN =====
            $('.btn-editar').on('click', function () {
                let btn = $(this);

                let id = btn.data('id');
                let nombre = btn.data('nombre') || '';
                let apPaterno = btn.data('apPaterno') || '';
                let apMaterno = btn.data('apMaterno') || '';
                let email = btn.data('email') || '';
                let telefono = btn.data('telefono') || '';
                let calle = btn.data('calle') || '';
                let numCasa = btn.data('numCasa') || '';
                let curp = btn.data('curp') || '';
                let ineUrl = btn.data('ineUrl') || '';

                $('#edit_idCliente').val(id);
                $('#edit_nombre').val(nombre);
                $('#edit_ap_paterno').val(apPaterno);
                $('#edit_ap_materno').val(apMaterno);
                $('#edit_email').val(email);
                $('#edit_telefono').val(telefono);
                $('#edit_calle').val(calle);
                $('#edit_num_casa').val(numCasa);
                $('#edit_curp').val(curp);

                if (ineUrl) {
                    $('#edit_ine_actual')
                        .attr('href', ineUrl)
                        .show();
                } else {
                    $('#edit_ine_actual').hide();
                }

                let url = "{{ url('clientes') }}/" + id; // PUT /clientes/{id}
                $('#formEditar').attr('action', url);
            });

            // ===== LLENAR MODAL DE INACTIVAR =====
            $('.btn-inactivar').on('click', function () {
                let btn = $(this);
                let id = btn.data('id');
                let nombreCompleto = btn.data('nombreCompleto');

                $('#inactivarNombre').text(nombreCompleto);

                let url = "{{ url('clientes') }}/" + id; // DELETE /clientes/{id}
                $('#formInactivar').attr('action', url);
            });
        });
    </script>
@endpush