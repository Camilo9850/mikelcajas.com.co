    @extends("plantilla")
    @section("titulo", "$titulo")

    <?php 
    $globalId = isset($pedido->idpedido) ? $pedido->idpedido : 0;
    ?>

    @section('scripts')
    <script>
        var globalId = {{ $globalId }};
    </script>
    @endsection

    @section("breadcrumb")
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/admin/home">Inicio</a></li>
        <li class="breadcrumb-item"><a href="/admin/pedidos">Pedidos</a></li>
        <li class="breadcrumb-item active">{{ $globalId > 0 ? 'Modificar' : 'Nuevo' }}</li>
    </ol>

    <ol class="toolbar">
        <li class="btn-item">
            <a title="Nuevo" href="/admin/pedido/nuevo" class="fa fa-plus-circle">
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
                <a title="Eliminar" href="#" class="fa fa-trash-o" onclick="$('#mdlEliminar').modal('toggle');">
                    <span>Eliminar</span>
                </a>
            </li>
        @endif
        <li class="btn-item">
            <a title="Salir" href="#" class="fa fa-arrow-circle-o-left" onclick="$('#modalSalir').modal('toggle');">
                <span>Salir</span>
            </a>
        </li>
    </ol>
    @endsection

    @section("contenido")
    <div class="panel-body">
        <div id="msg"></div>

        <form id="form1" method="POST">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" id="id" name="id" value="{{ $globalId }}">
            <input type="hidden" id="accion" name="accion" value="guardar">

            <div class="row">
                <!-- Ejemplo de campo: Cliente -->
                <div class="form-group col-lg-6">
                    <label>Cliente: *</label>
                    <select id="lstCliente" name="lstCliente" class="form-control" required>
                        <option value="" disabled selected>Seleccionar cliente</option>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->idcliente }}" {{ isset($pedido) && $pedido->idcliente == $cliente->idcliente ? 'selected' : '' }}>
                                {{ $cliente->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Ejemplo de campo: Fecha del pedido -->
                <div class="form-group col-lg-6">
                    <label>Fecha: *</label>
                    <input type="date" id="txtFecha" name="txtFecha" class="form-control" value="{{ isset($pedido) ? $pedido->fecha : date('Y-m-d') }}" required>
                </div>

                <!-- Ejemplo de campo: Estado -->
                <div class="form-group col-lg-6">
                    <label>Estado: *</label>
                    <select id="lstEstado" name="lstEstado" class="form-control" required>
                        <option value="" disabled selected>Seleccionar estado</option>
                        <option value="pendiente" {{ isset($pedido) && $pedido->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="procesado" {{ isset($pedido) && $pedido->estado == 'procesado' ? 'selected' : '' }}>Procesado</option>
                        <option value="entregado" {{ isset($pedido) && $pedido->estado == 'entregado' ? 'selected' : '' }}>Entregado</option>
                    </select>
                </div>

                <!-- Ejemplo de campo: Total -->
                <div class="form-group col-lg-6">
                    <label>Total:</label>
                    <input type="number" step="0.01" id="txtTotal" name="txtTotal" class="form-control" value="{{ isset($pedido) ? $pedido->total : '' }}" readonly>
                </div>
            </div>
        </form>
    </div>
    @endsection
