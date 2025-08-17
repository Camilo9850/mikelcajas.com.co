<?php

namespace App\Http\Controllers;

use App\Entidades\Cliente;

class ControladorWebClientes extends Controller
{
    public function listar()
    {
        $clientes = (new Cliente)->obtenerTodos();

        return view('web.clientes-listar', compact('clientes'));
    }
}
