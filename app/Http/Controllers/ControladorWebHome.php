<?php

namespace App\Http\Controllers;

class ControladorWebHome extends Controller
{
    public function index()
    {
    $sucursal = new \App\Entidades\Sucursal;
    $aSucursales = $sucursal->obtenerTodos();
    return view('web.index', compact('aSucursales'));
    }
}
