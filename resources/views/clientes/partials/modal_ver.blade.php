<div class="modal fade" id="modalVer" tabindex="-1" role="dialog" aria-labelledby="modalVerLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalVerLabel">Detalles del usuario</h5>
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
                <button type="button"
                        class="btn btn-light"
                        data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
