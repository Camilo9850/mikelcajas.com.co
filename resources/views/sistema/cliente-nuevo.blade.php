@extends("plantilla")
@section("titulo", "$titulo")

<?php 
// Definir variable PHP para uso en Blade y JavaScript
$globalId = isset($cliente->idcliente) ? $cliente->idcliente : 0;
?>

@section('scripts')
<script>
    // Variable JavaScript global para el ID del cliente
    var globalId = {{ $globalId }};
</script>
@endsection

@section("breadcrumb")
<ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="/admin/home">Inicio</a></li>
    <li class="breadcrumb-item"><a href="/admin/clientes">Clientes</a></li>
    <li class="breadcrumb-item active">{{ $globalId > 0 ? 'Modificar' : 'Nuevo' }}</li>
</ol>

<ol class="toolbar">
    <li class="btn-item">
        <a title="Nuevo" href="/admin/cliente/nuevo" class="fa fa-plus-circle" aria-hidden="true">
            <span>Nuevo</span>
        </a>
    </li>
    <li class="btn-item">
        <a title="Guardar" href="#" class="fa fa-floppy-o" onclick="$('#modalGuardar').modal('toggle');">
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
<?php
if (isset($msg)) {
    echo '<div id = "msg"></div>';
    echo '<script>msgShow("' . $msg["MSG"] . '", "' . $msg["ESTADO"] . '")</script>';
}
?>
<div class="panel-body">
    <div id="msg"></div>
    <?php
    if (isset($msg)) {
        echo '<script>msgShow("' . $msg["MSG"] . '", "' . $msg["ESTADO"] . '")</script>';
    }
    ?>
    <form id="form1" method="POST">
        <div class="row">
            <input type="hidden" name="_token" value="{{ csrf_token() }}"></input>
            <input type="hidden" id="id" name="id" class="form-control" value="{{$globalId}}" required>

            <div class="form-group col-lg-6">
                <label><i class="fas fa-id-card text-danger"></i> Documento: *</label>
                <input type="text" id="documento" name="documento" class="form-control" value="{{ isset($cliente) ? $cliente->documento : '' }}" required>
            </div>

            <div class="form-group col-lg-6">
                <label><i class="fas fa-user text-danger"></i> Nombre: *</label>
                <input type="text" id="nombre" name="nombre" class="form-control" value="{{ isset($cliente) ? $cliente->nombre : '' }}" required>
            </div>

            <div class="form-group col-lg-6">
                <label><i class="fas fa-user text-danger"></i> Apellido: *</label>
                <input type="text" id="apellido" name="apellido" class="form-control" value="{{ isset($cliente) ? $cliente->apellido : '' }}" required>
            </div>

            <div class="form-group col-lg-6">
                <label><i class="fas fa-envelope text-danger"></i> Email: *</label>
                <input type="email" id="correo" name="correo" class="form-control" value="{{ isset($cliente) ? $cliente->correo : '' }}" required>
            </div>

            <div class="form-group col-lg-6">
                <label><i class="fas fa-phone text-danger"></i> Teléfono:</label>
                <input type="text" id="telefono" name="telefono" class="form-control" value="{{ isset($cliente) ? $cliente->telefono : '' }}">
            </div>

            <div class="form-group col-lg-6">
                <label><i class="fas fa-key text-danger"></i> Contraseña: *</label>
                <input type="password" id="clave" name="clave" class="form-control" value="" {{ $globalId == 0 ? 'required' : '' }}>
            </div>

            <!-- Fecha de nacimiento eliminada -->

            <div class="form-group col-lg-12">
                <label><i class="fas fa-map-marker-alt text-danger"></i> Dirección:</label>
                <textarea id="direccion" name="direccion" class="form-control" rows="3">{{ isset($cliente) ? $cliente->direccion : '' }}</textarea>
            </div>

            <div class="form-group col-lg-6">
                <label><i class="fas fa-toggle-on text-danger"></i> Estado: *</label>
                <select id="estado" name="estado" class="form-control" required>
                    <option value="" disabled selected>Seleccionar estado</option>
                    <option value="activo" {{isset($cliente) && $cliente->estado == 'activo' ? 'selected' : ''}}>Activo</option>
                    <option value="inactivo" {{isset($cliente) && $cliente->estado == 'inactivo' ? 'selected' : ''}}>Inactivo</option>
                </select>
            </div>

            <div class="form-group col-lg-6">
                <label><i class="fas fa-check text-danger"></i> Activo:</label>
                <select id="activo" name="activo" class="form-control">
                    <option value="1" {{isset($cliente) && $cliente->activo == 1 ? 'selected' : ''}}>Sí</option>
                    <option value="0" {{isset($cliente) && $cliente->activo == 0 ? 'selected' : ''}}>No</option>
                </select>
            </div>
        </div>
    </form>
</div>

<!-- Modal Guardar -->
<div class="modal fade" id="modalGuardar" tabindex="-1" role="dialog" aria-labelledby="modalGuardarLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalGuardarLabel"><i class="fas fa-save text-success"></i> Confirmar Guardado</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">¿Deseas guardar los cambios en el cliente?</div>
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
            <div class="modal-body">¿Deseas salir sin guardar los cambios?</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-warning" onclick="fsalir();">Sí, Salir</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Eliminar -->
<div class="modal fade" id="mdlEliminar" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><i class="fas fa-trash text-danger"></i> Eliminar Cliente</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">¿Deseas eliminar el cliente actual?</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">No</button>
                <button type="button" class="btn btn-danger" onclick="eliminar();">Sí, Eliminar</button>
            </div>
        </div>
    </div>
</div>

<
@endsection