<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="card-title mb-0">Clientes Registrados</h4>
        <p class="card-description mb-0">
            Lista de usuarios de la toma de agua
            {{--
            <span class="badge badge-info ml-2">
                Total: {{ $clientes->count() }}
            </span>
            --}}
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
