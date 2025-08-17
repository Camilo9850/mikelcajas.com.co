
@extends('web.plantilla')

@section('contenido')
<div class="container py-5">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2 class="mb-4" style="font-family: 'Oswald', cursive, Arial, sans-serif; color: #222;">Recuperar Clave</h2>
                @if(isset($mensaje))
                <div class="alert alert-info">
                    {{ $mensaje }}
                </div>
                @endif
                <form method="POST" action="">
                    @csrf
                    <div class="mb-3">
                        <label for="txtMail" class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" id="txtMail" name="txtMail" required placeholder="Ingrese su correo">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Recuperar Clave</button>
                </form>
                <div class="mt-3 text-center">
                    <a href="{{ url('/login') }}" class="btn btn-outline-secondary">Volver al Login</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection







