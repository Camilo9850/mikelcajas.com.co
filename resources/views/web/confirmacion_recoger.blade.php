@extends('web.plantilla')
@section('contenido')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body text-center p-5">
                    <i class="fas fa-store fa-3x text-success mb-3"></i>
                    <h2 class="fw-bold mb-3">¡Pedido para recoger en tienda confirmado!</h2>
                    <p class="lead mb-4">Tu pedido ha sido registrado correctamente. Puedes pasar a recogerlo en la sucursal seleccionada cuando recibas la notificación de que está listo.</p>
                    <div class="mb-4">
                        <strong>Número de pedido:</strong> {{ $numero_pedido ?? '' }}<br>
                        <strong>Sucursal:</strong> {{ $sucursal ?? '' }}<br>
                        <strong>Cliente:</strong> {{ $cliente ?? '' }}<br>
                        <strong>Fecha:</strong> {{ $fecha ?? '' }}<br>
                        <strong>Total:</strong> ${{ number_format($total ?? 0, 0, ',', '.') }}
                    </div>
                    <a href="/Tienda" class="btn btn-primary btn-lg rounded-3 shadow">Seguir comprando</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
