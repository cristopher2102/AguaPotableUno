<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="card-title mb-0">Secciones Registradas</h4>
    </div>

    <div class="d-flex align-items-center gap-2">
        {{-- Buscador por nombre / nombre completo --}}
        <form method="GET" action="{{ route('usuario.cliente') }}" id="formBuscarClientes" class="form-inline mr-2">

            <div class="input-group" style="max-width: 260px;">
                <div class="input-group-prepend">
                    <span class="input-group-text">
                        <i class="mdi mdi-account-search"></i>
                    </span>
                </div>

                <input type="text" name="search" id="searchNombre" class="form-control"
                    placeholder="Buscar por nombre..." value="{{ request('search') }}">
            </div>
        </form>

        {{-- Botón agregar --}}
        <button type="button" class="btn btn-success btn-icon-text" data-toggle="modal" data-target="#modalCrear">
            <i class="mdi mdi-account-plus btn-icon-prepend"></i>
            Nueva sección
        </button>
    </div>
</div>