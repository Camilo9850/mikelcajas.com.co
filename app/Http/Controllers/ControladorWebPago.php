<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ControladorWebPago extends Controller
{
    public function resultado(Request $request)
    {
        // Datos que Wompi envía
        $idTransaccion = $request->query('id');
        $env = $request->query('env');

        // Aquí podrías consultar a la API de Wompi para saber si fue aprobado/rechazado
        // O simplemente mostrar un mensaje de "Pago en proceso"

        return view('web.pagos', compact('idTransaccion', 'env'));
    }
}