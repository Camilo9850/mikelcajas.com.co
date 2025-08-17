@extends('web.plantilla')
@section('contenido')
<div class="container" style="margin-top:40px;">
  <div class="row justify-content-center">
    <div class="col-md-8 text-center">
      @if($producto)
        <h3 class="mb-4">{{ $producto->nombre }}</h3>
        @if($imagenDisponible)
          <img src="{{ $imagen }}" alt="{{ $producto->nombre }}" class="img-fluid" style="max-width:100%; border-radius:16px; box-shadow:0 2px 12px #eee;">
        @else
          <div class="alert alert-warning" style="background:#fff; color:#e53e3e; font-weight:bold;">Imagen no disponible, mostrando imagen por defecto.</div>
          <img src="{{ $imagen }}" alt="Imagen por defecto" class="img-fluid" style="max-width:100%; border-radius:16px; box-shadow:0 2px 12px #eee;">
        @endif
        <div class="mt-3">
          <a href="{{ url()->previous() }}" class="btn btn-secondary">Cerrar</a>
        </div>
      @else
        <div class="alert alert-danger">El producto no existe o fue eliminado.</div>
        <div class="mt-3">
          <a href="/Tienda" class="btn btn-primary">Volver a la tienda</a>
        </div>
      @endif
    </div>
  </div>
</div>
@endsection
