<div class="modal fade" id="modalEditar" tabindex="-1" role="dialog" aria-labelledby="modalEditarLabel" aria-hidden="true">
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

                    {{-- DOMICILIO / CURP --}}
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="edit_calle">Calle</label>
                            <input type="text"
                                   class="form-control"
                                   id="edit_calle"
                                   name="calle">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="edit_num_casa">Número de casa</label>
                            <input type="text"
                                   class="form-control"
                                   id="edit_num_casa"
                                   name="num_casa">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="edit_curp">CURP</label>
                            <input type="text"
                                   class="form-control"
                                   id="edit_curp"
                                   name="curp">
                        </div>
                    </div>

                    {{-- INE --}}
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="edit_ine">Actualizar INE (opcional)</label>
                            <input type="file"
                                   class="form-control-file"
                                   id="edit_ine"
                                   name="ine"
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
