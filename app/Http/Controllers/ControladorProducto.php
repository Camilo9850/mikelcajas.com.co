<?php

namespace App\Http\Controllers;

use App\Entidades\Categoria;
use App\Entidades\Producto;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

require_once app_path().'/constantes.php';

class ControladorProducto extends Controller
    // ...existing code...
{
    public function index()
    {
        $titulo = 'Gestión de Productos';

        return view('sistema.producto-listar', compact('titulo'));
    }

    public function nuevo()
    {
        $titulo = 'Nuevo Producto';
        $producto = new Producto;
        $categoria = new Categoria;
        $categorias = $categoria->obtenerTodos();

        return view('sistema.producto-nuevo', compact('titulo', 'producto', 'categorias'));
    }

    public function editar($id)
    {
        $titulo = 'Editar Producto';
        $producto = new Producto;
        $producto->obtenerPorId($id);
        $categoria = new Categoria;
        $categorias = $categoria->obtenerTodos();

        return view('sistema.producto-nuevo', compact('titulo', 'producto', 'categorias'));
    }

    public function guardar(Request $request)
    {
        $msg['ESTADO'] = MSG_ERROR;
        $msg['MSG'] = 'No pudo ser procesado';

        try {
            // Debug: Log de datos recibidos
            Log::info('Datos recibidos en guardar producto:', $request->all());

            $titulo = 'Guardar producto';
            $entidad = new Producto;
            $entidad->cargarDesdeRequest($request);

            // Manejo de imagen
            if ($request->hasFile('archivo')) {
                $archivo = $request->file('archivo');
                Log::info('Archivo detectado:', [
                    'name' => $archivo->getClientOriginalName(),
                    'size' => $archivo->getSize(),
                    'valid' => $archivo->isValid(),
                ]);

                if ($archivo->isValid()) {
                    $extension = $archivo->getClientOriginalExtension();
                    $nombre = date('Ymdhmsi').".$extension";

                    // Crear directorio si no existe
                    $rutaFiles = public_path('files');
                    if (! file_exists($rutaFiles)) {
                        mkdir($rutaFiles, 0777, true);
                        Log::info('Directorio files creado');
                    }

                    $archivo->move($rutaFiles, $nombre);
                    $entidad->imagen = $nombre;
                    Log::info('Imagen guardada exitosamente:', ['nombre' => $nombre]);
                } else {
                    Log::error('Archivo no válido:', ['error' => $archivo->getError()]);
                }
            } else {
                Log::info('No se recibió archivo de imagen');
            }

            // Validaciones
            if ($entidad->nombre == '' || $entidad->precio == '' || $entidad->idcategoria == '') {
                $msg['ESTADO'] = MSG_ERROR;
                $msg['MSG'] = 'Complete todos los campos obligatorios (Nombre, Precio, Categoría)';
            } else {
                if ($request->input('id') > 0) {
                    // Es actualización
                    $productAnt = new Producto;
                    $productAnt->obtenerPorId($entidad->idproducto);

                    if ($request->hasFile('archivo')) {
                        // Eliminar imagen anterior
                        $rutaImagenAnterior = public_path('files/'.$productAnt->imagen);
                        if (file_exists($rutaImagenAnterior)) {
                            unlink($rutaImagenAnterior);
                        }
                    } else {
                        $entidad->imagen = $productAnt->imagen;
                    }

                    $entidad->idproducto = $request->input('id');
                    $entidad->guardar();
                    $msg['ESTADO'] = MSG_SUCCESS;
                    $msg['MSG'] = 'Producto actualizado exitosamente';
                } else {
                    // Es nuevo
                    $entidad->insertar();
                    $msg['ESTADO'] = MSG_SUCCESS;
                    $msg['MSG'] = 'Producto creado exitosamente';
                }
            }
        } catch (Exception $e) {
            $msg['ESTADO'] = MSG_ERROR;
            $msg['MSG'] = 'Error al guardar el producto: '.$e->getMessage();
        }

        return response()->json($msg);
    }

    public function cargarGrilla(Request $request)
    {
        $entidad = new Producto;
        $aParametros = $request->all();
        $lstProductos = $entidad->obtenerFiltrado($aParametros);

        $data = [];
        $cont = 0;

        foreach ($lstProductos as $producto) {
            $data[$cont]['idproducto'] = $producto->idproducto;
            $data[$cont]['nombre'] = $producto->nombre;
            $data[$cont]['descripcion'] = $producto->descripcion;
            $data[$cont]['precio'] = $producto->precio;
            $data[$cont]['imagen'] = $producto->imagen;
            $data[$cont]['idcategoria'] = $producto->idcategoria;
            $data[$cont]['nombre_categoria'] = $producto->nombre_categoria;
            $data[$cont]['cantidad'] = isset($producto->cantidad) ? $producto->cantidad : 0;
            $data[$cont]['activo'] = $producto->activo;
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
            $entidad = new Producto;
            $result = $entidad->eliminar($id);

            if ($result) {
                $msg['ESTADO'] = MSG_SUCCESS;
                $msg['MSG'] = 'Producto eliminado exitosamente';
                $msg['err'] = '0';
            } else {
                $msg['ESTADO'] = MSG_ERROR;
                $msg['MSG'] = 'No se pudo eliminar el producto';
                $msg['err'] = '1';
            }
        } catch (\Exception $e) {
            $msg['ESTADO'] = MSG_ERROR;
            $msg['MSG'] = 'Error al eliminar el producto: '.$e->getMessage();
            $msg['err'] = '1';
        }

        return response()->json($msg);
    }

    public function vaciarCantidad(Request $request)
    {
        $msg = ['ESTADO' => 'ERROR', 'MSG' => 'No se pudo vaciar la cantidad'];
        try {
            $id = $request->input('id');
            $entidad = new Producto;
            $result = $entidad->eliminarCantidad($id);
            if ($result !== false) {
                $msg['ESTADO'] = 'OK';
                $msg['MSG'] = 'Cantidad vaciada correctamente';
            }
        } catch (\Exception $e) {
            $msg['ESTADO'] = 'ERROR';
            $msg['MSG'] = 'Error al vaciar la cantidad: '.$e->getMessage();
        }

        return response()->json($msg);
    }
}
