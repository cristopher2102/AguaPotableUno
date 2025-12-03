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

    // ===== FILTRO ACTIVO / INACTIVO =====
    function mostrarActivos() {
        $('#tablaClientes tbody tr').each(function () {
            // Ocultamos los inactivos (tienen table-secondary en el <tr>)
            $(this).toggle(!$(this).hasClass('table-secondary'));
        });
    }

    function mostrarInactivos() {
        $('#tablaClientes tbody tr').each(function () {
            // Solo mostramos las filas marcadas como inactivas
            $(this).toggle($(this).hasClass('table-secondary'));
        });
    }

    function mostrarTodos() {
        $('#tablaClientes tbody tr').show();
    }

    $(document).ready(function () {

        // Buscadores por nombre / contrato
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

        // Limpiar modal de crear al cerrarse
        $('#modalCrear').on('hidden.bs.modal', function () {
            const form = document.getElementById('formCrearCliente');
            if (form) form.reset();

            $(this).find('.is-invalid').removeClass('is-invalid');
            $(this).find('.invalid-feedback').remove();
            $(this).find('.alert-danger').remove();
        });
        // ===== LLENAR MODAL DE ACTIVAR =====
$('.btn-activar').on('click', function () {
    let btn = $(this);
    let id = btn.data('id');
    let nombreCompleto = btn.data('nombre-completo');

    $('#activarNombre').text(nombreCompleto);

    // URL: PUT /clientes/activar/{id}
    let url = "{{ url('clientes/activar') }}/" + id;
    $('#formActivar').attr('action', url);
});

    });
</script>

{{-- Reabrir modal de crear si hay errores --}}
@if ($errors->any())
    <script>
        $(document).ready(function () {
            $('#modalCrear').modal('show');
        });
    </script>
@endif
