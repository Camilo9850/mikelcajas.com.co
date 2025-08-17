@extends('plantilla')
@section('titulo', 'Estado de la Transacción Wompi')
@section('contenido')
<div class="container mt-5">
    <h2>Estado de la Transacción Wompi</h2>
    @if(isset($data['data']))
        @php
            // Consulta en la base de datos si existe otra transacción con la misma referencia y estado DECLINED
            $esReintento = false;
            try {
                $esReintento = \DB::table('wompi_payments')
                    ->where('reference', $data['data']['reference'])
                    ->where('transaction_id', '!=', $data['data']['id'])
                    ->where('status', 'DECLINED')
                    ->exists();
            } catch (Exception $e) {}
        @endphp
        @if($esReintento)
            @php
                $transaccionFallida = null;
                try {
                    $transaccionFallida = \DB::table('wompi_payments')
                        ->where('reference', $data['data']['reference'])
                        ->where('transaction_id', '!=', $data['data']['id'])
                        ->where('status', 'DECLINED')
                        ->orderByDesc('created_at')
                        ->first();
                } catch (Exception $e) {}
            @endphp
            @if($transaccionFallida)
                <div class="alert alert-info">
                    Esta transacción fue realizada como <b>reintento</b> después de un pago fallido.<br>
                    <b>ID transacción fallida:</b> {{ $transaccionFallida->transaction_id }}<br>
                    <b>Fecha intento fallido:</b> {{ $transaccionFallida->created_at }}
                </div>
            @endif
        @endif
        <table class="table table-bordered">
            <tr><th>ID</th><td>{{ $data['data']['id'] }}</td></tr>
            <tr><th>Referencia</th><td>{{ $data['data']['reference'] }}</td></tr>
            <tr><th>Estado</th><td>{{ $data['data']['status'] }}</td></tr>
            <tr><th>Monto</th><td>${{ number_format($data['data']['amount_in_cents'] / 100, 2) }}</td></tr>
            <tr><th>Email</th><td>{{ $data['data']['customer_email'] ?? '-' }}</td></tr>
            <tr><th>Tipo de Pago</th><td>{{ $data['data']['payment_method_type'] }}</td></tr>
            <tr><th>Fecha Creación</th><td>{{ $data['data']['created_at'] }}</td></tr>
            <tr><th>Fecha Finalización</th><td>{{ $data['data']['finalized_at'] ?? '-' }}</td></tr>
        </table>
    @else
        <div class="alert alert-danger">No se pudo obtener información de la transacción.</div>
    @endif
    <a href="{{ url()->previous() }}" class="btn btn-secondary">Volver</a>
</div>
@endsection
