<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $producto->nombre ?? 'Producto' }}</title>

  <!-- Bootstrap y FontAwesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background: #f0f2f5;
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
    }

    .producto-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      padding: 40px 20px;
      min-height: 100vh;
      position: relative;
    }

    .btn-volver {
      position: absolute;
      top: 20px;
      left: 20px;
      background: #111827;
      color: #FFD600;
      padding: 10px 18px;
      border-radius: 12px;
      font-weight: 600;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 8px;
      transition: all 0.3s ease;
      z-index: 10;
    }

    .btn-volver:hover {
      background: #1f2937;
      color: #fff;
    }

    .imagenes-producto {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      justify-content: center;
      margin-top: 60px;
    }

    .imagenes-producto img {
      max-width: 45vw;
      max-height: 70vh;
      border-radius: 20px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.2);
      transform: scale(0.8);
      opacity: 0;
      animation: zoomFade 0.6s forwards;
      transition: transform 0.3s ease;
    }

    .imagenes-producto img:hover {
      transform: scale(1.05);
    }

    @keyframes zoomFade {
      to {
        transform: scale(1);
        opacity: 1;
      }
    }

    .info-producto {
      text-align: center;
      margin-top: 30px;
      max-width: 600px;
    }

    .info-producto h2 {
      font-size: 2rem;
      font-weight: 800;
      color: #111827;
      margin-bottom: 10px;
    }

    .info-producto p {
      font-size: 1rem;
      color: #4b5563;
      margin-bottom: 15px;
    }

    .info-producto .precio {
      font-size: 1.5rem;
      font-weight: 700;
      color: #16a34a;
    }
  </style>
</head>
<body>

@if(isset($producto))
  <div class="producto-container">
    <a href="{{ url()->previous() }}" class="btn-volver">
      <i class="fa fa-arrow-left"></i> Volver
    </a>

    <div class="imagenes-producto">
      @php
        $imagenes = [];
        if($producto->imagen) $imagenes[] = $producto->imagen;
        if(isset($producto->imagen2) && $producto->imagen2) $imagenes[] = $producto->imagen2;
      @endphp

      @foreach($imagenes as $img)
        <img src="{{ asset('files/' . $img) }}" alt="{{ $producto->nombre }}">
      @endforeach
    </div>

    <div class="info-producto">
      <h2>{{ $producto->nombre }}</h2>
      <p>{{ $producto->descripcion }}</p>
      <div class="precio">${{ number_format($producto->precio, 0, ',', '.') }}</div>
    </div>
  </div>
@else
  <div class="alert alert-danger text-center mt-5">No se encontró el producto.</div>
@endif

</body>
</html>
