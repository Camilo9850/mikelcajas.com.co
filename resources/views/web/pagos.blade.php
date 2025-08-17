@extends('web.plantilla')
@section('contenido')

<!-- Contenedor principal -->
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8">

      <!-- Card de pago exitoso -->
      <div class="card shadow-lg border-0 rounded-4" data-aos="zoom-in" data-aos-duration="800">
        <div class="card-header bg-success text-white text-center rounded-top-4">
          <h2 class="fw-bold mb-0">
            <i class="fas fa-check-circle me-2 animate__animated animate__bounceIn"></i>¡Pago exitoso!
          </h2>
        </div>

        <div class="card-body p-4">

          <!-- Imagen y mensaje -->
          <div class="mb-4 text-center" data-aos="fade-up" data-aos-delay="200">
            <img src="{{ asset('img/mikel.png') }}" alt="Logo Milek" style="height: 60px;" class="mb-3 animate__animated animate__fadeIn">
            <h4 class="fw-bold mt-3 animate__animated animate__fadeInUp">¡Gracias por tu compra!</h4>
            <p class="text-muted animate__animated animate__fadeInUp animate__delay-1s">Tu pago ha sido procesado correctamente. Pronto recibirás la confirmación en tu correo.</p>
          </div>

          <!-- Detalles del pedido -->
          <div class="row mb-3" data-aos="fade-right" data-aos-delay="300">
            <div class="col-6 text-end fw-bold">Número de pedido:</div>
            <div class="col-6 text-start">{{ $data['reference'] ?? ($numero_pedido ?? '---') }}</div>
          </div>
          <div class="row mb-3" data-aos="fade-left" data-aos-delay="400">
            <div class="col-6 text-end fw-bold">Cliente:</div>
            <div class="col-6 text-start">
              {{ $data['customer_email'] ?? ($cliente['correo'] ?? '') }}
            </div>
          </div>
          <div class="row mb-3" data-aos="fade-right" data-aos-delay="500">
            <div class="col-6 text-end fw-bold">Email:</div>
            <div class="col-6 text-start">{{ $data['customer_email'] ?? ($cliente['correo'] ?? '') }}</div>
          </div>
          <div class="row mb-3" data-aos="fade-left" data-aos-delay="600">
            <div class="col-6 text-end fw-bold">Total pagado:</div>
            <div class="col-6 text-start text-success fw-bold">${{ number_format($total ?? ($data['amount_in_cents'] ?? 0)/100, 0, ',', '.') }}</div>
          </div>
          <div class="row mb-3" data-aos="fade-right" data-aos-delay="700">
            <div class="col-6 text-end fw-bold">Fecha:</div>
            <div class="col-6 text-start">{{ $data['created_at'] ?? ($fecha ?? date('d/m/Y')) }}</div>
          </div>

          <hr>

          <!-- Botones -->
          <div class="text-center" data-aos="fade-up" data-aos-delay="800">
            <a href="{{ route('tienda') }}" class="btn btn-outline-primary rounded-pill px-4 fw-bold me-2 animate__animated animate__fadeInLeft">
              <i class="fas fa-store"></i> Seguir comprando
            </a>
            <a href="{{ route('carrito.pdf') }}" class="btn btn-primary rounded-pill px-4 fw-bold animate__animated animate__fadeInRight" target="_blank">
              <i class="fas fa-file-pdf"></i> Descargar comprobante
            </a>
          </div>

        </div>
      </div>

    </div>
  </div>
</div>

<!-- AOS CSS y JS -->
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 800,
    easing: 'ease-in-out',
    once: true
  });
</script>

<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

@endsection
