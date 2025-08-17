@extends("web.plantilla")
@php use Illuminate\Support\Str; @endphp

@section("contenido")

@if(Session::has('msg'))
  @php $msg = Session::get('msg'); @endphp
  @if(!empty($msg['MSG']))
    <div class="alert {{ $msg['ESTADO'] == MSG_SUCCESS ? 'alert-success' : 'alert-danger' }} shadow-lg border-0 mb-4"
      role="alert"
      style="font-size:1.05rem; background:#f0fdf4; color:#166534; font-weight:600; border-radius:12px; padding:12px 20px;">
      <i class="fa fa-check-circle me-2" style="font-size:1.4rem; color:#22c55e;"></i>
      {{ $msg['MSG'] }}
    </div>
  @endif
@endif

<section class="food_section layout_padding" style="background:#f9fafb;">
  <div class="container">

    <!-- Título -->
    <div class="heading_container heading_center mb-5" data-aos="fade-down">
      <h2 style="font-family:'Poppins', system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif; font-size:2.6rem; font-weight:800; color:#111827;">
        🛒 Nuestro Catálogo
      </h2>
      <p style="color:#6b7280; font-size:1.08rem; margin-top:.25rem;">
        Explora, filtra y añade tus favoritos al carrito
      </p>
    </div>

    <!-- Filtros -->
    <form id="formFiltro" method="GET" action="{{ route('Tienda') }}">
      <input type="hidden" name="categoria" id="inputCategoria">
      <input type="hidden" name="id_categoria" id="inputIdCategoria">

      <div class="d-flex justify-content-center flex-wrap gap-2 gap-md-3 mb-5" data-aos="fade-up">
        <button type="button" class="btn filtro-btn active"
          data-filter="*" data-id="todos"
          style="border-radius:9999px; padding:10px 18px; font-size:0.98rem; background:#fff; color:#111827; border:1px solid #d1d5db; transition:.25s;">
          Todos
        </button>

        @foreach ($aCategorias as $categoria)
          <button type="button" class="btn filtro-btn"
            data-filter=".burger-{{ Str::slug($categoria->nombre) }}"
            data-id="{{ $categoria->idcategoria }}"
            style="border-radius:9999px; padding:10px 18px; font-size:0.98rem; background:#fff; color:#111827; border:1px solid #d1d5db; transition:.25s;">
            {{ $categoria->nombre }}
          </button>
        @endforeach
      </div>
    </form>

    <!-- Productos -->
    <div class="filters-content">
      <div class="row grid">
        @foreach ($aProductos as $producto)
          <div class="col-sm-6 col-lg-4 all burger-{{ Str::slug($producto->nombre_categoria) }}"
               data-aos="zoom-in" data-aos-delay="{{ min($loop->index * 60, 360) }}">
            <div class="card shadow-lg border-0 mb-4 h-100 rounded-4 overflow-hidden product-card"
                 style="background:#ffffff; transition:transform .25s ease, box-shadow .25s ease;">

              <!-- Media -->
              <div class="d-flex justify-content-center align-items-center bg-light-subtle p-4" style="height:210px;">
                <img
                  src="{{ $producto->imagen ? asset('files/' . $producto->imagen) : asset('web/images/f1.png') }}"
                  alt="{{ $producto->nombre }}"
                  class="img-fluid product-img"
                  loading="lazy"
                  style="max-width:170px; max-height:170px; object-fit:cover; border-radius:14px; transition:transform .4s ease;">
              </div>

              <!-- Info -->
              <div class="card-body text-center px-4 pb-4">
                <h5 class="fw-bold mb-1" style="color:#111827;">{{ $producto->nombre }}</h5>
                <p class="text-muted small mb-3" style="min-height:42px;">{{ $producto->descripcion }}</p>
                <div class="d-flex justify-content-center align-items-baseline gap-2 mb-3">
                  <span class="badge rounded-pill text-bg-light px-3 py-2" style="font-weight:600;">
                    {{ $producto->nombre_categoria }}
                  </span>
                  <h5 class="fw-bold text-success mb-0">${{ number_format($producto->precio, 0, ',', '.') }}</h5>
                </div>

                <!-- Acciones -->
                <form action="/carrito/nuevo/{{ $producto->idproducto }}" method="POST"
                      class="d-flex justify-content-center align-items-center gap-2 js-add-to-cart">
                  @csrf
                  <input type="number" name="txtCantidad" value="1" min="1"
                         class="form-control text-center"
                         style="width:80px; font-size:0.95rem; border-radius:10px;">
                  <button type="submit" class="btn btn-warning px-3 py-2 rounded-pill shadow-sm d-flex align-items-center gap-2">
                    <i class="fa fa-shopping-cart"></i> <span>Añadir</span>
                  </button>
                </form>

                <a href="/producto/ver/{{ $producto->idproducto }}" class="btn btn-dark w-100 mt-3 rounded-pill shadow-sm">
                  Ver producto
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>

    <!-- Ver más (opcional) -->
    <div class="text-center mt-4" data-aos="fade-up">
      <a href="#" class="btn btn-lg btn-outline-dark px-5 py-2 rounded-pill shadow-sm">Ver más</a>
    </div>
  </div>
</section>

<!-- ======== Estilos extra ======== -->
<style>
  .product-card:hover { transform: translateY(-6px); box-shadow: 0 12px 26px rgba(0,0,0,0.12); }
  .product-card:hover .product-img { transform: scale(1.06); }
  .filtro-btn.active { background:#111827 !important; color:#fff !important; border-color:#111827 !important; }
  .filtro-btn:not(.active):hover { border-color:#9ca3af; transform: translateY(-1px); }
  .bg-light-subtle { background:#f6f7f9; }
</style>

<!-- ======== Librerías (AOS / Isotope / SweetAlert2) ======== -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js" defer></script>
<script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>

<!-- ======== Scripts de página ======== -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    // Animaciones on scroll
    if (window.AOS) AOS.init({ duration: 800, once: true });

    // Isotope (con fallback)
    let iso = null;
    const grid = document.querySelector('.grid');
    if (window.Isotope && grid) {
      iso = new Isotope(grid, {
        itemSelector: '.all',
        layoutMode: 'fitRows',
        transitionDuration: '0.35s'
      });
    }

    // Botones de filtro
    document.querySelectorAll('.filtro-btn').forEach(btn => {
      btn.addEventListener('click', e => {
        e.preventDefault();
        document.querySelectorAll('.filtro-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const filter = btn.getAttribute('data-filter');
        const idCat  = btn.getAttribute('data-id');

        // Mantener el formulario sincronizado (por si refrescas / compartes URL)
        document.getElementById('inputCategoria').value   = filter;
        document.getElementById('inputIdCategoria').value = idCat;

        if (iso) {
          iso.arrange({ filter: filter });
        } else {
          // Fallback simple sin Isotope
          document.querySelectorAll('.grid .all').forEach(el => {
            if (filter === '*' || el.classList.contains(filter.replace('.', ''))) {
              el.style.display = '';
            } else {
              el.style.display = 'none';
            }
          });
        }
      });
    });

    // AJAX: añadir al carrito con toast
    document.querySelectorAll('form.js-add-to-cart').forEach(form => {
      form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const action = form.getAttribute('action');
        const fd = new FormData(form);

        // Tomar CSRF desde el propio form
        const csrf = form.querySelector('input[name="_token"]')?.value || '';

        try {
          const res = await fetch(action, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf },
            body: fd
          });

          // Si el backend devuelve JSON, úsalo; si no, asumimos 200 = ok
          let ok = res.ok;
          let payload = {};
          try { payload = await res.json(); } catch (_) {}

          if (ok) {
            if (window.Swal) {
              Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: (payload.MSG ?? 'Producto agregado al carrito'),
                showConfirmButton: false,
                timer: 1600,
                timerProgressBar: true
              });
            } else {
              alert(payload.MSG ?? 'Producto agregado al carrito');
            }
          } else {
            throw new Error(payload.MSG || 'No se pudo agregar al carrito');
          }
        } catch (err) {
          if (window.Swal) {
            Swal.fire({
              icon: 'error',
              title: 'Ups…',
              text: err.message || 'Error inesperado al agregar',
            });
          } else {
            alert(err.message || 'Error inesperado al agregar');
          }
        }
      });
    });
  });
</script>

@endsection
