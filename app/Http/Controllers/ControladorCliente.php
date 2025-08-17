<?php

namespace App\Http\Controllers;

use App\Entidades\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

require_once app_path().'/constantes.php';

class ControladorCliente extends Controller
{
    public function index()
    {
        $titulo = 'Gestión de Clientes';

        return view('sistema.cliente-listar', compact('titulo'));
    }

    public function nuevo()
    {
        $titulo = 'Nuevo Cliente';
        $cliente = new Cliente;

        return view('sistema.cliente-nuevo', compact('titulo', 'cliente'));
    }

    public function editar($id)
    {
        $titulo = 'Editar Cliente';
        $cliente = new Cliente;
        $cliente->obtenerPorId($id);

        return view('sistema.cliente-nuevo', compact('titulo', 'cliente'));
    }

    public function guardar(Request $request)
    {
        try {
            $titulo = 'Guardar cliente';
            $entidad = new Cliente;
            $entidad->cargarDesdeRequest($request);

            // Validaciones
            if ($entidad->nombre == '' || $entidad->apellido == '' || $entidad->correo == '') {
                $msg['ESTADO'] = MSG_ERROR;
                $msg['MSG'] = 'Complete todos los campos obligatorios (Nombre, Apellido, correo)';
            } else {
                // Validar formato de correo
                if (! filter_var($entidad->correo, FILTER_VALIDATE_EMAIL)) {
                    $msg['ESTADO'] = MSG_ERROR;
                    $msg['MSG'] = 'El formato del correo no es válido';
                } else {
                    if ($request->input('id') > 0) {
                        // Es actualización
                        $entidad->idcliente = $request->input('id');
                        $entidad->guardar();
                        $msg['ESTADO'] = MSG_SUCCESS;
                        $msg['MSG'] = 'Cliente actualizado exitosamente';
                    } else {
                        // Es nuevo
                        $entidad->insertar();
                        $msg['ESTADO'] = MSG_SUCCESS;
                        $msg['MSG'] = 'Cliente creado exitosamente';
                    }
                }
            }
            // Recargar el cliente actualizado
            $cliente = new Cliente;
            $cliente->obtenerPorId($entidad->idcliente);
        } catch (\Exception $e) {
            $msg['ESTADO'] = MSG_ERROR;
            $msg['MSG'] = 'Error al guardar el cliente: '.$e->getMessage();
            $cliente = $entidad;
        }

        // Devolver datos actualizados y mensaje
        return response()->json([
            'msg' => $msg,
            'cliente' => $cliente,
        ]);
    }

    public function cargarGrilla(Request $request)
    {
        $entidad = new Cliente;
        $aClientes = $entidad->obtenerFiltrado();

        $data = [];
        $cont = 0;

        foreach ($aClientes as $cliente) {
            $data[$cont]['idcliente'] = $cliente->idcliente;
            $data[$cont]['idsucursal'] = $cliente->idsucursal;
            $data[$cont]['nombre'] = $cliente->nombre;
            $data[$cont]['apellido'] = $cliente->apellido;
            $data[$cont]['correo'] = $cliente->correo;
            $data[$cont]['clave'] = $cliente->clave;
            $data[$cont]['telefono'] = $cliente->telefono ?? '';
            $data[$cont]['direccion'] = $cliente->direccion ?? '';
            $data[$cont]['estado'] = $cliente->estado;
            $data[$cont]['fecha_registro'] = $cliente->fecha_registro;
            $data[$cont]['activo'] = $cliente->activo;
            $data[$cont]['acciones'] = "<a href='/admin/cliente/nuevo/$cliente->idcliente' class='btn btn-sm btn-primary'><i class='fa fa-edit'></i></a>";
            $cont++;
        }

        return response()->json([
            'data' => $data,
        ]);
    }

    public function eliminar(Request $request)
    {
        try {
            $id = $request->input('id');
            // Obtener los pedidos relacionados al cliente
            $pedidos = DB::table('pedidos')->where('idcliente', $id)->get();
            foreach ($pedidos as $pedido) {
                // Eliminar productos de cada pedido
                DB::table('pedido_productos')->where('idpedido', $pedido->idpedido)->delete();
            }
            // Eliminar pedidos relacionados
            DB::table('pedidos')->where('idcliente', $id)->delete();
            // Eliminar el cliente
            $entidad = new Cliente;
            $result = $entidad->eliminar($id);

            if ($result) {
                $msg['ESTADO'] = MSG_SUCCESS;
                $msg['MSG'] = 'Cliente y sus pedidos asociados eliminados exitosamente.';
                $msg['err'] = '0';
            } else {
                $msg['ESTADO'] = MSG_ERROR;
                $msg['MSG'] = 'No se pudo eliminar el cliente.';
                $msg['err'] = '1';
            }
        } catch (\Exception $e) {
            $msg['ESTADO'] = MSG_ERROR;
            $msg['MSG'] = 'Error al eliminar el cliente: '.$e->getMessage();
            $msg['err'] = '1';
        }

        return response()->json($msg);
    }
}
