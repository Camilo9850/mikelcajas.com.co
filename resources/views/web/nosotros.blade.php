@extends('web.plantilla')
@section('contenido')
<!-- Sección empresarial dinámica -->
<section class="about_section layout_padding" style="background: linear-gradient(135deg, #fff 60%, #f7f7f7 100%);">
  <div class="container">
    <div class="row justify-content-center mb-4">
      <div class="col-12 text-center">
        <h2 style="font-family: 'Oswald', 'Montserrat', Arial, sans-serif; font-size: 2.8rem; font-weight: bold; color: #e53e3e; margin-bottom: 8px; letter-spacing: 2px;">Conócenos</h2>
        <p style="font-size: 1.25rem; color: #e53e3e; font-weight: 500;">La caja que encaja con tu producto</p>
      </div>
    </div>
    <div class="row justify-content-center align-items-stretch" style="margin-bottom: 40px; gap: 32px;">
      @php $hayDatos = isset($datos) && $datos->count() > 0; @endphp
      @if($hayDatos)
        @foreach($datos->sortBy('orden') as $dato)
        <div class="col-md-5 col-lg-4 d-flex align-items-stretch">
          <div class="card shadow-sm border-0 w-100" style="border-radius: 18px; background: #fff; padding: 32px 24px; margin-bottom: 0;">
            <div class="text-center mb-3">
              @if($dato->imagen)
                <img src="{{ asset($dato->imagen) }}" alt="{{ $dato->titulo }}" style="height: 70px; margin-bottom: 12px;">
              @elseif($dato->icono)
                <span style="font-size: 3.5rem; color: #e53e3e;"><i class="fas {{ $dato->icono }}"></i></span>
              @endif
            </div>
            <h3 style="font-family: 'Oswald', 'Montserrat', Arial, sans-serif; font-size: 2.1rem; font-weight: bold; color: #e53e3e; margin-bottom: 14px; letter-spacing: 1px;">{{ $dato->titulo }}</h3>
            <p style="font-size: 1.15rem; color: #222; line-height: 1.7; margin-bottom: 0; font-family: 'Montserrat', Arial, sans-serif;">{{ $dato->descripcion }}</p>
            @if($dato->tipo == 'valores')
              <ul style="font-size: 1.05rem; color: #e53e3e; margin-top: 16px; font-weight: 500;">
                <li>Compromiso</li>
                <li>Innovación</li>
                <li>Calidad</li>
                <li>Confianza</li>
              </ul>
            @endif
            @if($dato->tipo == 'historia')
              <a href="#" class="btn1 mt-3" style="font-family: 'Oswald', 'Montserrat', Arial, sans-serif; font-size: 1.1rem; font-weight: bold; background: #fff; color: #e53e3e; border-radius: 10px; padding: 12px 28px; box-shadow: 0 2px 12px rgba(0,0,0,0.12); border: 2px solid #e53e3e;">
                <i class="fas fa-book" style="color: #e53e3e;"></i> Leer historia
              </a>
            @endif
          </div>
        </div>
        @endforeach
      @else
        <div class="col-md-5 col-lg-4 d-flex align-items-stretch">
          <div class="card shadow-sm border-0 w-100" style="border-radius: 18px; background: #fff; padding: 32px 24px; margin-bottom: 0;">
            <div class="text-center mb-3">
              <img src="img/mikel.png" alt="Vision" style="height: 70px; margin-bottom: 12px;">
            </div>
            <h3 style="font-family: 'Oswald', 'Montserrat', Arial, sans-serif; font-size: 2.1rem; font-weight: bold; color: #e53e3e; margin-bottom: 14px; letter-spacing: 1px;">Visión</h3>
            <p style="font-size: 1.15rem; color: #222; line-height: 1.7; margin-bottom: 0; font-family: 'Montserrat', Arial, sans-serif;">Mantener el buen reconocimiento logrado en el mercado por nuestro cumplimiento y calidad en cada producto y servicio. Fortalecer los vínculos comerciales con nuestros clientes de modo que encuentren en nosotros un aliado permanente y completamente fiable</p>
          </div>
        </div>
        <div class="col-md-5 col-lg-4 d-flex align-items-stretch">
          <div class="card shadow-sm border-0 w-100" style="border-radius: 18px; background: #fff; padding: 32px 24px; margin-bottom: 0;">
            <div class="text-center mb-3">
              <img src="img/empresa_minimalista.svg" alt="Mision" style="height: 70px; margin-bottom: 12px;">
            </div>
            <h3 style="font-family: 'Oswald', 'Montserrat', Arial, sans-serif; font-size: 2.1rem; font-weight: bold; color: #e53e3e; margin-bottom: 14px; letter-spacing: 1px;">Misión</h3>
            <p style="font-size: 1.15rem; color: #222; line-height: 1.7; margin-bottom: 0; font-family: 'Montserrat', Arial, sans-serif;">Ofrecer cada día un mejor servicio, atención y calidad en todos nuestros productos y servicios, ésto, con un excelente trato personalizado a nuestros clientes que redunde en un mejor costo y tiempo de entrega.</p>
          </div>
        </div>
      @endif
    </div>
    <div class="row align-items-center mt-5">
      <div class="col-md-6">
        <div class="img-box" style="padding: 24px; background: #fff; border-radius: 18px; box-shadow: 0 2px 16px rgba(0,0,0,0.12);">
          <img src="img/equipo.jpg" alt="Equipo Mikelcajas" style="max-width:100%;height:auto; border-radius: 12px;">
        </div>
      </div>
      <div class="col-md-6">
        <div class="detail-box" style="padding: 36px 44px; background: #fff; border-radius: 18px; box-shadow: 0 2px 16px rgba(0,0,0,0.10);">
          <h2 style="font-family: 'Oswald', 'Montserrat', Arial, sans-serif; font-size: 2.3rem; font-weight: bold; color: #e53e3e; margin-bottom: 18px; letter-spacing: 1px;">Nuestro Compromiso</h2>
          <ul style="font-family: 'Montserrat', Arial, sans-serif; font-size: 1.18rem; color: #333; line-height: 1.7; margin-bottom: 24px;">
            <li>Soluciones empresariales personalizadas.</li>
            <li>Innovación constante en empaques.</li>
            <li>Calidad garantizada en cada producto.</li>
            <li>Atención y asesoría profesional.</li>
          </ul>
          <a href="/Tienda" class="btn1" style="font-family: 'Oswald', 'Montserrat', Arial, sans-serif; font-size: 1.15rem; font-weight: bold; background: #fff; color: #e53e3e; border-radius: 10px; padding: 14px 32px; box-shadow: 0 2px 12px rgba(0,0,0,0.12); border: 2px solid #e53e3e;">
            <i class="fas fa-box" style="color: #e53e3e;"></i> Ver productos
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection