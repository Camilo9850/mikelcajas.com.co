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
    <li class="breadcrumb-item active">Sucursales</li>
</ol>

<ol class="toolbar">
    <li class="btn-item">
        <a title="Nueva Sucursal" href="/admin/sucursal/nuevo" class="fa fa-plus-circle" aria-hidden="true">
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
                    <label><i class="fas fa-building text-danger"></i> Nombre:</label>
                    <input type="text" id="filtroNombre" class="form-control" placeholder="Buscar por nombre">
                </div>
                <div class="form-group col-lg-3">
                    <label><i class="fas fa-map-marker-alt text-danger"></i> Ciudad:</label>
                    <input type="text" id="filtroCiudad" class="form-control" placeholder="Buscar por ciudad">
                </div>
                <div class="form-group col-lg-3">
                    <label><i class="fas fa-info-circle text-danger"></i> Estado:</label>
                    <select id="filtroEstado" class="form-control">
                        <option value="">Todos los estados</option>
                        <option value="activa">Activa</option>
                        <option value="inactiva">Inactiva</option>
                    </select>
                </div>
                <div class="form-group col-lg-3 d-flex align-items-end">
                    <button type="button" class="btn btn-danger mr-2" onclick="aplicarFiltros();">
                        <i class="fas fa-search"></i> Buscar
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="limpiarFiltros();">
                        <i class="fas fa-eraser"></i> Limpiar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de resultados -->
    <div class="card">
        <div class="card-header">
            <h6><i class="fas fa-list text-danger"></i> Listado de Sucursales</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="dataTable" class="table table-bordered table-striped table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th width="8%">ID</th>
                            <th width="20%">Nombre</th>
                            <th width="25%">Dirección</th>
                            <th width="12%">Teléfono</th>
                            <th width="15%">Ciudad</th>
                            <th width="10%">Estado</th>
                            <th width="10%">Acciones</th>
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
                    <i class="fas fa-trash text-danger"></i> Confirmar Eliminación
                </h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">¿Estás seguro que deseas desactivar esta sucursal?</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" onclick="confirmarEliminar();">
                    <i class="fas fa-ban"></i> Sí, Desactivar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    var sucursalAEliminar = 0;

    function cargarGrilla() {
        if (table) {
            table.destroy();
        }
        
        table = $('#dataTable').DataTable({
            processing: true,
            serverSide: false,
            searching: false,
            ajax: {
                url: "/admin/sucursal/cargarGrilla",
                type: "GET",
                data: function(d) {
                    d.nombre = $('#filtroNombre').val();
                    d.ciudad = $('#filtroCiudad').val();
                    d.estado = $('#filtroEstado').val();
                }
            },
            order: [[0, "desc"]],
            columns: [
                { 
                    data: 'idsucursal',
                    className: 'text-center'
                },
                { 
                    data: 'nombre',
                    render: function(data, type, row) {
                        return `<strong>${data}</strong>`;
                    }
                },
                { 
                    data: 'direccion'
                },
                { 
                    data: 'telefono',
                    className: 'text-center',
                    render: function(data, type, row) {
                        return data ? `<i class="fas fa-phone text-success"></i> ${data}` : '<span class="text-muted">Sin teléfono</span>';
                    }
                },
                { 
                    data: 'ciudad',
                    className: 'text-center'
                },
                { 
                    data: 'estado',
                    className: 'text-center',
                    render: function(data, type, row) {
                        if (typeof data === 'string' && data.toLowerCase() === 'activa') {
                            return '<span class="badge badge-success"><i class="fas fa-check"></i> Activa</span>';
                        } else {
                            return '<span class="badge badge-secondary"><i class="fas fa-ban"></i> Inactiva</span>';
                        }
                    }
                },
                {
                    data: 'idsucursal',
                    orderable: false,
                    className: 'text-center',
                    render: function(data, type, row) {
                        return `
                            <div class="btn-group" role="group">
                                <button class="btn btn-sm btn-primary" onclick="verDetalle(${data})" title="Ver/Editar">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="eliminarSucursal(${data})" title="Desactivar">
                                    <i class="fas fa-ban"></i>
                                </button>
                            </div>
                        `;
                    }
                }
            ],
            language: {
                url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Spanish.json"
            },
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'excel',
                    text: '<i class="fas fa-file-excel"></i> Excel',
                    className: 'btn btn-success btn-sm'
                },
                {
                    extend: 'pdf',
                    text: '<i class="fas fa-file-pdf"></i> PDF',
                    className: 'btn btn-danger btn-sm'
                }
            ]
        });
    }

    function aplicarFiltros() {
        cargarGrilla();
    }

    function limpiarFiltros() {
        $('#filtroNombre').val('');
        $('#filtroCiudad').val('');
        $('#filtroEstado').val('');
        
        table.search('').columns().search('').draw();
    }

    function eliminarSucursal(id) {
        sucursalAEliminar = id;
        $('#modalEliminar').modal('show');
    }

    function confirmarEliminar() {
        $.ajax({
            type: "POST",
            url: "/admin/sucursal/eliminar",
            data: { 
                id: sucursalAEliminar,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            async: true,
            dataType: "json",
            success: function (data) {
                if (data.err == "0") {
                    msgShow("Sucursal desactivada exitosamente.", "success");
                    cargarGrilla();
                } else {
                    msgShow(data.MSG || "Error al desactivar la sucursal.", "danger");
                }
                $('#modalEliminar').modal('hide');
            },
            error: function(xhr, status, error) {
                console.log("Error AJAX:", xhr.responseText);
                msgShow("Error al desactivar la sucursal: " + error, "danger");
                $('#modalEliminar').modal('hide');
            }
        });
    }

    function verDetalle(id) {
        window.location.href = `/admin/sucursal/nuevo/${id}`;
    }

    function exportarExcel() {
        table.button('.buttons-excel').trigger();
    }
</script>
@endsection
