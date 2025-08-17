@extends('plantilla')
@section('titulo', 'Resultado del Pago')
@section('contenido')
<div class="container mt-5">
    <h2>Resultado del Pago Wompi</h2>
    @if(isset($status))
        @if($status == 'APPROVED')
            <div class="alert alert-success">¡Pago aprobado! Tu pedido ha sido actualizado.</div>
            <script>
                setTimeout(function() {
                    window.location.href = '/admin/pedidos';
                }, 3000);
            </script>
        @else
            <div class="alert alert-warning">El pago está en estado: {{ $status }}</div>
        @endif
        <p>ID de transacción: {{ $transaction_id }}</p>
        <p>Referencia: {{ $reference }}</p>
        <a href="/admin/pedidos" class="btn btn-primary">Ver mis pedidos</a>
    @else
        <div class="alert alert-danger">No se pudo obtener el estado del pago.</div>
    @endif
</div>
@endsection
