@extends('web.plantilla')
@section('contenido')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card border-0 shadow-lg" style="border-radius:18px; background:#e53e3e;">
                <div class="card-header text-white text-center" style="background:transparent; border-radius:18px 18px 0 0; border-bottom:none;">
                    <h3 class="mb-0" style="font-weight:700; letter-spacing:1px; font-size:2rem; color:#fff;">Contáctanos</h3>
                </div>
                <div class="card-body" style="background:#fff; border-radius:0 0 18px 18px;">
                    @if(session('msg'))
                        <div class="alert alert-success text-center" style="font-size:1.1rem; font-weight:500; border-radius:8px;">
                            {{ session('msg') }}<br>
                            Pronto nos vamos a comunicar con usted.
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-md-6">
                            <form method="POST" action="/contacto" style="margin-top:18px;">
                                @csrf
                                <div class="mb-3">
                                    <label for="nombre" class="form-label" style="font-weight:600; color:#e53e3e;">Nombre</label>
                                    <input type="text" class="form-control" id="nombre" name="nombre" required placeholder="Tu nombre" style="border-radius:8px; border:1.5px solid #e53e3e; font-size:16px;">
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label" style="font-weight:600; color:#e53e3e;">Correo electrónico</label>
                                    <input type="email" class="form-control" id="email" name="email" required placeholder="ejemplo@empresa.com" style="border-radius:8px; border:1.5px solid #e53e3e; font-size:16px;">
                                </div>
                                <div class="mb-3">
                                    <label for="telefono" class="form-label" style="font-weight:600; color:#e53e3e;">Teléfono</label>
                                    <div class="input-group">
                                        <select class="form-select" name="indicativo" id="indicativo" style="max-width:110px; border-radius:8px 0 0 8px; border:1.5px solid #e53e3e; font-size:16px;">
                                            <option value="+57">🇨🇴 +57</option>
                                            <option value="+54">🇦🇷 +54</option>
                                            <option value="+34">🇪🇸 +34</option>
                                            <option value="+1">🇺🇸 +1</option>
                                            <option value="+52">🇲🇽 +52</option>
                                            <option value="+51">🇵🇪 +51</option>
                                            <option value="+55">🇧🇷 +55</option>
                                            <option value="+56">🇨🇱 +56</option>
                                            <option value="+49">🇩🇪 +49</option>
                                            <option value="+33">🇫🇷 +33</option>
                                            <option value="+44">🇬🇧 +44</option>
                                            <option value="+39">🇮🇹 +39</option>
                                            <option value="+7">🇷🇺 +7</option>
                                            <option value="+81">🇯🇵 +81</option>
                                            <option value="+86">🇨🇳 +86</option>
                                            <option value="+91">🇮🇳 +91</option>
                                            <!-- Agrega más países si lo deseas -->
                                        </select>
                                        <input type="text" class="form-control" id="telefono" name="telefono" placeholder="Tu teléfono" style="border-radius:0 8px 8px 0; border:1.5px solid #e53e3e; font-size:16px;">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="mensaje" class="form-label" style="font-weight:600; color:#e53e3e;">Mensaje</label>
                                    <textarea class="form-control" id="mensaje" name="mensaje" rows="5" required placeholder="Escribe tu mensaje" style="border-radius:8px; border:1.5px solid #e53e3e; font-size:16px;"></textarea>
                                </div>
                                <button type="submit" class="btn w-100" style="background:#e53e3e; color:#fff; font-weight:600; font-size:18px; border-radius:8px; border:none; box-shadow:0 2px 8px rgba(229,62,62,0.08);">
                                    <i class="fa fa-paper-plane"></i> Enviar Mensaje
                                </button>
                            </form>
                        </div>
                        <div class="col-md-6 d-flex align-items-center justify-content-center">
                            <div style="width:100%; min-height:320px; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(229,62,62,0.08);">
                                <iframe width="100%" height="320" frameborder="0" style="border:0" allowfullscreen
                                    src="https://www.google.com/maps?q=calle+4d+%2367-18+Bogota+Pradera&output=embed">
                                </iframe>
                                <div style="text-align:center; margin-top:8px; color:#e53e3e; font-weight:600;">
                                    <i class="fa fa-map-marker-alt"></i> Calle 4d #67-18, Bogotá, Pradera
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
