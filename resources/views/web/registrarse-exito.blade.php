@extends('web.plantilla')

@section('contenido')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h2 class="mb-4 text-success">¡Registro exitoso!</h2>
                    <p class="lead">{{ $mensaje }}</p>
                    <a href="/login" class="btn btn-primary mt-3">Ir al login</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
