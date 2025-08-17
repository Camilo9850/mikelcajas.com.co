<?php

namespace App\Http\Controllers;

use App\Entidades\Usuario;
use Illuminate\Http\Request;
use Session;

class ControladorWebCambiarClave extends Controller
{
    public function index()
    {
        $titulo = 'Cambiar Clave';

        return view('web.cambiarClave', compact('titulo'));
    }

    public function actualizar(Request $request)
    {
        $password = $request->input('password');
        $password_confirmation = $request->input('password_confirmation');
        $titulo = 'Cambiar Clave';
        if ($password !== $password_confirmation) {
            $mensaje = 'Las contraseñas no coinciden.';

            return view('web.cambiarClave', compact('mensaje', 'titulo'));
        }
        // Aquí deberías obtener el usuario actual y actualizar la contraseña
        // Por ejemplo:
        // $usuario = Session::get('usuario');
        // $usuario->cambiarClave($password);
        $mensaje = 'La contraseña se ha cambiado correctamente.';

        return view('web.cambiarClave', compact('mensaje', 'titulo'));
    }
}
