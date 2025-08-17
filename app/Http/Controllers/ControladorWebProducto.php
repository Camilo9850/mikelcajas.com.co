<?php

namespace App\Http\Controllers;

use App\Entidades\Producto;

class ControladorWebProducto extends Controller
{
    public function index()
    {
        $aProductos = Producto::all();

        return view('web.productos', compact('aProductos'));
    }

    public function obtenerPorId($id)
    {
        $producto = Producto::obtenerPorId($id);
        if (! $producto) {
            return response()->json(['error' => 'Producto no encontrado'], 404);
        }

        return response()->json([
            'id' => $producto->idproducto,
            'nombre' => $producto->nombre,
            'descripcion' => $producto->descripcion,
            'precio' => number_format($producto->precio, 0, ',', '.'),
            'imagen' => $producto->imagen ? asset('files/'.$producto->imagen) : asset('web/images/f1.png'),
        ]);
    }

    public function ver($id)
    {
        $producto = Producto::find($id);

        return view('web.ver_producto', compact('producto'));
    }
}
