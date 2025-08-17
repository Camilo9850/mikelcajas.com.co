@extends('plantilla')
@section('breadcrumb')
<ol class="breadcrumb">
	<li class="breadcrumb-item"><a href="/admin/home">Inicio</a></li>
</ol>
@endsection
@section('titulo', "Bienvenido")
@section('contenido')
	<div class="text-center">
		@if(Session::has('mensajeBienvenida'))
			<h2>{{ Session::get('mensajeBienvenida') }}</h2>
		@else
			<h2>Bienvenido</h2>
		@endif
		@if(Session::has('nombreCliente'))
			<div style="margin-top:10px; font-size:1.3em; color:#e53e3e; font-weight:bold; background:#fff; display:inline-block; padding:6px 18px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.08);">
				{{ Session::get('nombreCliente') }}
			</div>
		@endif
	</div>   
@endsection

