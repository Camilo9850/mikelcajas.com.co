<?php

namespace App\Http\Controllers;

use App\Entidades\Cliente;
use Illuminate\Http\Request;

require app_path().'/start/constants.php';

/**
 * Controlador para el registro de usuarios en la web.
 */
class ControladorWebRegistrarse extends Controller
{
    public function index()
    {
        $titulo = 'Registrarse';
        $sucursales = \App\Entidades\Sucursal::all();

        return view('web.registrarse', compact('titulo', 'sucursales'));
    }

    public function nuevo()
    {
        $titulo = 'Nuevo Registro';
        $sucursales = \App\Entidades\Sucursal::all();

        return view('web.registrarse', compact('titulo', 'sucursales'));
    }

    public function registrarse(Request $request)
    {
        $titulo = 'Registro';
    $idsucursal = $request->input('idsucursal');
    $idsucursal = (empty($idsucursal) || $idsucursal == 0) ? null : (int)$idsucursal;
        $nombre = $request->input('name');
        $apellido = $request->input('apellido', '');
        $correo = $request->input('correo');
        $clave = $request->input('password');
        $telefono = $request->input('telefono', '');
        $direccion = $request->input('direccion', '');
        $estado = 'activo';
        $activo = 1;
    if ($nombre == '' || $correo == '' || $clave == '' || $apellido == '') {
            $msg['ESTADO'] = MSG_ERROR;
            $msg['MSG'] = 'Complete todos los datos';
            $sucursales = \App\Entidades\Sucursal::all();

            return view('web.registrarse', compact('titulo', 'msg', 'sucursales'));
        } else {
            \App\Entidades\Cliente::crearUsuarioSimple($idsucursal, $nombre, $apellido, $telefono, $correo, $clave, $direccion, $estado, $activo);

            // Redirigir al login con mensaje de éxito
            return redirect('/login')->with('msg', 'Registro exitoso. Ahora puedes iniciar sesión.');
        }
    }

    public function guardar(Request $request)
    {
        $msg['ESTADO'] = MSG_ERROR;
        $msg['MSG'] = 'No pudo ser procesado';
        try {
            \Log::info('Datos recibidos en guardar cliente:', $request->all());
            $entidad = new Cliente;
            $idsucursal = $request->input('idsucursal');
            $entidad->idsucursal = (empty($idsucursal) || $idsucursal == 0) ? null : (int)$idsucursal;
            $entidad->nombre = $request->input('name');
            $entidad->apellido = $request->input('apellido', '');
            $entidad->correo = $request->input('correo');
            $entidad->clave = $request->input('password');
            $entidad->telefono = $request->input('telefono', '');
            $entidad->estado = 'activo';

            // Validaciones
            if ($entidad->nombre == '' || $entidad->correo == '' || $entidad->clave == '' || $entidad->apellido == '') {
                $msg['ESTADO'] = MSG_ERROR;
                $msg['MSG'] = 'Complete todos los campos obligatorios (Nombre, Apellido, Correo, Clave)';
            } else {
                $entidad->insertar();
                $msg['ESTADO'] = MSG_SUCCESS;
                $msg['MSG'] = 'Cliente registrado exitosamente';
            }
        } catch (\Exception $e) {
            $msg['ESTADO'] = MSG_ERROR;
            $msg['MSG'] = 'Error al guardar el cliente: '.$e->getMessage();
        }

        return response()->json($msg);
    }
}
