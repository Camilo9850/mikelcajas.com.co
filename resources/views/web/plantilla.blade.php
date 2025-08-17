<!DOCTYPE html>
<html lang="es">

<head>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Playfair+Display:wght@500;700&display=swap" rel="stylesheet">
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="keywords" content="@yield('meta_keywords', 'cajas, empaques, cartón, porta pizza, porta perro, porta hamburguesa, comidas rapidas empaque')" />
  <meta name="description" content="@yield('meta_description', 'Somos una empresa comercializadora y fabricante de empaques de cartón.')" />
  <meta name="author" content="@yield('meta_author', 'mikelcajas')" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="shortcut icon" href="{{ asset('img/mikel.png') }}" type="">
  <title>Mikelcajas</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" type="text/css" href="{{ asset('web/css/bootstrap.css') }}" />
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />

  <!-- Custom CSS -->
  <link href="{{ asset('web/css/style.css') }}" rel="stylesheet" />
  <link href="{{ asset('web/css/responsive.css') }}" rel="stylesheet" />

  <style>
    /* Fondo principal en lugar de imagen */
    .hero_area {
      background: url('{{ asset("web/images/fondo-principal.jpg") }}') center center/cover no-repeat;
      min-height: 450px;
      position: relative;
    }

    .header_section, .custom_nav-container, .navbar {
      background-color: #e53e3e !important;
    }

    .custom_nav-container .navbar-nav .nav-link {
      color: #fff !important;
    }

    .user_option a {
      color: #fff !important;
    }

    .footer_section {
      background-color: #e53e3e !important;
      color: #fff;
    }

    .footer_social a {
      background-color: transparent !important;
      color: #fff !important;
      border-radius: 50%;
      border: 2px solid #fff;
      width: 40px;
      height: 40px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin: 0 4px;
      transition: background 0.2s, color 0.2s;
    }

    .footer_social a:hover {
      background-color: #fff !important;
      color: #e53e3e !important;
      border-color: #e53e3e;
    }
  </style>
</head>

<body class="sub_page">
  <div class="hero_area">
    <header class="header_section">
      <div class="container">
        <nav class="navbar navbar-expand-lg custom_nav-container">
          <a class="navbar-brand" href="/" style="background:#fff;border-radius:12px;padding:6px;display:inline-block;">
            <img src="{{ asset('img/mikel.png') }}" alt="Mikel" style="height:40px; width:auto;">
          </a>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mx-auto">
              <li class="nav-item"><a class="nav-link" href="/">Inicio</a></li>
              <li class="nav-item"><a class="nav-link" href="/Tienda">Tienda</a></li>
              <li class="nav-item"><a class="nav-link" href="/nosotros">Nosotros</a></li>
              <li class="nav-item"><a class="nav-link" href="/contacto">Contacto</a></li>
              <li class="nav-item"><a class="nav-link" href="{{ route('blog.index') }}">Blog</a></li>
            </ul>
            <div class="user_option">
              <a href="/mi-cuenta" class="user_link"><i class="fa fa-user"></i></a>
              <a href="/carrito" class="cart_link"><i class="fa fa-shopping-cart"></i></a>
              @if(Session::get('idCliente'))
              <span style="margin-right:12px;font-weight:bold;color:#e53e3e;background:#fff;padding:6px 18px;border-radius:8px;">
                Bienvenido, {{ Session::get('nombreCliente') }}
              </span>
              <a href="/salir" class="order_online">
                <span style="display:inline-flex;align-items:center;gap:6px;background:#ffbe33;color:#e53e3e;padding:5px 12px;border-radius:18px;">
                  <i class="fas fa-door-open"></i> Cerrar Sesión
                </span>
              </a>
              @else
              <a href="/login" class="order_online">Ingresar</a>
              @endif
            </div>
          </div>
        </nav>
      </div>
    </header>
    @yield("banner")
  </div>

  @yield("contenido")

  <!-- Footer -->
  <footer class="footer_section">
    <div class="container">
      <div class="row">
        <div class="col-md-4 footer-col">
          <div class="footer_contact">
            <div class="contact_link_box">
             <h4 style="font-family: 'Montserrat', cursive; font-size: 2rem; color: #fff; letter-spacing: 1px; text-shadow: 0 2px 8px rgba(229,62,62,0.18); margin-bottom: 18px;">
            <i class="fas fa-map-marker-alt" style="color:#ffbe33;margin-right:8px;"></i> Nuestras sucursales
          </h4>
              @if(isset($aSucursales) && is_array($aSucursales) && count($aSucursales) > 0)
                <div id="footer-sucursal-carousel" style="position: relative; min-height: 170px;">
                  <button id="footer-prev" type="button" style="position: absolute; left: -30px; top: 60px; background: none; border: none; color: #fff; font-size: 28px;">
                    <i class="fa fa-chevron-left"></i>
                  </button>
                  <div id="footer-sucursal-content"></div>
                <div id="footer-sucursal-slider" class="mt-3"></div>
                <script>
                  window.footerSucursales = @json($aSucursales);
                </script>
                  <button id="footer-next" type="button" style="position: absolute; right: -30px; top: 60px; background: none; border: none; color: #fff; font-size: 28px;">
                    <i class="fa fa-chevron-right"></i>
                  </button>
                </div>
              @else
                <div>No hay sucursales disponibles.</div>
              @endif
            </div>
          </div>
        </div>
        <div class="col-md-4 footer-col">
          <div class="footer_detail">
            <a href="" class="footer-logo" style="background:#fff;border-radius:12px;padding:6px;display:inline-block;box-shadow:0 2px 8px rgba(0,0,0,0.12);">
              <img src="{{ asset('img/mikel.png') }}" alt="Mikel" style="height:35px;width:auto;display:block;margin:0 auto;">
            </a>
            <p>Soluciones empresariales personalizadas. Innovación constante en empaques. Calidad garantizada. Atención profesional.</p>
            <div class="footer_social">
              <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
              <a href="https://www.instagram.com/mikel.cajas/" target="_blank"><i class="fab fa-instagram"></i></a>
            </div>
          </div>
        </div>
        <div class="col-md-4 footer-col">
          <h4 style="font-family: 'Montserrat', cursive; font-size: 2rem; color: #fff; letter-spacing: 1px; text-shadow: 0 2px 8px rgba(229,62,62,0.18); margin-bottom: 18px;">
            <i class="fas fa-map-marker-alt" style="color:#ffbe33;margin-right:8px;"></i> Horarios
          </h4>
          @if(isset($aSucursales) && is_array($aSucursales) && count($aSucursales) > 0)
              <div id="footer-horario-carousel" style="position: relative; min-height: 110px;">
                <button id="footer-horario-prev" type="button" style="position: absolute; left: -30px; top: 40px; background: none; border: none; color: #fff; font-size: 22px;">
                  <i class="fa fa-chevron-left"></i>
                </button>
                <div id="footer-horario-slider"></div>
                <button id="footer-horario-next" type="button" style="position: absolute; right: -30px; top: 40px; background: none; border: none; color: #fff; font-size: 22px;">
                  <i class="fa fa-chevron-right"></i>
                </button>
              </div>
              <script>
                window.footerSucursales = window.footerSucursales || @json($aSucursales);
              </script>
          @else
            <p>de lunes a viernes</p>
            <p>7.00 Am 5.00 Pm</p>
          @endif
        </div>
      </div>
      <div class="footer-info">
        <p>&copy; <span id="displayYear"></span> All Rights Reserved By Mikelcajas</p>
      </div>
    </div>
  </footer>

  @include('web.chatwidget')

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script>
    $(function() {
      var sucursales = window.footerSucursales || [];
      var idx = 0;
      function renderSucursal(i) {
        if (!sucursales.length) return;
        var s = sucursales[i];
        var html = '<div class="p-2 text-left">'+
          '<strong>'+s.nombre+'</strong><br>'+s.direccion+'<br>'+
          'Tel: '+s.telefono+'<br>'+
          'Email: '+s.email+'<br>'+
          'Ciudad: '+s.ciudad+'</div>';
        $('#footer-sucursal-slider').html(html);
      }
      renderSucursal(idx);
      $('#footer-prev').on('click', function(){
        idx = (idx-1+sucursales.length)%sucursales.length;
        renderSucursal(idx);
      });
      $('#footer-next').on('click', function(){
        idx = (idx+1)%sucursales.length;
        renderSucursal(idx);
      });
        // Slider dinámico de horarios
        var horarioIdx = 0;
        function renderHorario(i) {
          if (!sucursales.length) return;
          var s = sucursales[i];
          var horarios = (s.horarios && s.horarios.length) ? s.horarios : [{dia: 'lunes', hora: '7.00 Am - 5.00 Pm'}];
          var horarios = (s.horarios && s.horarios.length) ? s.horarios : [{dia: 'martes', hora: '7.00 Am - 5.00 Pm'}];
          var horarios = (s.horarios && s.horarios.length) ? s.horarios : [{dia: 'miercoles', hora: '7.00 Am - 5.00 Pm'}];
            var horarios = (s.horarios && s.horarios.length) ? s.horarios : [{dia: 'jueves', hora: '7.00 Am - 5.00 Pm'}];
              var horarios = (s.horarios && s.horarios.length) ? s.horarios : [{dia: 'viernes', hora: '7.00 Am - 5.00 Pm'}];
             
          horarios.push({dia: 'jueves', hora: '7.00 Am - 5.00 Pm'});
          horarios.push({dia: 'viernes', hora: '7.00 Am - 5.00 Pm'});
          horarios.push({dia: 'sabado', hora: '7.00 Am - 2.00 Pm'});
          var html = '<div class="p-2 text-left">'+
            '<strong>'+s.nombre+'</strong><br>';
          horarios.forEach(function(h){
            html += '<span style="font-weight:bold;">'+h.dia+':</span> '+h.hora+'<br>';
          });
          html += '</div>';
          $('#footer-horario-slider').html(html);
        }
        renderHorario(horarioIdx);
        $('#footer-horario-prev').on('click', function(){
          horarioIdx = (horarioIdx-1+sucursales.length)%sucursales.length;
          renderHorario(horarioIdx);
        });
        $('#footer-horario-next').on('click', function(){
          horarioIdx = (horarioIdx+1)%sucursales.length;
          renderHorario(horarioIdx);
        });
    });
  </script>
  <script>
    $(document).ready(function() {
      var $grid = $('.grid').isotope({
        itemSelector: '.all',
        layoutMode: 'fitRows'
      });
      $('.filtro-btn').off('click').on('click', function(){
        var categoria = $(this).text().trim();
        var idCategoria = $(this).data('id');
        var idProducto = $(this).data('producto') || '';
        $('#inputCategoria').val(categoria);
        $('#inputIdCategoria').val(idCategoria);
        $('#inputIdProducto').val(idProducto);
        $('#formFiltro').submit();
      });
    });
  </script>
</body>
</html>
