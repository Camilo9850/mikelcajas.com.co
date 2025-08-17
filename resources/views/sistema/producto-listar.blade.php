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
    <li class="breadcrumb-item active">Productos</li>
</ol>

<ol class="toolbar">
    <li class="btn-item">
        <a title="Nuevo Producto" href="/admin/producto/nuevo" class="fa fa-plus-circle" aria-hidden="true">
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
                <div class="form-group col-lg-2">
                    <label><i class="fas fa-box text-danger"></i> Nombre:</label>
                    <input type="text" id="filtroNombre" class="form-control" placeholder="Buscar por nombre">
                </div>
                <div class="form-group col-lg-2">
                    <label><i class="fas fa-list text-danger"></i> Categoría:</label>
                    <input type="text" id="filtroCategoria" class="form-control" placeholder="Buscar por categoría">
                </div>
                <div class="form-group col-lg-2">
                    <label><i class="fas fa-dollar-sign text-danger"></i> Precio:</label>
                    <input type="text" id="filtroPrecio" class="form-control" placeholder="Buscar por precio">
                </div>
                <div class="form-group col-lg-2">
                    <label><i class="fas fa-sort-numeric-up text-danger"></i> Cantidad:</label>
                    <input type="number" id="filtroCantidad" class="form-control" placeholder="Buscar por cantidad" min="0">
                </div>
                <div class="form-group col-lg-2">
                    <label><i class="fas fa-toggle-on text-danger"></i> Estado:</label>
                    <select id="filtroActivo" class="form-control">
                        <option value="">Todos</option>
                        <option value="1">Activo</option>
                        <option value="0">Inactivo</option>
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
            <h6><i class="fas fa-boxes text-danger"></i> Listado de Productos</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="grilla" class="table table-bordered table-striped table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th><i class="fas fa-hashtag"></i> ID</th>
                            <th><i class="fas fa-image"></i> Imagen</th>
                            <th><i class="fas fa-box"></i> Nombre</th>
                            <th><i class="fas fa-list"></i> Categoría</th>
                            <th><i class="fas fa-dollar-sign"></i> Precio</th>
                            <th><i class="fas fa-sort-numeric-up"></i> Cantidad</th>
                            <th><i class="fas fa-align-left"></i> Descripción</th>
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
<div class="modal fade" id="modalEliminar" tabindex="-1" role="dialog" aria-labelledby="modalEliminarLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEliminarLabel">
                    <i class="fas fa-trash text-danger"></i> Eliminar Producto
                </h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <p>¿Está seguro que desea eliminar el producto seleccionado?</p>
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
    var productoAEliminar = 0;

    function cargarGrilla() {
        if (table) {
            table.destroy();
        }
        
        table = $("#grilla").DataTable({
            "processing": true,
            "serverSide": false,
            "ajax": {
                "url": "/admin/producto/cargarGrilla",
                "type": "GET"
            },
            "columns": [
                { "data": "idproducto" },
                { 
                    "data": "imagen",
                    "render": function(data, type, row) {
                        if (data && data != '') {
                            return `<img src="/files/${data}" alt="Producto" style="width: 50px; height: 50px; object-fit: cover;" class="img-thumbnail">`;
                        } else {
                            return '<span class="badge badge-secondary"><i class="fas fa-image"></i> Sin imagen</span>';
                        }
                    }
                },
                { "data": "nombre" },
                { "data": "nombre_categoria" },
                { 
                    "data": "precio",
                    "render": function(data, type, row) {
                        let precio = parseFloat(data).toFixed(2);
                        return '$' + precio.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    }
                },
                { 
                    "data": "cantidad",
                    "render": function(data, type, row) {
                        let cantidad = Number(data).toLocaleString('es-ES');
                        return `<span class='badge badge-info'>${cantidad}</span>`;
                    }
                },
                { 
                    "data": "descripcion",
                    "render": function(data, type, row) {
                        if (data && data.length > 50) {
                            return data.substring(0, 50) + '...';
                        }
                        return data || '-';
                    }
                },
                { 
                    "data": "activo",
                    "render": function(data, type, row) {
                        if (data == '1') {
                            return '<span class="badge badge-success"><i class="fas fa-check"></i> Activo</span>';
                        } else {
                            return '<span class="badge badge-danger"><i class="fas fa-times"></i> Inactivo</span>';
                        }
                    }
                },
                { 
                    "data": "idproducto",
                    "render": function(data, type, row) {
                        return `
                            <div class="btn-group" role="group">
                                <a href="/admin/producto/nuevo/${data}" class="btn btn-sm btn-primary" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button class="btn btn-sm btn-danger" onclick="eliminarProducto(${data})" title="Eliminar">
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
        var filtroCategoria = $('#filtroCategoria').val();
        var filtroPrecio = $('#filtroPrecio').val();
        var filtroActivo = $('#filtroActivo').val();

        table.column(2).search(filtroNombre);
        table.column(3).search(filtroCategoria);
        table.column(4).search(filtroPrecio);
        table.column(6).search(filtroActivo);
        table.draw();
    }

    function limpiarFiltros() {
        $('#filtroNombre').val('');
        $('#filtroCategoria').val('');
        $('#filtroPrecio').val('');
        $('#filtroActivo').val('');
        
        table.search('').columns().search('').draw();
    }

    function eliminarProducto(id) {
        productoAEliminar = id;
        $('#modalEliminar').modal('show');
    }

    function confirmarEliminar() {
        $.ajax({
            type: "GET",
            url: "/admin/producto/eliminar",
            data: { id: productoAEliminar },
            async: true,
            dataType: "json",
            success: function (data) {
                if (data.err == "0") {
                    msgShow("Producto eliminado exitosamente.", "success");
                    cargarGrilla();
                } else {
                    msgShow(data.MSG || "Error al eliminar el producto.", "danger");
                }
                $('#modalEliminar').modal('hide');
            },
            error: function() {
                msgShow("Error al eliminar el producto.", "danger");
                $('#modalEliminar').modal('hide');
            }
        });
    }

    function verDetalle(id) {
        window.location.href = `/admin/producto/nuevo/${id}`;
    }

    function exportarExcel() {
        // Exportación simple con JavaScript
        var table = document.getElementById('grilla');
        var html = table.outerHTML;
        var url = 'data:application/vnd.ms-excel,' + encodeURIComponent(html);
        var downloadLink = document.createElement("a");
        downloadLink.href = url;
        downloadLink.download = "productos.xls";
        downloadLink.click();
    }

    // Aplicar filtros al presionar Enter
    $('#filtroNombre, #filtroCategoria, #filtroPrecio').keypress(function(e) {
        if (e.which == 13) {
            aplicarFiltros();
        }
    });

    // Aplicar filtros al cambiar el select de activo
    $('#filtroActivo').change(function() {
        aplicarFiltros();
    });
</script>
@endsection
