<div class="modal fade" id="modalInactivar" tabindex="-1" role="dialog" aria-labelledby="modalInactivarLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            {{-- El action se llena con JS --}}
            <form id="formInactivar" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title" id="modalInactivarLabel">Inactivar usuario</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <p>¿Seguro que deseas <strong>inactivar</strong> al usuario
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
<div class="modal fade" id="modalActivar" tabindex="-1" role="dialog" aria-labelledby="modalActivarLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <form id="formActivar" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">Activar usuario</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    ¿Deseas activar nuevamente a
                    <strong id="activarNombre"></strong>?
                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-light"
                            data-dismiss="modal">Cancelar</button>
                    <button type="submit"
                            class="btn btn-success">Activar</button>
                </div>

            </form>
        </div>
    </div>
</div>
