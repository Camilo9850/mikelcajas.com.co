<?php

namespace App\Http\Controllers;

class ControladorWebNosotros extends Controller
{
    public function index()
    {
    $titulo = 'Nosotros';
    $sucursal = new \App\Entidades\Sucursal;
    $aSucursales = $sucursal->obtenerTodos();
    return view('web.nosotros', compact('titulo', 'aSucursales'));
    }
}
