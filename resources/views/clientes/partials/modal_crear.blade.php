<div class="modal fade" id="modalCrear" tabindex="-1" role="dialog" aria-labelledby="modalCrearLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            {{-- Creamos PERSONA + CLIENTE (con INE) --}}
            <form id="formCrearCliente" action="{{ route('clientes.store') }}" method="POST" enctype="multipart/form-data">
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
                            <input type="text"
                                   class="form-control @error('nombre') is-invalid @enderror"
                                   id="nombre"
                                   name="nombre"
                                   value="{{ old('nombre') }}"
                                   required>
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group col-md-4">
                            <label for="ap_paterno">Apellido paterno</label>
                            <input type="text"
                                   class="form-control @error('ap_paterno') is-invalid @enderror"
                                   id="ap_paterno"
                                   name="ap_paterno"
                                   value="{{ old('ap_paterno') }}"
                                   required>
                            @error('ap_paterno')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group col-md-4">
                            <label for="ap_materno">Apellido materno</label>
                            <input type="text"
                                   class="form-control @error('ap_materno') is-invalid @enderror"
                                   id="ap_materno"
                                   name="ap_materno"
                                   value="{{ old('ap_materno') }}">
                            @error('ap_materno')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="email">Correo</label>
                            <input type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group col-md-6">
                            <label for="telefono">Teléfono</label>
                            <input type="text"
                                   class="form-control @error('telefono') is-invalid @enderror"
                                   id="telefono"
                                   name="telefono"
                                   value="{{ old('telefono') }}">
                            @error('telefono')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- DOMICILIO / CURP --}}
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="calle">Calle</label>
                            <input type="text"
                                   class="form-control @error('calle') is-invalid @enderror"
                                   id="calle"
                                   name="calle"
                                   value="{{ old('calle') }}">
                            @error('calle')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group col-md-3">
                            <label for="num_casa">Número de casa</label>
                            <input type="text"
                                   class="form-control @error('num_casa') is-invalid @enderror"
                                   id="num_casa"
                                   name="num_casa"
                                   value="{{ old('num_casa') }}">
                            @error('num_casa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group col-md-3">
                            <label for="curp">CURP</label>
                            <input type="text"
                                   class="form-control @error('curp') is-invalid @enderror"
                                   id="curp"
                                   name="curp"
                                   value="{{ old('curp') }}">
                            @error('curp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- INE (archivo) --}}
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="ine">INE (foto o escaneo)</label>
                            <input type="file"
                                   class="form-control-file @error('ine') is-invalid @enderror"
                                   id="ine"
                                   name="ine"
                                   accept="image/*,application/pdf">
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
