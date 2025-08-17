@extends('web.plantilla')
@section('contenido')
<div class="container py-5">
    <h2 class="mb-4">Listado de Clientes</h2>
    <table class="table table-bordered table-striped">
        <thead class="table-danger">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Clave</th>
                <th>Dirección</th>
                <th>Fecha Nacimiento</th>
                <th>Fecha Registro</th>
                <th>Estado</th>
                <th>Activo</th>
            </tr>
        </thead>
        <tbody>
            @foreach($clientes as $cliente)
            <tr>
                <td>{{ $cliente->idcliente }}</td>
                <td>{{ $cliente->nombre }}</td>
                <td>{{ $cliente->apellido }}</td>
                <td>{{ $cliente->telefono }}</td>
                <td>{{ $cliente->email }}</td>
                <td>{{ $cliente->clave }}</td>
                <td>{{ $cliente->direccion }}</td>
                <!-- Fecha de nacimiento eliminada -->
                <td>{{ $cliente->fecha_registro }}</td>
                <td>{{ $cliente->estado }}</td>
                <td>{{ $cliente->activo }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
