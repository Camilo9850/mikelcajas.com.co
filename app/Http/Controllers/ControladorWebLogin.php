<?php

namespace App\Http\Controllers;

use App\Entidades\Cliente;
use App\Entidades\Sucursal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ControladorWebLogin extends Controller
{
    public function index()
    {
        $titulo = 'Iniciar Sesión';
        $sucursal = new Sucursal;
        $aSucursales = $sucursal->obtenerTodos();
        $cliente = new Cliente;
        // Traer todos los usuarios con la clave
        $usuarios = $cliente->obtenerTodos();

        return view('web.login', compact('titulo', 'aSucursales', 'usuarios'));
    }

    public function ingresar(Request $request)
    {
        $sucursal = new Sucursal;
        $aSucursales = $sucursal->obtenerTodos();
        $correo = $request->input('correo');
        $clave = $request->input('clave');
        $titulo = 'Iniciar Sesión';

        $cliente = new Cliente;
        $clienteData = $cliente->obtenerPorCorreo($correo);
        // Log para depuración
        error_log('Login intento: correo='.$correo.', clave='.$clave);
        if ($clienteData) {
            error_log('Login usuario encontrado: correo='.$cliente->correo.', activo='.$cliente->activo);
            $claveBD = $cliente->clave;
            if (substr($claveBD, 0, 4) === '$2y$') {
                $valida = password_verify($clave, $claveBD);
            } else {
                $valida = ($clave === $claveBD);
            }
            if ($valida) {
                error_log('Login clave correcta');
                if ($cliente->activo == 1) {
                    error_log('Login usuario activo');
                    Session::put('idCliente', $cliente->idcliente);
                    Session::put('nombreCliente', $cliente->nombre);
                    Session::put('mensajeBienvenida', 'Bienvenido, '.$cliente->nombre.'!');

                    return redirect('/');
                } else {
                    error_log('Login usuario inactivo');
                    $mensaje = 'Usuario inactivo';

                    return view('web.login', compact('titulo', 'aSucursales', 'mensaje'));
                }
            } else {
                error_log('Login clave incorrecta');
                $mensaje = 'Correo o clave incorrectos';

                return view('web.login', compact('titulo', 'aSucursales', 'mensaje'));
            }
        } else {
            error_log('Login usuario no encontrado');
            $mensaje = 'Correo o clave incorrectos';

            return view('web.login', compact('titulo', 'aSucursales', 'mensaje'));
        }
    }

    public function Logout(Request $request)
    {

        Session::forget('idCliente');
        Session::forget('nombreCliente');
        Session::forget('mensajeBienvenida');
        Session::flush();

        return redirect('/login');
    }

    public function salir(Request $request)
    {
        Session::forget('idCliente');
        Session::forget('nombreCliente');
        Session::forget('mensajeBienvenida');
        Session::flush();

        return redirect('/login');
    }
}
