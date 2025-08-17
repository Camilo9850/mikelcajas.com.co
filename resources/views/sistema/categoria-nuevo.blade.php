@extends("plantilla")
@section("titulo", "$titulo")
@section('scripts')
<script>
    $(document).ready(function() {
        // Validaciones del formulario
        $("#btnGuardar").click(function(e) {
            e.preventDefault();
            
            // Limpiar mensajes de error previos
            $('.invalid-feedback').hide();
            $('.form-control').removeClass('is-invalid');
            
            let isValid = true;
            
            // Validar nombre
            if (!$("#txtNombre").val().trim()) {
                $("#txtNombre").addClass('is-invalid');
                $("#txtNombre").next('.invalid-feedback').show();
                isValid = false;
            }
            
            if (isValid) {
                guardar();
            }
        });
        
        // Limpiar validación al escribir
        $(".form-control").on('input', function() {
            $(this).removeClass('is-invalid');
            $(this).next('.invalid-feedback').hide();
        });
    });
</script>
@endsection

@section("breadcrumb")
<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="/admin/home">Inicio</a></li>
    <li class="breadcrumb-item"><a href="/admin/categoria">Categorías</a></li>
    <li class="breadcrumb-item active">{{ $accion == 'nuevo' ? 'Nueva Categoría' : 'Editar Categoría' }}</li>
</ol>

<ol class="toolbar">
    <li class="btn-item">
        <a title="Volver al Listado" href="/admin/categoria" class="fa fa-arrow-left" aria-hidden="true">
            <span>Volver</span>
        </a>
    </li>
    <li class="btn-item">
        <a title="Guardar" href="#" class="fa fa-save" aria-hidden="true" id="btnGuardar">
            <span>Guardar</span>
        </a>
    </li>
    <li class="btn-item">
        <a title="Nuevo" href="/admin/categoria/nuevo" class="fa fa-plus-circle" aria-hidden="true">
            <span>Nuevo</span>
        </a>
    </li>
    @if($accion == 'editar' && isset($categoria->idcategoria))
    <li class="btn-item">
        <a title="Eliminar" href="#" class="fa fa-ban text-danger" aria-hidden="true" onclick="eliminarCategoria({{ $categoria->idcategoria }})">
            <span>Eliminar</span>
        </a>
    </li>
    @endif
</ol>
@endsection

@section("contenido")
<div class="panel-body">
    <div id="msg"></div>
    
    <form id="frmCategoria" method="POST">
        @csrf
        <input type="hidden" id="id" name="id" value="{{ isset($categoria->idcategoria) ? $categoria->idcategoria : '0' }}">
        
        <div class="card">
            <div class="card-header">
                <h6><i class="fas fa-tag text-danger"></i> {{ $accion == 'nuevo' ? 'Nueva Categoría' : 'Editar Categoría' }}</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="form-group col-lg-6">
                        <label for="txtNombre">
                            <i class="fas fa-tag text-danger"></i> Nombre <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control" 
                               id="txtNombre" 
                               name="txtNombre" 
                               value="{{ isset($categoria->nombre) ? $categoria->nombre : '' }}"
                               placeholder="Ingrese el nombre de la categoría"
                               maxlength="100"
                               required>
                        <div class="invalid-feedback">
                            El nombre es obligatorio
                        </div>
                    </div>
                    
                    <div class="form-group col-lg-6">
                        <label for="lstActivo">
                            <i class="fas fa-info-circle text-danger"></i> Estado
                        </label>
                        <select class="form-control" id="lstActivo" name="lstActivo">
                            <option value="1" {{ (isset($categoria->activo) && $categoria->activo == '1') ? 'selected' : '' }}>Activa</option>
                            <option value="0" {{ (isset($categoria->activo) && $categoria->activo == '0') ? 'selected' : '' }}>Inactiva</option>
                        </select>
                    </div>
                </div>
                
                <div class="row">
                    <div class="form-group col-lg-12">
                        <label for="txtDescripcion">
                            <i class="fas fa-align-left text-danger"></i> Descripción
                        </label>
                        <textarea class="form-control" 
                                  id="txtDescripcion" 
                                  name="txtDescripcion" 
                                  rows="4"
                                  placeholder="Ingrese una descripción para la categoría (opcional)"
                                  maxlength="255">{{ isset($categoria->descripcion) ? $categoria->descripcion : '' }}</textarea>
                        <small class="form-text text-muted">Máximo 255 caracteres</small>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function guardar() {
        var formData = new FormData(document.getElementById('frmCategoria'));
        
        // Mostrar loader
        $('#btnGuardar').prop('disabled', true);
        $('#btnGuardar').html('<i class="fas fa-spinner fa-spin"></i> Guardando...');
        
        $.ajax({
            type: "POST",
            url: window.location.href,
            data: formData,
            processData: false,
            contentType: false,
            async: true,
            dataType: "json",
            success: function (data) {
                if (data.err == "0") {
                    msgShow(data.MSG, "success");
                    
                    // Si es una nueva categoría, limpiar el formulario
                    if ($("#id").val() == "0") {
                        $("#frmCategoria")[0].reset();
                        $("#id").val("0");
                    }
                    
                    // Opcional: redirigir al listado después de guardar
                    setTimeout(function() {
                        window.location.href = "/admin/categoria";
                    }, 2000);
                    
                } else {
                    msgShow(data.MSG, "danger");
                }
            },
            error: function(xhr, status, error) {
                console.log("Error AJAX:", xhr.responseText);
                msgShow("Error al guardar la categoría: " + error, "danger");
            },
            complete: function() {
                // Restaurar botón
                $('#btnGuardar').prop('disabled', false);
                $('#btnGuardar').html('<i class="fas fa-save"></i> Guardar');
            }
        });
    }

    // Función para eliminar categoría
    function eliminarCategoria(id) {
        $('#modalEliminar').modal('show');
        $('#categoriaAEliminar').val(id);
    }

    function confirmarEliminar() {
        var id = $('#categoriaAEliminar').val();
        
        $.ajax({
            type: "POST",
            url: "/admin/categoria/eliminar",
            data: { 
                id: id,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            async: true,
            dataType: "json",
            success: function (data) {
                if (data.err == "0") {
                    msgShow("Categoría eliminada exitosamente.", "success");
                    setTimeout(function() {
                        window.location.href = "/admin/categoria";
                    }, 2000);
                } else {
                    msgShow(data.MSG || "Error al eliminar la categoría.", "danger");
                }
                $('#modalEliminar').modal('hide');
            },
            error: function(xhr, status, error) {
                console.log("Error AJAX:", xhr.responseText);
                msgShow("Error al eliminar la categoría: " + error, "danger");
                $('#modalEliminar').modal('hide');
            }
        });
    }
</script>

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
            <div class="modal-body">¿Estás seguro que deseas eliminar esta categoría?</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" onclick="confirmarEliminar();">
                    <i class="fas fa-trash"></i> Sí, Eliminar
                </button>
            </div>
        </div>
    </div>
</div>

<input type="hidden" id="categoriaAEliminar" value="">

@endsection
