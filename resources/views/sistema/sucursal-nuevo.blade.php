@extends("plantilla")
@section("titulo", "$titulo")
@section('scripts')
<script>
    var globalId = {{ $globalId }};
</script>
@endsection

@section("breadcrumb")
<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="/admin/home">Inicio</a></li>
    <li class="breadcrumb-item"><a href="/admin/sucursales">Sucursales</a></li>
    <li class="breadcrumb-item active">{{ $globalId > 0 ? 'Editar' : 'Nueva' }} Sucursal</li>
</ol>

<ol class="toolbar">
    <li class="btn-item">
        <a title="Nuevo" href="/admin/sucursal/nuevo" class="fa fa-plus-circle" aria-hidden="true">
            <span>Nuevo</span>
        </a>
    </li>
    <li class="btn-item">
        <a title="Guardar" href="#" class="fa fa-floppy-o" aria-hidden="true" onclick="$('#modalGuardar').modal('toggle');">
            <span>Guardar</span>
        </a>
    </li>
    @if($globalId > 0)
    <li class="btn-item">
        <a title="Eliminar" href="#" class="fa fa-trash-o" aria-hidden="true" onclick="$('#mdlEliminar').modal('toggle');">
            <span>Eliminar</span>
        </a>
    </li>
    @endif
    <li class="btn-item">
        <a title="Salir" href="#" class="fa fa-arrow-circle-o-left" aria-hidden="true" onclick="$('#modalSalir').modal('toggle');">
            <span>Salir</span>
        </a>
    </li>
</ol>
@endsection

@section("contenido")
<div class="panel-body">
    <div id="msg"></div>
    
    <form id="form1" method="POST">
        @csrf
        <div class="card">
            <div class="card-header">
                <h6><i class="fas fa-building text-danger"></i> {{ $globalId > 0 ? 'Editar' : 'Nueva' }} Sucursal</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Nombre -->
                    <div class="form-group col-lg-6">
                        <label><i class="fas fa-building text-danger"></i> Nombre: <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="txtNombre" 
                               name="txtNombre" 
                               value="{{ $entidad->nombre ?? '' }}" 
                               placeholder="Ingrese el nombre de la sucursal"
                               maxlength="100">
                    </div>
                    
                    <!-- Ciudad -->
                    <div class="form-group col-lg-6">
                        <label><i class="fas fa-map-marker-alt text-danger"></i> Ciudad: <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="txtCiudad" 
                               name="txtCiudad" 
                               value="{{ $entidad->ciudad ?? '' }}" 
                               placeholder="Ingrese la ciudad"
                               maxlength="100">
                    </div>
                    
                    <!-- Dirección -->
                    <div class="form-group col-lg-12">
                        <label><i class="fas fa-map-pin text-danger"></i> Dirección: <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="txtDireccion" 
                               name="txtDireccion" 
                               value="{{ $entidad->direccion ?? '' }}" 
                               placeholder="Ingrese la dirección completa"
                               maxlength="255">
                    </div>
                    
                    <!-- Teléfono -->
                    <div class="form-group col-lg-6">
                        <label><i class="fas fa-phone text-danger"></i> Teléfono:</label>
                        <input type="text" 
                               class="form-control" 
                               id="txtTelefono" 
                               name="txtTelefono" 
                               value="{{ $entidad->telefono ?? '' }}" 
                               placeholder="Ingrese el teléfono"
                               maxlength="20">
                    </div>
                    
                    <!-- Email -->
                    <div class="form-group col-lg-6">
                        <label><i class="fas fa-envelope text-danger"></i> Email:</label>
                        <input type="email" 
                               class="form-control" 
                               id="txtEmail" 
                               name="txtEmail" 
                               value="{{ $entidad->email ?? '' }}" 
                               placeholder="Ingrese el email"
                               maxlength="100">
                    </div>
                    
                    <!-- Estado -->
                    <div class="form-group col-lg-6">
                        <label><i class="fas fa-info-circle text-danger"></i> Estado: <span class="text-danger">*</span></label>
                        <select class="form-control" id="lstEstado" name="lstEstado">
                            <option value="activa" {{ (isset($entidad->estado) && strtolower($entidad->estado) == 'activa') ? 'selected' : '' }}>Activa</option>
                            <option value="inactiva" {{ (isset($entidad->estado) && strtolower($entidad->estado) == 'inactiva') ? 'selected' : '' }}>Inactiva</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Modal Guardar -->
<div class="modal fade" id="modalGuardar" tabindex="-1" role="dialog" aria-labelledby="modalGuardarLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalGuardarLabel"><i class="fas fa-save text-success"></i> Confirmar Guardado</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">¿Estás seguro que deseas guardar los cambios?</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" onclick="guardar();">Sí, Guardar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Salir -->
<div class="modal fade" id="modalSalir" tabindex="-1" role="dialog" aria-labelledby="modalSalirLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalSalirLabel"><i class="fas fa-sign-out-alt text-warning"></i> Confirmar Salida</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">¿Estás seguro que deseas salir? Los cambios no guardados se perderán.</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-warning" onclick="fsalir();">Sí, Salir</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Eliminar -->
<div class="modal fade" id="mdlEliminar" tabindex="-1" role="dialog" aria-labelledby="mdlEliminarLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mdlEliminarLabel"><i class="fas fa-ban text-danger"></i> Confirmar Desactivación</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">¿Estás seguro que deseas desactivar esta sucursal? Esta acción puede afectar otras operaciones.</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">No</button>
                <button type="button" class="btn btn-danger" onclick="eliminar();">Sí, Desactivar</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Validación del formulario
        $("#form1").validate({
            rules: {
                txtNombre: {
                    required: true,
                    minlength: 3
                },
                txtCiudad: {
                    required: true,
                    minlength: 2
                },
                txtDireccion: {
                    required: true,
                    minlength: 5
                },
                txtTelefono: {
                    minlength: 7
                },
                txtEmail: {
                    email: true
                },
                lstEstado: {
                    required: true
                }
            },
            messages: {
                txtNombre: {
                    required: "El nombre de la sucursal es obligatorio",
                    minlength: "El nombre debe tener al menos 3 caracteres"
                },
                txtCiudad: {
                    required: "La ciudad es obligatoria",
                    minlength: "La ciudad debe tener al menos 2 caracteres"
                },
                txtDireccion: {
                    required: "La dirección es obligatoria",
                    minlength: "La dirección debe tener al menos 5 caracteres"
                },
                txtTelefono: {
                    minlength: "El teléfono debe tener al menos 7 caracteres"
                },
                txtEmail: {
                    email: "Ingrese un email válido"
                },
                lstEstado: {
                    required: "Debe seleccionar el estado"
                }
            }
        });
    });

    function guardar() {
        if ($("#form1").valid()) {
            $('#modalGuardar').modal('hide');
            
            var formData = new FormData(document.getElementById('form1'));
            
            $.ajax({
                type: "POST",
                url: globalId > 0 ? `/admin/sucursal/nuevo/${globalId}` : "/admin/sucursal/nuevo",
                data: formData,
                processData: false,
                contentType: false,
                async: true,
                beforeSend: function() {
                    // Mostrar indicador de carga
                    msgShow("Guardando sucursal...", "info");
                },
                success: function (data) {
                    if (data.ESTADO == "success") {
                        msgShow(data.MSG, "success");
                        if (globalId == 0) {
                            setTimeout(function() {
                                location.href = "/admin/sucursales";
                            }, 2000);
                        }
                    } else {
                        msgShow(data.MSG || "Error desconocido", "danger");
                    }
                },
                error: function(xhr, status, error) {
                    try {
                        var errorData = JSON.parse(xhr.responseText);
                        msgShow("Error: " + (errorData.message || errorData.MSG || "Error al procesar la solicitud"), "danger");
                    } catch(e) {
                        msgShow("Error al procesar la solicitud. Código: " + xhr.status, "danger");
                    }
                }
            });
        } else {
            $('#modalGuardar').modal('hide');
            msgShow("Corrija los errores e intente nuevamente.", "danger");
            return false;
        }
    }

    function fsalir() {
        location.href = "/admin/sucursales";
    }
    
    function eliminar() {
        if (globalId > 0) {
            $('#mdlEliminar').modal('hide');
            
            $.ajax({
                type: "POST",
                url: "/admin/sucursal/eliminar",
                data: { 
                    id: globalId,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                async: true,
                dataType: "json",
                success: function (data) {
                    if (data.err == "0") {
                        msgShow("Sucursal desactivada exitosamente.", "success");
                        setTimeout(function() {
                            location.href = "/admin/sucursales";
                        }, 2000);
                    } else {
                        msgShow(data.MSG || "Error al desactivar la sucursal.", "danger");
                    }
                },
                error: function(xhr, status, error) {
                    console.log("Error AJAX:", xhr.responseText);
                    msgShow("Error al desactivar la sucursal: " + error, "danger");
                }
            });
        } else {
            msgShow("No se puede desactivar una sucursal que no ha sido guardada.", "warning");
            $('#mdlEliminar').modal('hide');
        }
    }
</script>
@endsection
