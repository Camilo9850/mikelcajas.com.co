@extends("plantilla")
@section("titulo", "$titulo")
@section('scripts')
<script>
    var table;
    $(document).ready(function() {
        cargarGrilla();
    });

    function cargarGrilla() {
        if (table) { table.destroy(); }
        table = $("#grilla").DataTable({
            "processing": true,
            "serverSide": false,
            "ajax": { "url": "/contacto/cargarGrilla", "type": "GET" },
            "columns": [
                { "data": "id" },
                { "data": "nombre" },
                { "data": "email" },
                { "data": "telefono" },
                { "data": "mensaje" },
                { 
                    "data": "fecha",
                    "render": function(data, type, row) {
                        if (data) {
                            var fecha = new Date(data);
                            return fecha.toLocaleDateString('es-ES');
                        }
                        return '-';
                    }
                },
                { 
                    "data": "id",
                    "render": function(data, type, row) {
                        let telefono = row.telefono ? row.telefono.replace(/[^0-9]/g, '') : '';
                        // Si el número no empieza con '57' (Colombia), puedes agregar el indicativo que corresponda, o dejar que el usuario lo ingrese completo
                        let indicativo = telefono.startsWith('57') ? '' : '+';
                        let telefonoIntl = indicativo + telefono;
                        let mensaje = encodeURIComponent('¡Hola! Gracias por contactarte con MikelCajas.\nHemos recibido tu mensaje y pronto nos comunicaremos contigo. 📦\n¡Gracias por confiar en nosotros!');
                        let urlWasa = telefono ? `https://wa.me/${telefono}?text=${mensaje}` : '#';
                        let tooltip = telefono ? `Enviar WhatsApp automatizado al contacto (${telefonoIntl})` : 'Enviar WhatsApp automatizado al contacto';
                        return `<div class="btn-group" role="group">
                            <a class="btn btn-sm btn-success" href="${urlWasa}" target="_blank" title="${tooltip}">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                            <button class="btn btn-sm btn-primary" onclick="editarMensaje(${data})" title="Editar"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-sm btn-danger" onclick="eliminarMensaje(${data})" title="Eliminar"><i class="fas fa-trash"></i></button>
                        </div>`;
                    }
                }
            ],
            "language": {
                "sProcessing": "Procesando...",
                "sLengthMenu": "Mostrar _MENU_ registros",
                "sZeroRecords": "No se encontraron resultados",
                "sEmptyTable": "Ningún dato disponible en esta tabla",
                "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
                "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
                "sSearch": "Buscar:",
                "oPaginate": { "sFirst": "Primero", "sLast": "Último", "sNext": "Siguiente", "sPrevious": "Anterior" }
            },
            "pageLength": 25,
            "order": [[0, "desc"]],
            "responsive": true
        });
    }

    function aplicarFiltros() {
        var filtroNombre = $('#filtroNombre').val();
        var filtroEmail = $('#filtroEmail').val();
        var filtroTelefono = $('#filtroTelefono').val();
        table.column(1).search(filtroNombre);
        table.column(2).search(filtroEmail);
        table.column(3).search(filtroTelefono);
        table.draw();
    }

    function limpiarFiltros() {
        $('#filtroNombre, #filtroEmail, #filtroTelefono').val('');
        table.search('').columns().search('').draw();
    }


    function eliminarMensaje(id) {
        if(confirm('¿Seguro que deseas eliminar este mensaje?')) {
            $.get('/contacto/eliminar', {id: id}, function(resp) {
                if(resp.err == "0") {
                    $('#msg').html('<div class="alert alert-success">Mensaje eliminado correctamente.</div>');
                    cargarGrilla();
                } else {
                    $('#msg').html('<div class="alert alert-danger">No se pudo eliminar el mensaje.</div>');
                }
            });
        }
    }

    function editarMensaje(id) {
        window.location.href = '/contacto/nuevo/' + id;
    }

    $('#filtroNombre, #filtroEmail, #filtroTelefono').keypress(function(e) {
        if (e.which == 13) { aplicarFiltros(); }
    });
</script>
@endsection

@section("breadcrumb")
<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="/admin/home">Inicio</a></li>
    <li class="breadcrumb-item active">Contactos</li>
</ol>
<ol class="toolbar">
    <li class="btn-item">
        <a title="Actualizar" href="#" class="fa fa-refresh" aria-hidden="true" onclick="cargarGrilla();">
            <span>Actualizar</span>
        </a>
    </li>
</ol>
@endsection

@section("contenido")
<div class="panel-body">
    <div id="msg"></div>
    <div class="card mb-3">
        <div class="card-header">
            <h6><i class="fas fa-search text-danger"></i> Filtros de Búsqueda</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="form-group col-lg-4">
                    <label><i class="fas fa-user text-danger"></i> Nombre:</label>
                    <input type="text" id="filtroNombre" class="form-control" placeholder="Buscar por nombre">
                </div>
                <div class="form-group col-lg-4">
                    <label><i class="fas fa-envelope text-danger"></i> Email:</label>
                    <input type="text" id="filtroEmail" class="form-control" placeholder="Buscar por email">
                </div>
                <div class="form-group col-lg-4">
                    <label><i class="fas fa-phone text-danger"></i> Teléfono:</label>
                    <input type="text" id="filtroTelefono" class="form-control" placeholder="Buscar por teléfono">
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <button class="btn btn-danger" onclick="aplicarFiltros();"><i class="fas fa-search"></i> Buscar</button>
                    <button class="btn btn-secondary ml-2" onclick="limpiarFiltros();"><i class="fas fa-broom"></i> Limpiar</button>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h6><i class="fas fa-users text-danger"></i> Listado de Contactos</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="grilla" class="table table-bordered table-striped table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th><i class="fas fa-hashtag"></i> ID</th>
                            <th><i class="fas fa-user"></i> Nombre</th>
                            <th><i class="fas fa-envelope"></i> Email</th>
                            <th><i class="fas fa-phone"></i> Teléfono</th>
                            <th><i class="fas fa-comment"></i> Mensaje</th>
                            <th><i class="fas fa-calendar"></i> Fecha</th>
                            <th><i class="fas fa-cogs"></i> Acciones</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
