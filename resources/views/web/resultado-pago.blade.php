@extends('web.plantilla')
@section('contenido')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-success">
                <div class="card-header bg-success text-white fw-bold">
                    Resultado del Pago Wompi
                </div>
                <div class="card-body">
                    <h5>Datos recibidos:</h5>
                    <!-- <pre>{{ print_r($data, true) }}</pre> -->
                    <a href="/" class="btn btn-primary mt-3">Volver al inicio</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
