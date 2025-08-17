@extends("web.plantilla")
@section("contenido")
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-danger text-white text-center">
                    <i class="fa fa-lock fa-2x mb-2"></i>
                    <h3 class="mb-0">Cambiar Clave</h3>
                </div>
                <div class="card-body">
                    @if(isset($mensaje))
                        <div class="alert alert-info text-center">
                            {{ $mensaje }}
                        </div>
                    @endif
                    <form method="POST" action="{{ url('/cambiar-clave/actualizar') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="password" class="form-label">Nueva contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fa fa-key"></i></span>
                                <input type="password" class="form-control" id="password" name="password" required placeholder="Ingrese su nueva contraseña">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fa fa-key"></i></span>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required placeholder="Repita la nueva contraseña">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-danger w-100">Cambiar clave</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
