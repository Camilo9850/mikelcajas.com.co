@extends('web.plantilla')
@section('contenido')

<section>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-12">
        <h2 style="font-family: 'Oswald', cursive, Arial, sans-serif; color: #222; margin-bottom: 32px;">Datos del Usuario</h2>
        <form>
          <div class="row mb-3">
            <div class="col-md-6">
              <input type="text" class="form-control" placeholder="Nombre" value="{{ $cliente->nombre ?? '' }}">
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control" placeholder="Apellido" value="{{ $cliente->apellido ?? '' }}">
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-6">
              <input type="text" class="form-control" placeholder="Telefono" value="{{ $cliente->telefono ?? '' }}">
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control" placeholder="WhatsApp" value="{{ $cliente->telefono ?? '' }}">
            </div>
          </div>
          <div class="row mb-4">
            <div class="col-md-12">
              <input type="email" class="form-control" placeholder="E-mail" value="{{ $cliente->correo ?? '' }}">
            </div>
          </div>
          <div class="row mb-5">
            <div class="col-md-12 text-center">
              <button type="submit" class="btn" style="background: #ffbe33; color: #fff; font-weight: bold; border-radius: 22px; padding: 10px 40px; font-size: 1.2rem;">GUARDAR</button>
            </div>
          </div>
        </form>
        {{-- Mostrar resultado de Wompi si existe --}}
        @if(isset($wompiRespuesta))
          <div class="alert alert-info mt-4">
            <h5>Resultado de pago Wompi:</h5>
            @if(isset($wompiRespuesta['error']))
              <span style="color:red;">Error: {{ $wompiRespuesta['error'] }}</span>
            @else
              <pre style="white-space:pre-wrap;word-break:break-word;">{{ json_encode($wompiRespuesta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
              @if(isset($wompiRespuesta['data']['payment_link_url']))
                <a href="{{ $wompiRespuesta['data']['payment_link_url'] }}" target="_blank" class="btn btn-success mt-2">Ir a pago Wompi</a>
              @endif
            @endif
          </div>
        @endif
        {{-- Mostrar resultado de Mercado Pago si existe --}}
        @if(isset($mpRespuesta))
          <div class="alert alert-info mt-4">
            <h5>Resultado de pago Mercado Pago:</h5>
            @if(isset($mpRespuesta['error']))
              <span style="color:red;">Error: {{ $mpRespuesta['error'] }}</span>
            @elseif(isset($mpRespuesta['init_point']))
              <a href="{{ $mpRespuesta['init_point'] }}" target="_blank" class="btn btn-primary mt-2">Ir a pago Mercado Pago</a>
            @endif
          </div>
        @endif
      </div>
    </div>
    <div class="row justify-content-center mt-5">
      <div class="col-md-12">
        <h2 style="font-family: 'Oswald', cursive, Arial, sans-serif; color: #222; margin-bottom: 24px;">Pedidos</h2>
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>ID</th>
              <th>Número</th>
              <th>Cliente</th>
              <th>Sucursal</th>
              <th>Estado</th>
              <th>Fecha</th>
              <th>Total</th>
            </tr>
          </thead>
          <tbody>
            @if(isset($cliente->pedidos) && count($cliente->pedidos))
                @foreach($cliente->pedidos as $pedido)
                <tr>
                  <td>{{ $pedido->idpedido ?? '' }}</td>
                  <td>{{ $pedido->numero_pedido ?? '' }}</td>
                  <td>{{ $pedido->cliente ?? '' }}</td>
                  <td>{{ $pedido->sucursal ?? '' }}</td>
                  <td>{{ $pedido->estado_nombre ?? $pedido->estado ?? '' }}</td>
                  <td>{{ $pedido->fecha ?? '' }}</td>
                  <td>{{ isset($pedido->total) ? number_format($pedido->total, 0, ',', '.') : '' }}</td>
                </tr>
                @endforeach
            @else
                <tr>
                  <td colspan="7" class="text-center">No hay pedidos.</td>
                </tr>
            @endif
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
@endsection