@extends("web.plantilla")
@section("contenido")
<div class="container py-5">
  <h2 class="text-center mb-4">Listado de Productos</h2>
  <div class="row">
    @forelse($aProductos as $producto)
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
          <img src="{{ $producto->imagen ? asset('files/' . $producto->imagen) : asset('web/images/f1.png') }}" class="card-img-top" alt="{{ $producto->nombre }}" style="height:220px; object-fit:cover;">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">{{ $producto->nombre }}</h5>
            <p class="card-text">{{ $producto->descripcion }}</p>
            <div class="mt-auto">
              <span class="fw-bold text-danger">${{ number_format($producto->precio, 0, ',', '.') }}</span>
              <a href="{{ route('producto.ver', $producto->idproducto) }}" class="btn btn-primary btn-sm float-end">Ver detalle</a>
            </div>
          </div>
        </div>
      </div>
    @empty
      <div class="col-12">
        <div class="alert alert-warning text-center">No hay productos disponibles.</div>
      </div>
    @endforelse
  </div>
</div>
@endsection
