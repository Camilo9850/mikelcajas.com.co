@extends('plantilla')
@section('titulo', isset($titulo) ? $titulo : 'Nuevo Contacto')
@section('contenido')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="page-title mb-3">
                <h2 style="color:#c62828; font-weight:700; border-bottom:2px solid #c62828; padding-bottom:8px;">{{ isset($contacto) ? 'Editar Contacto' : 'Nuevo Contacto' }}</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/admin/home">Inicio</a></li>
                        <li class="breadcrumb-item"><a href="/contacto/listar">Contactos</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ isset($contacto) ? 'Editar' : 'Nuevo' }}</li>
                    </ol>
                </nav>
            </div>
            <div class="toolbar mb-3">
                <a href="/contacto/nuevo" class="btn btn-primary mr-2"><i class="fa fa-plus"></i> Nuevo</a>
                <button type="submit" form="formContacto" class="btn btn-success mr-2"><i class="fa fa-save"></i> Guardar</button>
                <a href="/contacto/listar" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Salir</a>
            </div>
            <form id="formContacto" method="POST" action="{{ isset($contacto) ? url('/contacto/nuevo/' . $contacto->id) : url('/contacto/nuevo') }}">
                @csrf
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="nombre" class="form-label"><i class="fas fa-user text-danger"></i> Nombre:</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" value="{{ old('nombre', $contacto->nombre ?? '') }}" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="email" class="form-label"><i class="fas fa-envelope text-danger"></i> Email:</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $contacto->email ?? '') }}" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="telefono" class="form-label"><i class="fas fa-phone text-danger"></i> Teléfono:</label>
                                <input type="text" class="form-control" id="telefono" name="telefono" value="{{ old('telefono', $contacto->telefono ?? '') }}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="mensaje" class="form-label"><i class="fas fa-comment text-danger"></i> Mensaje:</label>
                                <textarea class="form-control" id="mensaje" name="mensaje" rows="2" required>{{ old('mensaje', $contacto->mensaje ?? '') }}</textarea>
                            </div>
                        </div>
                        @if(session('contacto_enviado'))
                        <div class="alert alert-success mt-3" role="alert">
                            <strong>¡Hola! Gracias por contactarte con MikelCajas.<br>
                            Hemos recibido tu mensaje y pronto nos comunicaremos contigo. 📦<br>
                            ¡Gracias por confiar en nosotros!</strong>
                        </div>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
