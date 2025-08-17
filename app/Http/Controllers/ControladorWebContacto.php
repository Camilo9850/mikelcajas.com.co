<?php

namespace App\Http\Controllers;

use App\Entidades\Contacto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail; 
use Illuminate\Routing\Controller;

class ControladorWebContacto extends Controller
{
    public function index()
    {
    $titulo = 'Contacto';
    $sucursal = new \App\Entidades\Sucursal;
    $aSucursales = $sucursal->obtenerTodos();
    return view('web.contacto', compact('titulo', 'aSucursales'));
    }

public function enviar(Request $request)
{
    $contacto = new Contacto;
    $contacto->cargarDesdeRequest($request);
    $contacto->insertar();

    // Enviar correo de confirmación al usuario
    Mail::raw(
        "¡Gracias por contactarnos!\n\nHemos recibido tu mensaje:\n\n{$request->input('mensaje')}\n\nPronto nos comunicaremos contigo.",
        function($message) use ($request) {
            $message->to($request->input('email'))->subject('Confirmación de contacto');
        }
    );

    // Enviar copia a varios destinatarios
    Mail::raw(
        "Nuevo mensaje de contacto:\nNombre: {$request->input('nombre')}\nEmail: {$request->input('email')}\nMensaje: {$request->input('mensaje')}",
        function($message) {
            $message->to([
                'admin@mikelcajas.com.co'
            ])->subject('Nuevo mensaje de contacto');
        }
    );

    return redirect('/contacto')->with('msg', '¡Gracias por contactarnos! Pronto nos vamos a comunicar con usted.');
}

// ADMINISTRATIVO
public function listar()
{
    $titulo = 'Mensajes de Contacto';

        return view('sistema.contacto-listar', compact('titulo'));
    }

    public function cargarGrilla(Request $request)
    {
        $entidad = new Contacto;
        $contactos = $entidad->obtenerTodos();

        return response()->json(['data' => $contactos]);
    }

    public function eliminar(Request $request)
    {
        $id = $request->input('id');
        if ($id) {
            DB::delete('DELETE FROM contacto WHERE id = ?', [$id]);

            return response()->json(['err' => '0']);
        }

        return response()->json(['err' => '1', 'MSG' => 'ID no encontrado']);
    }

    public function nuevo()
    {
        $titulo = 'Nuevo Mensaje de Contacto';

        return view('sistema.contacto-nuevo', compact('titulo'));
    }

    public function guardar(Request $request)
    {
        $contacto = new Contacto;
        $contacto->cargarDesdeRequest($request);
        $contacto->insertar();

        return redirect('/admin/contacto')->with('msg', 'Mensaje guardado correctamente.');
    }

    public function editar($id)
    {
        $entidad = new Contacto;
        $contacto = $entidad->obtenerPorId($id);
        $titulo = 'Editar Mensaje de Contacto';

        return view('sistema.contacto-nuevo', compact('titulo', 'contacto'));
    }

}

