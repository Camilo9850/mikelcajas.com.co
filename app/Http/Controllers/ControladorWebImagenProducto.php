<?php

namespace App\Http\Controllers;

use App\Entidades\Producto;

class ControladorWebImagenProducto extends Controller
{
    public function ver($id)
    {
        $producto = Producto::find($id);
        if (! $producto) {
            return view('web.imagen_ampliada', ['producto' => null, 'imagen' => null]);
        }
        $imagenPath = public_path('files/'.$producto->imagen);
        $imagenDisponible = false;
        if ($producto->imagen && file_exists($imagenPath)) {
            $imagen = asset('files/'.$producto->imagen);
            $imagenDisponible = true;
        } else {
            $imagen = asset('web/images/f1.png');
        }

        return view('web.imagen_ampliada', compact('producto', 'imagen', 'imagenDisponible'));

        return view('web.imagen_ampliada', compact('producto', 'imagen'));
    }
}
