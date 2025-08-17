<?php

namespace App\Http\Controllers;

use App\Entidades\Sucursal;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

require_once app_path().'/start/constants.php';

class ControladorSucursal extends Controller
{
    public function index()
    {
        $titulo = 'Listado de Sucursales';

        return view('sistema.sucursal-listar', compact('titulo'));
    }

    public function nuevo()
    {
        $titulo = 'Nueva Sucursal';
        $globalId = 0;
        $entidad = new Sucursal;

        return view('sistema.sucursal-nuevo', compact('titulo', 'globalId', 'entidad'));
    }

    public function editar($id)
    {
        $titulo = 'Editar Sucursal';
        $globalId = $id;
        $entidad = new Sucursal;
        $entidad->obtenerPorId($id);

        return view('sistema.sucursal-nuevo', compact('titulo', 'globalId', 'entidad'));
    }

    public function guardar(Request $request)
    {
        $msg['ESTADO'] = MSG_ERROR;
        $msg['MSG'] = 'No pudo ser procesado';

        try {
            Log::info('Datos recibidos en guardar sucursal:', $request->all());

            $entidad = new Sucursal;
            $entidad->cargarDesdeRequest($request);

            // Validaciones
            if ($entidad->nombre == '' || $entidad->direccion == '' || $entidad->ciudad == '') {
                $msg['ESTADO'] = MSG_ERROR;
                $msg['MSG'] = 'Complete todos los campos obligatorios (Nombre, Dirección, Ciudad)';
            } else {
                if ($request->input('id') > 0) {
                    // Es actualización
                    $entidad->idsucursal = $request->input('id');
                    $entidad->guardar();
                    $msg['ESTADO'] = MSG_SUCCESS;
                    $msg['MSG'] = 'Sucursal actualizada exitosamente';
                } else {
                    // Es nueva
                    $entidad->insertar();
                    $msg['ESTADO'] = MSG_SUCCESS;
                    $msg['MSG'] = 'Sucursal creada exitosamente';
                }
            }
        } catch (Exception $e) {
            $msg['ESTADO'] = MSG_ERROR;
            $msg['MSG'] = 'Error al guardar la sucursal: '.$e->getMessage();
        }

        return response()->json($msg);
    }

    public function cargarGrilla(Request $request)
    {
        $entidad = new Sucursal;
        $aParametros = $request->all();
        $lstSucursales = $entidad->obtenerFiltrado($aParametros);

        $data = [];
        $cont = 0;

        foreach ($lstSucursales as $sucursal) {
            $data[$cont]['idsucursal'] = $sucursal->idsucursal;
            $data[$cont]['nombre'] = $sucursal->nombre;
            $data[$cont]['direccion'] = $sucursal->direccion;
            $data[$cont]['telefono'] = $sucursal->telefono;
            $data[$cont]['email'] = $sucursal->email;
            $data[$cont]['ciudad'] = $sucursal->ciudad;
            $data[$cont]['estado'] = $sucursal->estado;
            $cont++;
        }

        $datos_devolver = [
            'data' => $data,
            'recordsTotal' => count($data),
            'recordsFiltered' => count($data),
        ];

        echo json_encode($datos_devolver);
    }

    public function eliminar(Request $request)
    {
        $msg['err'] = '1';
        $msg['MSG'] = 'No se pudo eliminar la sucursal';

        try {
            $id = $request->input('id');
            // Eliminar carritos relacionados a la sucursal
            DB::table('carritos')->where('fk_idsucursal', $id)->delete();

            // Eliminar clientes relacionados a la sucursal
            DB::table('clientes')->where('idsucursal', $id)->delete();

            // Obtener los pedidos relacionados a la sucursal
            $pedidos = DB::table('pedidos')->where('idsucursal', $id)->get();
            foreach ($pedidos as $pedido) {
                // Eliminar productos de cada pedido
                DB::table('pedido_productos')->where('idpedido', $pedido->idpedido)->delete();
            }
            // Eliminar pedidos relacionados
            DB::table('pedidos')->where('idsucursal', $id)->delete();

            // Eliminar la sucursal
            $entidad = new Sucursal;
            $entidad->obtenerPorId($id);
            $entidad->eliminar();
            $msg['err'] = '0';
            $msg['MSG'] = 'Sucursal eliminada exitosamente';
        } catch (Exception $e) {
            $msg['MSG'] = 'Error al eliminar la sucursal: '.$e->getMessage();
        }

        return response()->json($msg);
    }
}
