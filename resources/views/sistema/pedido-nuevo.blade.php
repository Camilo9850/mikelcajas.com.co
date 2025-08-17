@extends('plantilla')
@section('titulo', $titulo)

@section('breadcrumb')
<ol class="toolbar">
    <li class="btn-item">
        <a title="Salir" href="{{ route('pedidos.listar') }}" class="fa fa-arrow-circle-o-left">
            <span>Salir</span>
        </a>
    </li>
</ol>
@endsection

@section('contenido')
<div class="panel-body">
    <div id="msg"></div>

    <form id="formPedido">
        @csrf
        <input type="hidden" name="id" value="{{ $pedido->idpedido ?? 0 }}">

        <div class="form-group">
            <label for="numero_pedido">Número de pedido:</label>
            <input type="text" name="numero_pedido" id="numero_pedido" class="form-control" value="{{ $pedido->numero_pedido ?? '' }}" required autocomplete="off">
        </div>

        <div class="form-group">
            <label for="idcliente">Cliente:</label>
            <select name="idcliente" id="idcliente" class="form-control" required>
                <option value="">Genérico</option>
                @foreach($clientes as $cliente)
                    <option value="{{ $cliente->idcliente }}" 
                        {{ isset($pedido->idcliente) && $pedido->idcliente == $cliente->idcliente ? 'selected' : '' }}>
                        {{ $cliente->idcliente }}: {{ $cliente->nombre }} {{ $cliente->apellido }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
         <label for="total">Total:</label>
         <input type="number" name="total" id="total" class="form-control" 
             value="{{ $pedido->total ?? '' }}" required autocomplete="off">
        </div>

        <div class="form-group">

        <div class="form-group">
            <label for="pago">Forma de pago *</label>
            <select name="pago" id="pago" class="form-control" required>
                <option value="">Seleccione</option>
                <option value="efectivo" {{ (isset($pedido->pago) && $pedido->pago == 'efectivo') ? 'selected' : '' }}>Efectivo</option>
                <option value="tarjeta" {{ (isset($pedido->pago) && $pedido->pago == 'tarjeta') ? 'selected' : '' }}>Tarjeta</option>
                <!-- más opciones si necesitas -->
            </select>
        </div>

        <div class="form-group">
            <label for="observaciones">Observaciones:</label>
            <textarea name="observaciones" id="observaciones" class="form-control">{{ $pedido->observaciones ?? '' }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Guardar Pedido</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // AJAX para guardar pedido
    $('#formPedido').submit(function(e) {
        e.preventDefault();

        $.ajax({
            url: '{{ route("pedidos.guardar") }}',
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if(response.ESTADO === '0' || response.ESTADO === '{{ MSG_SUCCESS }}') {
                    $('#msg').html('<div class="alert alert-success">'+response.MSG+'</div>');
                    setTimeout(function(){
                        window.location.href = '{{ route("pedidos.listar") }}';
                    }, 1500);
                } else {
                    $('#msg').html('<div class="alert alert-danger">'+response.MSG+'</div>');
                }
            },
            error: function(xhr) {
                $('#msg').html('<div class="alert alert-danger">Error al guardar el pedido: '+xhr.responseText+'</div>');
            }
        });
    });
});
</script>
@endsection
