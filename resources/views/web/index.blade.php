@section('head')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<style>
  .slider_section .carousel-inner .carousel-item {
    animation: fadeIn 1.2s;
  }
  .detail-box {
    animation: fadeInLeft 1.2s;
  }
  .img-box img {
    animation: zoomIn 1.2s;
  }
  .btn1 {
    transition: transform 0.3s, box-shadow 0.3s;
  }
  .btn1:hover {
    transform: scale(1.08);
    box-shadow: 0 4px 24px rgba(239,68,68,0.18);
    animation: heartBeat 1s;
  }
  .slider_section {
    background: linear-gradient(135deg, #ef4444 0%, #f5f7fa 100%);
    padding-bottom: 40px;
  }
</style>
@endsection

@section('meta_title', 'Inicio | Mikelcajas')
@section('meta_description', 'Empaques empresariales y personalizados para todo tipo de productos. Más de 30 años innovando y ofreciendo calidad y confianza en el mercado.')
@section('meta_keywords', 'empaques, cajas, cartón, personalizados, mikelcajas, empresa, calidad, innovación')
@section('og_title', 'Inicio | Mikelcajas')
@section('og_description', 'Empaques empresariales y personalizados para todo tipo de productos. Más de 30 años innovando y ofreciendo calidad y confianza en el mercado.')
@section('og_image', asset('img/mikel.png'))
@section('twitter_title', 'Inicio | Mikelcajas')
@section('twitter_description', 'Empaques empresariales y personalizados para todo tipo de productos.')
@section('twitter_image', asset('img/mikel.png'))

@extends('web.plantilla')

@section('banner')
@if(Session::has('mensajeBienvenida'))
  <div class="alert-bienvenida animate__animated animate__bounceInDown animate__delay-1s">
    <span class="icon-bienvenida animate__animated animate__tada animate__delay-2s"><i class="fas fa-smile-beam"></i></span>
    <span class="texto-bienvenida">{{ Session::get('mensajeBienvenida') }}</span>
  </div>
  <style>
    .alert-bienvenida {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 16px;
      margin: 32px auto 0 auto;
      padding: 18px 36px;
      background: linear-gradient(90deg, #ef4444 80%, #fff 100%);
      color: #fff;
      border-radius: 18px;
      box-shadow: 0 4px 24px rgba(239,68,68,0.18);
      font-size: 1.7rem;
      font-weight: bold;
      max-width: 520px;
      border: 2px solid #fff;
      letter-spacing: 1px;
    }
    .icon-bienvenida {
      font-size: 2.3rem;
      color: #ffd600;
      background: #fff;
      border-radius: 50%;
      padding: 8px;
      box-shadow: 0 2px 8px rgba(239,68,68,0.10);
    }
    .texto-bienvenida {
      color: #fff;
      font-family: 'Montserrat', Arial, sans-serif;
    }
  </style>
@endif
<!-- slider section -->
<section class="slider_section ">
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Animación de entrada para cada banner
  document.querySelectorAll('.carousel-item').forEach(function(item, idx) {
    item.classList.add('animate__animated', idx % 2 === 0 ? 'animate__fadeInLeft' : 'animate__fadeInRight');
    item.style.animationDelay = (idx * 0.5) + 's';
  });
  // Animación de los títulos
  document.querySelectorAll('.detail-box h1').forEach(function(title, idx) {
    title.classList.add('animate__animated', 'animate__rubberBand');
    title.style.animationDelay = (0.7 + idx * 0.3) + 's';
  });
  // Animación de los párrafos
  document.querySelectorAll('.detail-box p').forEach(function(p, idx) {
    p.classList.add('animate__animated', 'animate__fadeInUp');
    p.style.animationDelay = (1 + idx * 0.3) + 's';
  });
  // Animación de los botones
  document.querySelectorAll('.btn1').forEach(function(btn, idx) {
    btn.classList.add('animate__animated', 'animate__pulse', 'animate__infinite');
    btn.style.animationDelay = (1.2 + idx * 0.2) + 's';
  });
});
</script>
  <div id="customCarousel1" class="carousel slide animate__animated animate__fadeIn" data-ride="carousel">
    <div class="carousel-inner">
  <div class="carousel-item active animate__animated animate__fadeInDown">
        <div class="container">
          <div class="row align-items-center" style="background: linear-gradient(90deg, #e53e3e 60%, #fff 100%); border-radius: 22px; box-shadow: 0 6px 32px rgba(0,0,0,0.15); padding: 40px 0; border: 3px solid #e53e3e;">
            <div class="col-md-7 col-lg-6">
              <div class="detail-box" style="padding: 32px 40px;">
                <div class="animate__animated animate__fadeInLeft" style="display: flex; align-items: center; gap: 20px; margin-bottom: 18px;">
                  <span style="font-size: 3rem; color: #fff;">
                    <i class="fas fa-box"></i>
                  </span>
                  <h1 style="font-family: 'Oswald', 'Montserrat', Arial, sans-serif; font-size: 3.2rem; font-weight: bold; letter-spacing: 2px; color: #fff; text-shadow: 2px 2px 10px #e53e3e; margin: 0;">
                    Mikelcajas
                  </h1>
                </div>
                <p style="font-family: 'Montserrat', Arial, sans-serif; font-size: 1.35rem; font-weight: 500; color: #fff; text-shadow: 1px 1px 6px #e53e3e; line-height: 1.8; margin-bottom: 28px;">
                  <span style="color:#ffd600;font-weight:bold;">Empaques empresariales y personalizados</span> para todo tipo de productos.<br>
                  <span style="color:#ffd600;font-weight:bold;">Más de 30 años</span> innovando y ofreciendo <span style="color:#ffd600;font-weight:bold;">calidad y confianza</span> en el mercado.
                </p>
                <div class="btn-box">
                  <a href="/Tienda" class="btn1" style="font-family: 'Oswald', 'Montserrat', Arial, sans-serif; font-size: 1.3rem; font-weight: bold; letter-spacing: 1px; background: #fff; color: #e53e3e; border-radius: 10px; padding: 14px 36px; box-shadow: 0 2px 12px rgba(0,0,0,0.12); border: 2px solid #e53e3e;">
                    <i class="fas fa-shopping-cart" style="color: #e53e3e;"></i> Cotiza tu empaque
                  </a>
                </div>
              </div>
            </div>
            <div class="col-md-5 col-lg-6">
              <div class="img-box" style="padding: 20px;">
                <img src="img/mikel.png" alt="Banner Empresarial Mikelcajas" class="animate__animated animate__zoomIn" style="max-width:100%;height:auto; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,0.12);">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="carousel-item ">
        <div class="container animate__animated animate__fadeIn">
          <div class="row align-items-center animate__animated animate__fadeInUp" style="background: linear-gradient(90deg, #e53e3e 60%, #fff 100%); border-radius: 22px; box-shadow: 0 6px 32px rgba(0,0,0,0.15); padding: 40px 0; border: 3px solid #e53e3e;">
            <div class="col-md-7 col-lg-6">
              <div class="detail-box" style="padding: 32px 40px;">
                <div class="animate__animated animate__fadeInLeft" style="display: flex; align-items: center; gap: 20px; margin-bottom: 18px;">
                  <span style="font-size: 3rem; color: #fff;">
                    <i class="fas fa-industry"></i>
                  </span>
                  <h1 style="font-family: 'Oswald', 'Montserrat', Arial, sans-serif; font-size: 3.2rem; font-weight: bold; letter-spacing: 2px; color: #fff; text-shadow: 2px 2px 10px #e53e3e; margin: 0;">
                    Fabricación Propia
                  </h1>
                </div>
                <p style="font-family: 'Montserrat', Arial, sans-serif; font-size: 1.35rem; font-weight: 500; color: #fff; text-shadow: 1px 1px 6px #e53e3e; line-height: 1.8; margin-bottom: 28px;">
                  <span style="color:#ffd600;font-weight:bold;">Control total en producción</span> para garantizar calidad y tiempos de entrega.<br>
                  <span style="color:#ffd600;font-weight:bold;">Más de 100 referencias</span> disponibles para tu empresa.
                </p>
                <div class="btn-box">
                  <a href="/Tienda" class="btn1" style="font-family: 'Oswald', 'Montserrat', Arial, sans-serif; font-size: 1.3rem; font-weight: bold; letter-spacing: 1px; background: #fff; color: #e53e3e; border-radius: 10px; padding: 14px 36px; box-shadow: 0 2px 12px rgba(0,0,0,0.12); border: 2px solid #e53e3e;">
                    <i class="fas fa-box" style="color: #e53e3e;"></i> Ver productos
                  </a>
                </div>
              </div>
            </div>
            <div class="col-md-5 col-lg-6">
              <div class="img-box" style="padding: 20px; background: #fff; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,0.12);">
                <img src="img/ejecutivo.jpg" alt="Banner Empresarial Mikelcajas" class="animate__animated animate__zoomIn" style="max-width:100%;height:auto; border-radius: 12px;">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="carousel-item">
        <div class="container animate__animated animate__fadeIn">
          <div class="row align-items-center animate__animated animate__fadeInUp" style="background: linear-gradient(90deg, #e53e3e 60%, #fff 100%); border-radius: 22px; box-shadow: 0 6px 32px rgba(0,0,0,0.15); padding: 40px 0; border: 3px solid #e53e3e;">
            <div class="col-md-7 col-lg-6">
              <div class="detail-box" style="padding: 32px 40px;">
                <div class="animate__animated animate__fadeInLeft" style="display: flex; align-items: center; gap: 20px; margin-bottom: 18px;">
                  <span style="font-size: 3rem; color: #fff;">
                    <i class="fas fa-lightbulb"></i>
                  </span>
                  <h1 style="font-family: 'Oswald', 'Montserrat', Arial, sans-serif; font-size: 3.2rem; font-weight: bold; letter-spacing: 2px; color: #fff; text-shadow: 2px 2px 10px #e53e3e; margin: 0;">
                    Innovación y Confianza
                  </h1>
                </div>
                <p style="font-family: 'Montserrat', Arial, sans-serif; font-size: 1.35rem; font-weight: 500; color: #fff; text-shadow: 1px 1px 6px #e53e3e; line-height: 1.8; margin-bottom: 28px;">
                  <span style="color:#ffd600;font-weight:bold;">Soluciones creativas</span> en empaques para tu empresa.<br>
                  <span style="color:#ffd600;font-weight:bold;">Más de 100 referencias</span> y atención personalizada.
                </p>
                <div class="btn-box">
                  <a href="/Tienda" class="btn1" style="font-family: 'Oswald', 'Montserrat', Arial, sans-serif; font-size: 1.3rem; font-weight: bold; letter-spacing: 1px; background: #fff; color: #e53e3e; border-radius: 10px; padding: 14px 36px; box-shadow: 0 2px 12px rgba(0,0,0,0.12); border: 2px solid #e53e3e;">
                    <i class="fas fa-lightbulb" style="color: #e53e3e;"></i> Contáctanos
                  </a>
                </div>
              </div>
            </div>
            <div class="col-md-5 col-lg-6">
              <div class="img-box" style="padding: 20px;">
                <img src="img/equipo.jpg" alt="Banner Empresarial Mikelcajas" class="animate__animated animate__zoomIn" style="max-width:100%;height:auto; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,0.12);">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="container">
      <ol class="carousel-indicators">
        <li data-target="#customCarousel1" data-slide-to="0" class="active"></li>
        <li data-target="#customCarousel1" data-slide-to="1"></li>
        <li data-target="#customCarousel1" data-slide-to="2"></li>
      </ol>
    </div>
  </div>

</section>
<!-- end slider section -->
@endsection

@section('contenido')
<!-- Sección empresarial de ofertas -->
<section class="offer_section layout_padding-bottom" style="background: linear-gradient(135deg, #fff 60%, #f7f7f7 100%);">
  <div class="offer_container">
    <div class="container">
      <div class="row justify-content-center align-items-stretch" style="gap: 32px;">
        <div class="col-md-5 col-lg-4 d-flex align-items-stretch">
          <div class="card shadow-sm border-0 w-100" style="border-radius: 18px; background: #fff; padding: 32px 24px; margin-bottom: 0;">
            <div class="img-box text-center mb-3">
              <img src="img/mikel.png" alt="Oferta Empresarial" style="height: 70px; margin-bottom: 12px;">
            </div>
            <h3 style="font-family: 'Oswald', 'Montserrat', Arial, sans-serif; font-size: 2rem; font-weight: bold; color: #e53e3e; margin-bottom: 14px; letter-spacing: 1px;">Soluciones Empresariales</h3>
            <p style="font-size: 1.15rem; color: #222; line-height: 1.7; margin-bottom: 18px; font-family: 'Montserrat', Arial, sans-serif;">Empaques personalizados y corporativos para tu empresa. Calidad, innovación y atención profesional en cada producto.</p>
            <a href="/Tienda" class="btn1" style="font-family: 'Oswald', 'Montserrat', Arial, sans-serif; font-size: 1.1rem; font-weight: bold; background: #fff; color: #e53e3e; border-radius: 10px; padding: 12px 28px; box-shadow: 0 2px 12px rgba(0,0,0,0.12); border: 2px solid #e53e3e;">
              <i class="fas fa-box" style="color: #e53e3e;"></i> Ver productos
            </a>
          </div>
        </div>
        <div class="col-md-5 col-lg-4 d-flex align-items-stretch">
          <div class="card shadow-sm border-0 w-100" style="border-radius: 18px; background: #fff; padding: 32px 24px; margin-bottom: 0;">
            <div class="img-box text-center mb-3">
              <img src="img/empresa_minimalista.svg" alt="Innovación Empresarial" style="height: 70px; margin-bottom: 12px;">
            </div>
            <h3 style="font-family: 'Oswald', 'Montserrat', Arial, sans-serif; font-size: 2rem; font-weight: bold; color: #e53e3e; margin-bottom: 14px; letter-spacing: 1px;">Innovación y Confianza</h3>
            <p style="font-size: 1.15rem; color: #222; line-height: 1.7; margin-bottom: 18px; font-family: 'Montserrat', Arial, sans-serif;">Más de 100 referencias y atención personalizada. Soluciones creativas en empaques para tu empresa.</p>
            <a href="#contacto" class="btn1" style="font-family: 'Oswald', 'Montserrat', Arial, sans-serif; font-size: 1.1rem; font-weight: bold; background: #fff; color: #e53e3e; border-radius: 10px; padding: 12px 28px; box-shadow: 0 2px 12px rgba(0,0,0,0.12); border: 2px solid #e53e3e;">
              <i class="fas fa-lightbulb" style="color: #e53e3e;"></i> Contáctanos
            </a>
          </div>
        </div>
        <div class="col-md-5 col-lg-4 d-flex align-items-stretch">
          <div class="card shadow-sm border-0 w-100" style="border-radius: 18px; background: #fff; padding: 32px 24px; margin-bottom: 0;">
            <div class="img-box text-center mb-3">
              <img src="img/cajas_apiladas.svg" alt="Logística Empresarial" style="height: 70px; margin-bottom: 12px;">
            </div>
            <h3 style="font-family: 'Oswald', 'Montserrat', Arial, sans-serif; font-size: 2rem; font-weight: bold; color: #e53e3e; margin-bottom: 14px; letter-spacing: 1px;">Logística y Entregas</h3>
            <p style="font-size: 1.15rem; color: #222; line-height: 1.7; margin-bottom: 18px; font-family: 'Montserrat', Arial, sans-serif;">Control total en producción y entregas puntuales. Garantía de calidad y eficiencia en cada pedido.</p>
            <a href="#contacto" class="btn1" style="font-family: 'Oswald', 'Montserrat', Arial, sans-serif; font-size: 1.1rem; font-weight: bold; background: #fff; color: #e53e3e; border-radius: 10px; padding: 12px 28px; box-shadow: 0 2px 12px rgba(0,0,0,0.12); border: 2px solid #e53e3e;">
              <i class="fas fa-truck" style="color: #e53e3e;"></i> Solicita entrega
            </a>
          </div>
        </div>
      </div>
      <div class="row justify-content-center mt-5">
        <div class="col-md-10">
          <div class="card shadow-sm border-0 w-100" style="border-radius: 18px; background: #fff; padding: 32px 32px; margin-bottom: 0;">
            <h3 style="font-family: 'Oswald', 'Montserrat', Arial, sans-serif; font-size: 2rem; font-weight: bold; color: #e53e3e; margin-bottom: 18px; letter-spacing: 1px; text-align:center;">Nuestros Valores</h3>
            <ul style="display: flex; justify-content: center; gap: 32px; list-style: none; padding: 0; margin-bottom: 0; font-size: 1.15rem; color: #e53e3e; font-weight: 500;">
              <li><i class="fas fa-handshake" style="color: #e53e3e; margin-right: 8px;"></i>Compromiso</li>
              <li><i class="fas fa-lightbulb" style="color: #e53e3e; margin-right: 8px;"></i>Innovación</li>
              <li><i class="fas fa-check-circle" style="color: #e53e3e; margin-right: 8px;"></i>Calidad</li>
              <li><i class="fas fa-user-shield" style="color: #e53e3e; margin-right: 8px;"></i>Confianza</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="row justify-content-center mt-5">
        <div class="col-md-10">
          <div class="card shadow-sm border-0 w-100" style="border-radius: 18px; background: #fff; padding: 32px 32px; margin-bottom: 0;">
            <h3 style="font-family: 'Oswald', 'Montserrat', Arial, sans-serif; font-size: 2rem; font-weight: bold; color: #e53e3e; margin-bottom: 18px; letter-spacing: 1px; text-align:center;">Testimonios</h3>
            <div style="display: flex; flex-wrap: wrap; gap: 32px; justify-content: center;">
              <div style="flex: 1 1 300px; min-width: 280px; background: #f7f7f7; border-radius: 12px; padding: 18px 22px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <p style="font-size: 1.08rem; color: #333; font-style: italic; margin-bottom: 8px;">“Excelente calidad y atención. Siempre cumplen con los tiempos de entrega.”</p>
                <span style="font-weight: bold; color: #e53e3e;">- Cliente Empresarial</span>
              </div>
              <div style="flex: 1 1 300px; min-width: 280px; background: #f7f7f7; border-radius: 12px; padding: 18px 22px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <p style="font-size: 1.08rem; color: #333; font-style: italic; margin-bottom: 8px;">“Los empaques personalizados han mejorado la imagen de mi empresa.”</p>
                <span style="font-weight: bold; color: #e53e3e;">- Gerente de Compras</span>
              </div>
              <div style="flex: 1 1 300px; min-width: 280px; background: #f7f7f7; border-radius: 12px; padding: 18px 22px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                <p style="font-size: 1.08rem; color: #333; font-style: italic; margin-bottom: 8px;">“Recomiendo Mikelcajas por su innovación y profesionalismo.”</p>
                <span style="font-weight: bold; color: #e53e3e;">- Directora de Operaciones</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Fin sección empresarial de ofertas -->
@endsection