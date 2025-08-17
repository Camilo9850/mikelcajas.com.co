@extends('web.plantilla')
@section('contenido')
<section class="carrito py-5" style="background: #f4f6f9;">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold" style="font-size:2.8rem; font-family:'Montserrat', sans-serif;">🛒 Mi Carrito</h2>
      <p class="text-muted">Revisa los productos antes de finalizar tu compra</p>
    </div>

    <div class="row">
      @if($aCarritos && count($aCarritos) > 0)
      <!-- Lista de productos -->
      <div class="col-lg-8 mb-4">
        <div class="card shadow-lg border-0 rounded-4">
          <div class="card-body p-4">
            <table class="table align-middle mb-0">
              <thead class="table-light rounded-top">
                <tr>
                  <th></th>
                  <th class="fw-bold">Producto</th>
                  <th class="fw-bold text-primary">Precio</th>
                  <th class="fw-bold text-center">Cantidad</th>
                  <th class="fw-bold text-center">Acciones</th>
                </tr>
              </thead>
              <tbody>
                @foreach($aCarritos as $carrito)
                <tr class="align-middle">
                  <td>
                    <img src="{{ $carrito->imagen ? asset('files/' . $carrito->imagen) : asset('web/images/f1.png') }}"
                         alt="{{ $carrito->nombre }}"
                         class="rounded-3 shadow-sm border"
                         style="width: 70px; height: 70px; object-fit: cover;">
                  </td>
                  <td>
                    <span class="fw-semibold d-block">{{ $carrito->nombre }}</span>
                    <small class="text-muted">Ref: #{{ $carrito->idcarrito }}</small>
                  </td>
                  <td class="text-primary fw-bold">${{ number_format($carrito->precio, 0, ',', '.') }}</td>
                  <td class="text-center">
                    <div class="d-flex justify-content-center align-items-center gap-2">
                      <form action="{{ route('carrito.restarCantidad') }}" method="POST" class="m-0">
                        @csrf
                        <input type="hidden" name="txtIdCarrito" value="{{ $carrito->idcarrito }}">
                        <button type="submit" class="btn btn-outline-secondary btn-sm rounded-circle">-</button>
                      </form>
                      <input class="form-control border-primary text-center fw-bold"
                             value="{{ (int)$carrito->cantidad }}"
                             type="number" readonly
                             style="width:60px;">
                      <form action="{{ route('carrito.sumarCantidad') }}" method="POST" class="m-0">
                        @csrf
                        <input type="hidden" name="txtIdCarrito" value="{{ $carrito->idcarrito }}">
                        <button type="submit" class="btn btn-outline-secondary btn-sm rounded-circle">+</button>
                      </form>
                    </div>
                    <span class="badge bg-info text-dark mt-2 d-inline-block">Cantidad: {{ (float)$carrito->cantidad }}</span>
                  </td>
                  <td class="text-center">
                    <form action="{{ route('carrito.eliminar') }}" method="POST" class="d-inline">
                      @csrf
                      <input type="hidden" name="idcarrito" value="{{ $carrito->idcarrito }}">
                      <button type="submit" class="btn btn-danger btn-sm rounded-3 shadow-sm" title="Eliminar">
                        <i class="fas fa-trash-alt"></i> Quitar
                      </button>
                    </form>
                  </td>
                </tr>
                @endforeach
                <tr>
                  <td colspan="5" class="text-end pt-3">
                    <a href="/Tienda" class="btn btn-outline-primary btn-lg rounded-pill px-4 shadow-sm">
                      <i class="fas fa-store me-2"></i> Seguir comprando
                    </a>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Resumen -->
      <div class="col-lg-4">
        <div class="card shadow-lg border-0 rounded-4" style="background:#ffffff;">
          <div class="card-body p-4">
            <h4 class="fw-bold mb-4 text-center">Resumen de compra</h4>
            @php
              $subtotal = array_sum(array_map(function($item){ return $item->subtotal ?? 0; }, $aCarritos));
              $totalFinal = $subtotal;
              $amountInCents = (int) round(((float) $totalFinal) * 100);
              $reference = isset($referenciaPago) ? (string) $referenciaPago : 'PED-' . time();
              $currency  = 'COP';
              $integrity = env('WOMPI_INTEGRITY_SECRET');
              $signature = hash('sha256', $reference . $amountInCents . $currency . $integrity);
            @endphp

            <div class="d-flex justify-content-between mb-2">
              <span>Subtotal:</span>
              <span class="fw-bold">${{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between mb-4">
              <span class="fs-5">Total:</span>
              <span class="fw-bold text-success fs-5">${{ number_format($totalFinal, 0, ',', '.') }}</span>
            </div>

            <div class="text-center">
              <!-- Botón de pago Wompi -->
              <script src="https://checkout.wompi.co/widget.js"
                data-render="button"
                data-public-key="{{ env('WOMPI_PUBLIC_KEY') }}"
                data-currency="COP"
                data-amount-in-cents="{{ $amountInCents }}"
                data-reference="{{ $reference }}"
                data-signature:integrity="{{ $signature }}"
                data-redirect-url="https://mikelcajas.com.co/pagos">
              </script>
            </div>
          </div>
        </div>
      </div>

      @else
      <!-- Carrito vacío -->
      <div class="col-12 text-center py-5">
        <img src="{{ asset('web/images/empty_cart.svg') }}" alt="Carrito vacío" style="width:200px;" class="mb-4">
        <h2 class="fw-bold">Tu carrito está vacío</h2>
        <p class="text-muted mb-4">Agrega productos a tu carrito y aparecerán aquí</p>
        <a href="/Tienda" class="btn btn-primary btn-lg rounded-pill px-4 shadow">Ir a la Tienda</a>
      </div>
      @endif
    </div>
  </div>
</section>
@endsection
