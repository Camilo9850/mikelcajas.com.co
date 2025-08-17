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
    <li class="breadcrumb-item"><a href="/admin/postulaciones">Postulaciones</a></li>
    <li class="breadcrumb-item active">{{ $globalId > 0 ? 'Editar' : 'Nueva' }} Postulación</li>
</ol>

<ol class="toolbar">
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
    
    <form id="form1" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card">
            <div class="card-header">
                <h6><i class="fas fa-user-tie text-danger"></i> {{ $globalId > 0 ? 'Editar' : 'Nueva' }} Postulación</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Nombre -->
                    <div class="form-group col-lg-6">
                        <label><i class="fas fa-user text-danger"></i> Nombre: <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="txtNombre" 
                               name="txtNombre" 
                               value="{{ $entidad->nombre ?? '' }}" 
                               placeholder="Ingrese el nombre completo"
                               maxlength="150">
                    </div>
                    
                    <!-- Apellido -->
                    <div class="form-group col-lg-6">
                        <label><i class="fas fa-user text-danger"></i> Apellido: <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="txtApellido" 
                               name="txtApellido" 
                               value="{{ $entidad->apellido ?? '' }}" 
                               placeholder="Ingrese el apellido"
                               maxlength="150">
                    </div>
                    
                    <!-- WhatsApp -->
                    <div class="form-group col-lg-6">
                        <label><i class="fab fa-whatsapp text-danger"></i> WhatsApp: <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="txtWhatsapp" 
                               name="txtWhatsapp" 
                               value="{{ $entidad->whatsapp ?? '' }}" 
                               placeholder="Ingrese el número de WhatsApp"
                               maxlength="20">
                    </div>
                    
                    <!-- Correo -->
                    <div class="form-group col-lg-6">
                        <label><i class="fas fa-envelope text-danger"></i> Correo: <span class="text-danger">*</span></label>
                        <input type="email" 
                               class="form-control" 
                               id="txtCorreo" 
                               name="txtCorreo" 
                               value="{{ $entidad->correo ?? '' }}" 
                               placeholder="Ingrese el correo electrónico"
                               maxlength="150">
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
                    
                    <!-- Puesto Solicitado -->
                    <div class="form-group col-lg-6">
                        <label><i class="fas fa-briefcase text-danger"></i> Puesto Solicitado: <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="txtPuestoSolicitado" 
                               name="txtPuestoSolicitado" 
                               value="{{ $entidad->puesto_solicitado ?? '' }}" 
                               placeholder="Ingrese el puesto solicitado"
                               maxlength="100">
                    </div>
                    
                    <!-- CV Actual -->
                    @if($globalId > 0 && !empty($entidad->curriculum))
                    <div class="form-group col-lg-6">
                        <label><i class="fas fa-file-pdf text-danger"></i> CV Actual:</label>
                        <div class="input-group">
                            <input type="text" class="form-control" value="{{ $entidad->curriculum }}" readonly>
                            <div class="input-group-append">
                                <a href="{{ asset('files/' . $entidad->curriculum) }}" target="_blank" class="btn btn-outline-primary">
                                    <i class="fas fa-eye"></i> Ver
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Subir Nuevo CV -->
                    <div class="form-group col-lg-6">
                        <label><i class="fas fa-upload text-danger"></i> {{ $globalId > 0 ? 'Cambiar' : 'Subir' }} CV:</label>
                        <input type="file" 
                               class="form-control-file" 
                               id="fileCurriculum" 
                               name="fileCurriculum" 
                               accept=".pdf,.doc,.docx">
                        <small class="form-text text-muted">Formatos permitidos: PDF, DOC, DOCX. Máximo 5MB.</small>
                    </div>
                    
                    <!-- Estado -->
                    <div class="form-group col-lg-6">
                        <label><i class="fas fa-info-circle text-danger"></i> Estado: <span class="text-danger">*</span></label>
                        <select class="form-control" id="lstEstado" name="lstEstado">
                            <option value="pendiente" {{ (isset($entidad->estado) && $entidad->estado == 'pendiente') ? 'selected' : '' }}>Pendiente</option>
                            <option value="en_revision" {{ (isset($entidad->estado) && $entidad->estado == 'en_revision') ? 'selected' : '' }}>En Revisión</option>
                            <option value="entrevista" {{ (isset($entidad->estado) && $entidad->estado == 'entrevista') ? 'selected' : '' }}>Entrevista</option>
                            <option value="aceptado" {{ (isset($entidad->estado) && $entidad->estado == 'aceptado') ? 'selected' : '' }}>Aceptado</option>
                            <option value="rechazado" {{ (isset($entidad->estado) && $entidad->estado == 'rechazado') ? 'selected' : '' }}>Rechazado</option>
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
                <h5 class="modal-title" id="mdlEliminarLabel"><i class="fas fa-trash text-danger"></i> Confirmar Eliminación</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">¿Estás seguro que deseas eliminar esta postulación? Esta acción no se puede deshacer.</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">No</button>
                <button type="button" class="btn btn-danger" onclick="eliminar();">Sí, Eliminar</button>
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
                    minlength: 2
                },
                txtApellido: {
                    required: true,
                    minlength: 2
                },
                txtWhatsapp: {
                    required: true,
                    minlength: 8
                },
                txtCorreo: {
                    required: true,
                    email: true
                },
                txtTelefono: {
                    minlength: 7
                },
                txtPuestoSolicitado: {
                    required: true,
                    minlength: 3
                },
                lstEstado: {
                    required: true
                }
            },
            messages: {
                txtNombre: {
                    required: "El nombre es obligatorio",
                    minlength: "El nombre debe tener al menos 2 caracteres"
                },
                txtApellido: {
                    required: "El apellido es obligatorio",
                    minlength: "El apellido debe tener al menos 2 caracteres"
                },
                txtWhatsapp: {
                    required: "El WhatsApp es obligatorio",
                    minlength: "El WhatsApp debe tener al menos 8 caracteres"
                },
                txtCorreo: {
                    required: "El correo es obligatorio",
                    email: "Ingrese un correo válido"
                },
                txtTelefono: {
                    minlength: "El teléfono debe tener al menos 7 caracteres"
                },
                txtPuestoSolicitado: {
                    required: "El puesto solicitado es obligatorio",
                    minlength: "El puesto debe tener al menos 3 caracteres"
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
                url: globalId > 0 ? `/admin/postulacion/nuevo/${globalId}` : "/admin/postulacion/nuevo",
                data: formData,
                processData: false,
                contentType: false,
                async: true,
                beforeSend: function() {
                    msgShow("Guardando postulación...", "info");
                },
                success: function (data) {
                    if (data.ESTADO == "success") {
                        msgShow(data.MSG, "success");
                        if (globalId == 0) {
                            setTimeout(function() {
                                location.href = "/admin/postulaciones";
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
        location.href = "/admin/postulaciones";
    }
    
    function eliminar() {
        if (globalId > 0) {
            $('#mdlEliminar').modal('hide');
            
            $.ajax({
                type: "POST",
                url: "/admin/postulacion/eliminar",
                data: { 
                    id: globalId,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                async: true,
                dataType: "json",
                success: function (data) {
                    if (data.err == "0") {
                        msgShow("Postulación eliminada exitosamente.", "success");
                        setTimeout(function() {
                            location.href = "/admin/postulaciones";
                        }, 2000);
                    } else {
                        msgShow(data.MSG || "Error al eliminar la postulación.", "danger");
                    }
                },
                error: function(xhr, status, error) {
                    console.log("Error AJAX:", xhr.responseText);
                    msgShow("Error al eliminar la postulación: " + error, "danger");
                }
            });
        } else {
            msgShow("No se puede eliminar una postulación que no ha sido guardada.", "warning");
            $('#mdlEliminar').modal('hide');
        }
    }
</script>
@endsection
