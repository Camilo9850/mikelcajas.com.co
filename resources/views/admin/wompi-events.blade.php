@extends('plantilla')
@section('titulo', 'Historial de Eventos Wompi')
@section('contenido')
<div class="container mt-5">
    <h2>Historial de Eventos Wompi</h2>
    <form method="GET" class="mb-3">
        <div class="row">
            <div class="col-md-3">
                <input type="text" name="pedido_id" class="form-control" placeholder="ID Pedido" value="{{ request('pedido_id') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-control">
                    <option value="">-- Estado --</option>
                    <option value="APPROVED" @if(request('status')=='APPROVED') selected @endif>Aprobado</option>
                    <option value="PENDING" @if(request('status')=='PENDING') selected @endif>Pendiente</option>
                    <option value="DECLINED" @if(request('status')=='DECLINED') selected @endif>Rechazado</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">Filtrar</button>
            </div>
        </div>
    </form>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Pedido</th>
                <th>Evento</th>
                <th>Estado</th>
                <th>Transacción</th>
                <th>Referencia</th>
                <th>Email</th>
                <th>Tipo Pago</th>
                <th>Monto</th>
                <th>Fecha</th>
                <th>Finalización</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            @foreach($eventos as $evento)
            <tr>
                <td>{{ $evento->id }}</td>
                <td>{{ $evento->pedido_id }}</td>
                <td>{{ $evento->event_type }}</td>
                <td>{{ $evento->status }}</td>
                <td>{{ $evento->transaction_id }}</td>
                <td>{{ $evento->reference }}</td>
                <td>{{ $evento->customer_email }}</td>
                <td>{{ $evento->payment_method_type }}</td>
                <td>${{ number_format($evento->amount_in_cents / 100, 2) }}</td>
                <td>{{ $evento->created_at }}</td>
                <td>{{ $evento->finalized_at }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.wompi.consultar', ['id' => $evento->transaction_id]) }}">
                        @csrf
                        <button type="submit" class="btn btn-info btn-sm">Consultar Estado</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
