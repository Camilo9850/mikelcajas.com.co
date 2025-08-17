@extends("plantilla")
@section("titulo", "$titulo")
@section('scripts')
<script>
    // Configuración DataTables
    var table;
    
    $(document).ready(function() {
        cargarGrilla();
    });
</script>
@endsection

@section("breadcrumb")
<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="/admin/home">Inicio</a></li>
    <li class="breadcrumb-item active">Clientes</li>
</ol>

<ol class="toolbar">
    <li class="btn-item">
        <a title="Nuevo Cliente" href="/admin/cliente/nuevo" class="fa fa-plus-circle" aria-hidden="true">
            <span>Nuevo</span>
        </a>
    </li>
    <li class="btn-item">
        <a title="Actualizar" href="#" class="fa fa-refresh" aria-hidden="true" onclick="cargarGrilla();">
            <span>Actualizar</span>
        </a>
    </li>
    <li class="btn-item">
        <a title="Exportar Excel" href="#" class="fa fa-file-excel-o" aria-hidden="true" onclick="exportarExcel();">
            <span>Excel</span>
        </a>
    </li>
</ol>
@endsection

@section("contenido")
<div class="panel-body">
    <div id="msg"></div>
    
    <!-- Filtros de búsqueda -->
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
                    <label><i class="fas fa-user text-danger"></i> Apellido:</label>
                    <input type="text" id="filtroApellido" class="form-control" placeholder="Buscar por apellido">
                </div>
                <div class="form-group col-lg-3">
                    <label><i class="fas fa-envelope text-danger"></i> Email:</label>
                    <input type="text" id="filtroEmail" class="form-control" placeholder="Buscar por email">
                </div>
                <div class="form-group col-lg-3">
                    <label><i class="fas fa-toggle-on text-danger"></i> Estado:</label>
                    <select id="filtroEstado" class="form-control">
                        <option value="">Todos</option>
                        <option value="activo">Activo</option>
                        <option value="inactivo">Inactivo</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <button class="btn btn-danger" onclick="aplicarFiltros();">
                        <i class="fas fa-search"></i> Buscar
                    </button>
                    <button class="btn btn-secondary ml-2" onclick="limpiarFiltros();">
                        <i class="fas fa-broom"></i> Limpiar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de resultados -->
    <div class="card">
        <div class="card-header">
            <h6><i class="fas fa-users text-danger"></i> Listado de Clientes</h6>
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
                            <th><i class="fas fa-key"></i> Clave</th>
                            <th><i class="fas fa-phone"></i> Teléfono</th>
                            <th><i class="fas fa-toggle-on"></i> Estado</th>
                            <th><i class="fas fa-calendar"></i> Fecha Registro</th>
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
<div class="modal fade" id="modalEliminar" tabindex="-1" role="dialog" aria-labelledby="modalEliminarLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEliminarLabel">
                    <i class="fas fa-trash text-danger"></i> Eliminar Cliente
                </h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <p>¿Está seguro que desea eliminar el cliente seleccionado?</p>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Advertencia:</strong> Esta acción no se puede deshacer.
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" onclick="confirmarEliminar();">
                    <i class="fas fa-trash"></i> Sí, Eliminar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    var clienteAEliminar = 0;

    function cargarGrilla() {
        if (table) {
            table.destroy();
        }
        
        table = $("#grilla").DataTable({
            "processing": true,
            "serverSide": false,
            "ajax": {
                "url": "/admin/cliente/cargarGrilla",
                "type": "GET"
            },
            "columns": [
                { "data": "idcliente" },
                { "data": "nombre" },
                { "data": "apellido" },
                { "data": "correo" },
                { "data": "clave", "defaultContent": "", "render": function(data, type, row) {
                    return data ? `<span style='font-size:10px;word-break:break-all;max-width:200px'>${data}</span>` : "";
                } },
                { "data": "telefono" },
                { 
                    "data": "estado",
                    "render": function(data, type, row) {
                        if (data == 'activo') {
                            return '<span class="badge badge-success"><i class="fas fa-check"></i> Activo</span>';
                        } else {
                            return '<span class="badge badge-danger"><i class="fas fa-times"></i> Inactivo</span>';
                        }
                    }
                },
                { 
                    "data": "fecha_registro",
                    "render": function(data, type, row) {
                        if (data) {
                            var fecha = new Date(data);
                            return fecha.toLocaleDateString('es-ES');
                        }
                        return '-';
                    }
                },
                { 
                    "data": "idcliente",
                    "render": function(data, type, row) {
                        return `
                            <div class="btn-group" role="group">
                                <a href="/admin/cliente/nuevo/${data}" class="btn btn-sm btn-primary" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button class="btn btn-sm btn-danger" onclick="eliminarCliente(${data})" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <button class="btn btn-sm btn-info" onclick="verDetalle(${data})" title="Ver Detalle">
                                    <i class="fas fa-eye"></i>
                                </button>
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
                "sInfoPostFix": "",
                "sSearch": "Buscar:",
                "sUrl": "",
                "sInfoThousands": ",",
                "sLoadingRecords": "Cargando...",
                "oPaginate": {
                    "sFirst": "Primero",
                    "sLast": "Último",
                    "sNext": "Siguiente",
                    "sPrevious": "Anterior"
                },
                "oAria": {
                    "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
                    "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                }
            },
            "pageLength": 25,
            "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Todos"]],
            "order": [[0, "desc"]],
            "responsive": true
        });
    }

    function aplicarFiltros() {
        var filtroNombre = $('#filtroNombre').val();
        var filtroApellido = $('#filtroApellido').val();
        var filtroEmail = $('#filtroEmail').val();
        var filtroEstado = $('#filtroEstado').val();

        table.column(1).search(filtroNombre);
        table.column(2).search(filtroApellido);
        table.column(3).search(filtroEmail);
        table.column(5).search(filtroEstado);
        table.draw();
    }

    function limpiarFiltros() {
        $('#filtroNombre').val('');
        $('#filtroApellido').val('');
        $('#filtroEmail').val('');
        $('#filtroEstado').val('');
        
        table.search('').columns().search('').draw();
    }

    function eliminarCliente(id) {
        clienteAEliminar = id;
        $('#modalEliminar').modal('show');
    }

    function confirmarEliminar() {
        $.ajax({
            type: "GET",
            url: "/admin/cliente/eliminar",
            data: { id: clienteAEliminar },
            async: true,
            dataType: "json",
            success: function (data) {
                if (data.err == "0") {
                    msgShow("Cliente eliminado exitosamente.", "success");
                    cargarGrilla();
                } else {
                    msgShow(data.MSG || "Error al eliminar el cliente.", "danger");
                }
                $('#modalEliminar').modal('hide');
            },
            error: function() {
                msgShow("Error al eliminar el cliente.", "danger");
                $('#modalEliminar').modal('hide');
            }
        });
    }

    function verDetalle(id) {
        window.location.href = `/admin/cliente/nuevo/${id}`;
    }

    function exportarExcel() {
        // Exportación simple con JavaScript
        var table = document.getElementById('grilla');
        var html = table.outerHTML;
        var url = 'data:application/vnd.ms-excel,' + encodeURIComponent(html);
        var downloadLink = document.createElement("a");
        downloadLink.href = url;
        downloadLink.download = "clientes.xls";
        downloadLink.click();
    }

    // Aplicar filtros al presionar Enter
    $('#filtroNombre, #filtroApellido, #filtroEmail').keypress(function(e) {
        if (e.which == 13) {
            aplicarFiltros();
        }
    });

    // Aplicar filtros al cambiar el select de estado
    $('#filtroEstado').change(function() {
        aplicarFiltros();
    });
</script>
@endsection
