<div class="modal fade" id="modalActivar" tabindex="-1" role="dialog" aria-labelledby="modalActivarLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="formActivar" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title" id="modalActivarLabel">Activar usuario</h5>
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
