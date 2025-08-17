@extends("plantilla")
@section("titulo", "$titulo")
@section('scripts')
<script>
    var table;
    $(document).ready(function() {
        cargarGrilla();
    });
</script>
@endsection

@section("breadcrumb")
<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="/admin/home">Inicio</a></li>
    <li class="breadcrumb-item active">Postulaciones</li>
</ol>

<ol class="toolbar">
    <li class="btn-item">
        <a title="Nueva Postulación" href="/admin/postulacion/nuevo" class="fa fa-plus-circle" aria-hidden="true">
            <span>Nuevo</span>
        </a>
    </li>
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
                <div class="form-group col-lg-3">
                    <label><i class="fas fa-user text-danger"></i> Nombre:</label>
                    <input type="text" id="filtroNombre" class="form-control" placeholder="Buscar por nombre">
                </div>
                <div class="form-group col-lg-3">
                    <label><i class="fas fa-envelope text-danger"></i> Email:</label>
                    <input type="text" id="filtroEmail" class="form-control" placeholder="Buscar por email">
                </div>
                <div class="form-group col-lg-3">
                    <label><i class="fas fa-briefcase text-danger"></i> Puesto:</label>
                    <input type="text" id="filtroPuesto" class="form-control" placeholder="Buscar por puesto">
                </div>
                <div class="form-group col-lg-3">
                    <label><i class="fas fa-toggle-on text-danger"></i> Estado:</label>
                    <select id="filtroEstado" class="form-control">
                        <option value="">Todos</option>
                        <option value="pendiente">Pendiente</option>
                        <option value="revisando">Revisando</option>
                        <option value="entrevista">Entrevista</option>
                        <option value="aprobada">Aprobada</option>
                        <option value="rechazada">Rechazada</option>
                    </select>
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
            <h6><i class="fas fa-users text-danger"></i> Listado de Postulaciones</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="grilla" class="table table-bordered table-striped table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th><i class="fas fa-hashtag"></i> ID</th>
                            <th><i class="fas fa-user"></i> Nombre</th>
                            <th><i class="fas fa-user"></i> Apellido</th>
                            <th><i class="fas fa-envelope"></i> Email</th>
                            <th><i class="fas fa-phone"></i> WhatsApp</th>
                            <th><i class="fas fa-briefcase"></i> Puesto</th>
                            <th><i class="fas fa-calendar"></i> Fecha</th>
                            <th><i class="fas fa-toggle-on"></i> Estado</th>
                            <th><i class="fas fa-cogs"></i> Acciones</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Eliminar -->
<div class="modal fade" id="modalEliminar" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-trash text-danger"></i> Rechazar Postulación</h5>
                <button class="close" type="button" data-dismiss="modal"><span>×</span></button>
            </div>
            <div class="modal-body">
                <p>¿Está seguro que desea rechazar esta postulación?</p>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Advertencia:</strong> Esta acción cambiará el estado a "rechazada".
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" onclick="confirmarEliminar();">
                    <i class="fas fa-times"></i> Sí, Rechazar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    var postulacionAEliminar = 0;

    function cargarGrilla() {
        if (table) { table.destroy(); }
        
        table = $("#grilla").DataTable({
            "processing": true,
            "serverSide": false,
            "ajax": { "url": "/admin/postulacion/cargarGrilla", "type": "GET" },
            "columns": [
                { "data": "idpostulacion" },
                { "data": "nombre" },
                { "data": "apellido" },
                { "data": "correo" },
                { "data": "whatsapp" },
                { "data": "puesto_solicitado", "defaultContent": "-" },
                { 
                    "data": "fecha_postulacion",
                    "render": function(data, type, row) {
                        if (data) {
                            var fecha = new Date(data);
                            return fecha.toLocaleDateString('es-ES');
                        }
                        return '-';
                    }
                },
                { 
                    "data": "estado",
                    "render": function(data, type, row) {
                        var badges = {
                            'pendiente': '<span class="badge badge-warning"><i class="fas fa-clock"></i> Pendiente</span>',
                            'revisando': '<span class="badge badge-info"><i class="fas fa-eye"></i> Revisando</span>',
                            'entrevista': '<span class="badge badge-primary"><i class="fas fa-comments"></i> Entrevista</span>',
                            'aprobada': '<span class="badge badge-success"><i class="fas fa-check"></i> Aprobada</span>',
                            'rechazada': '<span class="badge badge-danger"><i class="fas fa-times"></i> Rechazada</span>'
                        };
                        return badges[data] || '<span class="badge badge-secondary">' + data + '</span>';
                    }
                },
                { 
                    "data": "idpostulacion",
                    "render": function(data, type, row) {
                        var cvLink = row.linkCv ? `<a href="/files/cv/${row.linkCv}" target="_blank" class="btn btn-sm btn-success" title="Ver CV"><i class="fas fa-file-pdf"></i></a>` : '';
                        return `
                            <div class="btn-group" role="group">
                                <a href="/admin/postulacion/nuevo/${data}" class="btn btn-sm btn-primary" title="Editar"><i class="fas fa-edit"></i></a>
                                <button class="btn btn-sm btn-danger" onclick="eliminarPostulacion(${data})" title="Rechazar"><i class="fas fa-times"></i></button>
                                ${cvLink}
                            </div>
                        `;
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
        var filtroPuesto = $('#filtroPuesto').val();
        var filtroEstado = $('#filtroEstado').val();

        table.column(1).search(filtroNombre);
        table.column(3).search(filtroEmail);
        table.column(5).search(filtroPuesto);
        table.column(7).search(filtroEstado);
        table.draw();
    }

    function limpiarFiltros() {
        $('#filtroNombre, #filtroEmail, #filtroPuesto').val('');
        $('#filtroEstado').val('');
        table.search('').columns().search('').draw();
    }

    function eliminarPostulacion(id) {
        postulacionAEliminar = id;
        $('#modalEliminar').modal('show');
    }

    function confirmarEliminar() {
        $.ajax({
            type: "GET",
            url: "/admin/postulacion/eliminar",
            data: { id: postulacionAEliminar },
            dataType: "json",
            success: function (data) {
                if (data.err == "0") {
                    msgShow("Postulación rechazada exitosamente.", "success");
                    cargarGrilla();
                } else {
                    msgShow(data.MSG || "Error al rechazar la postulación.", "danger");
                }
                $('#modalEliminar').modal('hide');
            },
            error: function() {
                msgShow("Error al rechazar la postulación.", "danger");
                $('#modalEliminar').modal('hide');
            }
        });
    }

    $('#filtroNombre, #filtroEmail, #filtroPuesto').keypress(function(e) {
        if (e.which == 13) { aplicarFiltros(); }
    });

    $('#filtroEstado').change(function() { aplicarFiltros(); });
</script>
@endsection
