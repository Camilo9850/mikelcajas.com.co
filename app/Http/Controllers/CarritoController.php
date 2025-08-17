<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarritoController extends Controller
{
    // ...existing code...
    public function agregarMultiple(Request $request)
    {
        $productos = $request->input('productos', []);
        $cantidades = $request->input('cantidades', []);
        $userId = Auth::id();
        foreach ($productos as $idProducto) {
            $cantidad = isset($cantidades[$idProducto]) ? (int) $cantidades[$idProducto] : 1;
            // Aquí puedes agregar la lógica para agregar al carrito
            Carrito::updateOrCreate([
                'fk_idproducto' => $idProducto,
                'fk_idusuario' => $userId,
            ], [
                'cantidad' => $cantidad,
            ]);
        }

        return redirect()->route('carrito.ver')->with('msg', ['MSG' => 'Productos agregados al carrito.']);
    }
}
