@extends('web.plantilla')
@section('contenido')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-success">
                <div class="card-header bg-success text-white fw-bold d-flex align-items-center">
                    <!-- Imagen de logo eliminada por solicitud del usuario -->
                    <!-- Comprobante de Pago eliminado -->
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Número de Pedido:</strong> {{ $comprobante['numero_pedido'] ?? '' }}<br>
                        <strong>Cliente:</strong> {{ $comprobante['cliente']['nombre'] ?? '' }} {{ $comprobante['cliente']['apellido'] ?? '' }}<br>
                        <strong>Email:</strong> {{ $comprobante['cliente']['correo'] ?? '' }}<br>
                        <strong>Fecha:</strong> {{ $comprobante['fecha'] ?? date('d/m/Y') }}<br>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio Unitario</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($comprobante['productos'] as $prod)
                            <tr>
                                <td>{{ $prod['nombre'] }}</td>
                                <td>{{ $prod['cantidad'] }}</td>
                                <td>${{ number_format($prod['precio'], 0, ',', '.') }}</td>
                                <td>${{ number_format($prod['subtotal'], 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total</th>
                                <th>${{ number_format($comprobante['total'], 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                    <div class="mt-2"><strong>Método de pago:</strong> PSE</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
