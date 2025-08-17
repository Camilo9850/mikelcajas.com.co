<?php

namespace App\Http\Controllers;

use App\Entidades\Postulacion;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

require_once app_path().'/start/constants.php';

class ControladorPostulacion extends Controller
{
    public function index()
    {
        $titulo = 'Listado de Postulaciones';

        return view('sistema.postulacion-listar', compact('titulo'));
    }

    public function nuevo()
    {
        $titulo = 'Nueva Postulación';
        $globalId = 0;
        $entidad = new Postulacion;

        return view('sistema.postulacion-nuevo', compact('titulo', 'globalId', 'entidad'));
    }

    public function editar($id)
    {
        $titulo = 'Editar Postulación';
        $globalId = $id;
        $entidad = new Postulacion;
        $entidad->obtenerPorId($id);

        return view('sistema.postulacion-nuevo', compact('titulo', 'globalId', 'entidad'));
    }

    public function guardar(Request $request)
    {
        $msg['ESTADO'] = MSG_ERROR;
        $msg['MSG'] = 'No pudo ser procesado';

        try {
            Log::info('Datos recibidos en guardar postulación:', $request->all());

            $entidad = new Postulacion;
            $entidad->cargarDesdeRequest($request);

            // Manejo de CV
            if ($request->hasFile('archivo')) {
                $archivo = $request->file('archivo');
                if ($archivo->isValid()) {
                    $extension = $archivo->getClientOriginalExtension();
                    $nombre = 'cv_'.date('Ymdhmsi').".$extension";

                    $rutaFiles = public_path('files/cv');
                    if (! file_exists($rutaFiles)) {
                        mkdir($rutaFiles, 0777, true);
                    }

                    $archivo->move($rutaFiles, $nombre);
                    $entidad->curriculum = $nombre;
                }
            }

            // Validaciones
            if ($entidad->nombre == '' || $entidad->apellido == '' || $entidad->email == '') {
                $msg['ESTADO'] = MSG_ERROR;
                $msg['MSG'] = 'Complete todos los campos obligatorios (Nombre, Apellido, Email)';
            } else {
                if ($request->input('id') > 0) {
                    // Es actualización
                    $entidad->idpostulacion = $request->input('id');
                    $entidad->guardar();
                    $msg['ESTADO'] = MSG_SUCCESS;
                    $msg['MSG'] = 'Postulación actualizada exitosamente';
                } else {
                    // Es nueva
                    $entidad->insertar();
                    $msg['ESTADO'] = MSG_SUCCESS;
                    $msg['MSG'] = 'Postulación creada exitosamente';
                }
            }
        } catch (Exception $e) {
            $msg['ESTADO'] = MSG_ERROR;
            $msg['MSG'] = 'Error al guardar la postulación: '.$e->getMessage();
        }

        return response()->json($msg);
    }

    public function cargarGrilla(Request $request)
    {
        $entidad = new Postulacion;
        $aParametros = $request->all();
        $lstPostulaciones = $entidad->obtenerFiltrado($aParametros);

        $data = [];
        $cont = 0;

        foreach ($lstPostulaciones as $postulacion) {
            $data[$cont]['idpostulacion'] = $postulacion->idpostulacion;
            $data[$cont]['nombre'] = $postulacion->nombre;
            $data[$cont]['apellido'] = $postulacion->apellido;
            $data[$cont]['whatsapp'] = $postulacion->whatsapp ?? $postulacion->telefono ?? '';
            $data[$cont]['correo'] = $postulacion->correo ?? $postulacion->email ?? '';
            $data[$cont]['linkCv'] = $postulacion->linkCv ?? $postulacion->curriculum ?? '';
            $data[$cont]['fecha_postulacion'] = $postulacion->fecha_postulacion;
            $data[$cont]['estado'] = $postulacion->estado;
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
        $msg['MSG'] = 'No se pudo eliminar la postulación';

        try {
            $id = $request->input('id');
            $entidad = new Postulacion;
            $entidad->obtenerPorId($id);
            $entidad->eliminar();

            $msg['err'] = '0';
            $msg['MSG'] = 'Postulación eliminada exitosamente';
        } catch (Exception $e) {
            $msg['MSG'] = 'Error al eliminar la postulación: '.$e->getMessage();
        }

        return response()->json($msg);
    }
}
