@extends('plantilla')

@section('titulo', 'Listado de Pedidos')

@section('contenido')
<div class="panel-body">
    <h3>Pedidos</h3>

    <!-- Filtros -->
    <form method="GET" action="{{ route('pedidos.listar') }}" class="mb-3">
        <div class="row">
            <div class="col-md-3">
                <input type="text" name="filtroNumero" value="{{ request('filtroNumero') }}" class="form-control" placeholder="Número pedido">
            </div>
            <div class="col-md-3">
                <input type="text" name="filtroCliente" value="{{ request('filtroCliente') }}" class="form-control" placeholder="Cliente">
            </div>
            <div class="col-md-3">
                <input type="date" name="filtroFecha" value="{{ request('filtroFecha') }}" class="form-control">
            </div>
            <div class="col-md-3">
                <select name="filtroEstado" class="form-control">
                    <option value="">Todos</option>
                    <option value="pendiente" {{ request('filtroEstado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="procesando" {{ request('filtroEstado') == 'procesando' ? 'selected' : '' }}>Procesando</option>
                    <option value="enviado" {{ request('filtroEstado') == 'enviado' ? 'selected' : '' }}>Enviado</option>
                    <option value="entregado" {{ request('filtroEstado') == 'entregado' ? 'selected' : '' }}>Entregado</option>
                    <option value="cancelado" {{ request('filtroEstado') == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                </select>
            </div>
        </div>
        <div class="mt-2">
            <button type="submit" class="btn btn-danger">Buscar</button>
            <a href="{{ route('pedidos.listar') }}" class="btn btn-secondary">Limpiar</a>
        </div>
    </form>

    <!-- Tabla -->
    <table class="table table-bordered table-striped">
        <thead class="thead-dark">
            <tr>
                <th>ID</th>
                <th>Número</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Total</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pedidos as $pedido)
            <tr>
                <td>{{ $pedido->idpedido }}</td>
                <td>{{ $pedido->numero_pedido }}</td>
                <td>
                    @if(empty($pedido->cliente) || empty($pedido->cliente->nombre))
                        Genérico
                    @else
                        {{ $pedido->idcliente }}: {{ $pedido->cliente->nombre }}
                    @endif
                </td>
                <td>{{ $pedido->fecha_pedido }}</td>
                <td>{{ number_format($pedido->total, 0, ',', '.') }}</td>
                <td>

                @if($pedido->estado == 'Pendiente')
                    <span class="badge badge-warning">Pendiente</span>
                @elseif($pedido->estado == 'En Proceso')
                    <span class="badge badge-info">En Proceso</span>
                @elseif($pedido->estado == 'Devuelto')
                    <span class="badge badge-danger">Devuelto</span>
                @elseif($pedido->estado == 'Cancelado')
                    <span class="badge badge-dark">Cancelado</span>
                @elseif($pedido->estado == 'Entregado')
                    <span class="badge badge-success">Entregado</span>
                @elseif($pedido->estado == 'Enviado')
                    <span class="badge badge-primary">Enviado</span>
                @else
                    <span class="badge badge-secondary">{{ ucfirst($pedido->estado ?? 'Sin estado') }}</span>
                @endif
                </td>
                <td>

                    <a href="{{ route('pedidos.editar', $pedido->idpedido) }}" class="btn btn-sm btn-primary">Editar</a>
                    <form action="{{ route('pedidos.eliminar') }}" method="POST" class="d-inline eliminar-pedido-form">
                        @csrf
                        <input type="hidden" name="id" value="{{ $pedido->idpedido }}">
                        <button type="submit" onclick="return confirm('¿Desea eliminar este pedido?')" class="btn btn-sm btn-danger">Eliminar</button>
                    </form>
@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.eliminar-pedido-form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            if (!confirm('¿Desea eliminar este pedido?')) return false;
            var formData = new FormData(form);
            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': form.querySelector('[name=_token]').value
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert(data.message || 'No se pudo eliminar el pedido.');
                }
            })
            .catch(() => alert('Error al eliminar el pedido.'));
        });
    });
});
</script>
@endsection
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">No se encontraron pedidos</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Paginación -->
    <div class="d-flex justify-content-center">
    {{ $pedidos->links('pagination::bootstrap-4') }}
    </div>
</div>

@endsection