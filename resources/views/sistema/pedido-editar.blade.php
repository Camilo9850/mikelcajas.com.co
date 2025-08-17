

@extends('plantilla')

@section('titulo', 'Editar Pedido')

@section('contenido')
<div class="container">
        <h2>Editar Pedido #{{ $pedido->idpedido }}</h2>
    <form action="{{ route('pedidos.actualizar', $pedido->idpedido) }}" method="POST" >
                @csrf
                <div class="form-group">
                        <label for="idcliente">Cliente</label>
                        <select name="idcliente" id="idcliente" class="form-control" required>
                                <option value="">Seleccione...</option>
                                @foreach($clientes as $cliente)
                                        <option value="{{ $cliente->idcliente }}" {{ $pedido->idcliente == $cliente->idcliente ? 'selected' : '' }}>
                                                {{ $cliente->idcliente }}: {{ $cliente->nombre }} {{ $cliente->apellido }}
                                        </option>
                                @endforeach
                        </select>
                </div>
                <div class="form-group">
                        <label for="numero_pedido">Número de Pedido</label>
                        <input type="text" name="numero_pedido" id="numero_pedido" value="{{ old('numero_pedido', $pedido->numero_pedido) }}" class="form-control">
                </div>
                <div class="form-group">
                        <label for="total">Total</label>
                        <input type="number" step="0.01" name="total" id="total" value="{{ old('total', $pedido->total) }}" class="form-control">
                </div>
                <div class="form-group">
                                                <label for="estado">Estado</label>
                                                <select name="estado" id="estado" class="form-control">
                                                        @foreach($estados as $estado)
                                                                <option value="{{ $estado->nombre }}" {{ $pedido->estado == $estado->nombre ? 'selected' : '' }}>{{ ucfirst($estado->nombre) }}</option>
                                                        @endforeach
                                                </select>
                </div>
                <button type="submit" class="btn btn-success">Guardar cambios</button>
                <a href="{{ route('pedidos.listar') }}" class="btn btn-secondary">Cancelar</a>
        </form>
</div>
@endsection
