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
                <th>Estado</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($clientes as $cliente)
                @php
                    $persona   = $cliente->persona;
                    $contratos = $cliente->contratos ?? collect();
                    $ineUrl    = $cliente->ine_path ? asset('storage/' . $cliente->ine_path) : '';
                @endphp

                {{-- Si el cliente está inactivo, pintamos la fila en gris --}}
                <tr class="{{ $cliente->activo ? '' : 'table-secondary' }}">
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

                    {{-- ESTADO DEL CLIENTE --}}
                    <td>
                        @if ($cliente->activo)
                            <span class="badge badge-success">Activo</span>
                        @else
                            <span class="badge badge-secondary">Inactivo</span>
                        @endif
                    </td>

                    <td class="text-center">
                        {{-- Botón ver (siempre disponible) --}}
                        <button type="button"
                                class="btn btn-sm btn-info btn-ver"
                                data-id="{{ $cliente->idCliente }}"
                                data-nombre="{{ $persona->nombre }}"
                                data-ap-paterno="{{ $persona->ap_paterno }}"
                                data-ap-materno="{{ $persona->ap_materno }}"
                                data-email="{{ $persona->email }}"
                                data-telefono="{{ $persona->telefono }}"
                                data-calle="{{ $persona->calle }}"
                                data-num-casa="{{ $persona->num_casa }}"
                                data-curp="{{ $persona->curp }}"
                                data-ine-url="{{ $ineUrl }}"
                                data-toggle="modal"
                                data-target="#modalVer">
                            <i class="mdi mdi-eye"></i>
                        </button>

                        @if ($cliente->activo)
                            {{-- Botón editar (solo si está activo) --}}
                            <button type="button"
                                    class="btn btn-sm btn-warning btn-editar"
                                    data-id="{{ $cliente->idCliente }}"
                                    data-nombre="{{ $persona->nombre }}"
                                    data-ap-paterno="{{ $persona->ap_paterno }}"
                                    data-ap-materno="{{ $persona->ap_materno }}"
                                    data-email="{{ $persona->email }}"
                                    data-telefono="{{ $persona->telefono }}"
                                    data-calle="{{ $persona->calle }}"
                                    data-num-casa="{{ $persona->num_casa }}"
                                    data-curp="{{ $persona->curp }}"
                                    data-ine-url="{{ $ineUrl }}"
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
                        @else
                            {{-- Botón activar (solo si está inactivo) --}}
                            <button type="button"
                                    class="btn btn-sm btn-success btn-activar"
                                    data-id="{{ $cliente->idCliente }}"
                                    data-nombre-completo="{{ $persona->nombre }} {{ $persona->ap_paterno }} {{ $persona->ap_materno }}"
                                    data-toggle="modal"
                                    data-target="#modalActivar">
                                <i class="mdi mdi-account-check"></i>
                            </button>
                        @endif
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
