<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ControladorCategoria extends Controller
{
    public function index(Request $request)
    {
        $titulo = 'Gestión de Categorías';
        $globalId = 'categoria';
        $entidad = 'categoria';

        return view('sistema.categoria-listar', compact('titulo', 'globalId', 'entidad'));
    }

    public function nuevo(Request $request)
    {
        $titulo = 'Nueva Categoría';
        $categoria = (object) ['idcategoria' => 0, 'nombre' => '', 'descripcion' => '', 'activo' => '1'];
        $accion = 'nuevo';
        $globalId = 'categoria';
        $entidad = 'categoria';

        return view('sistema.categoria-nuevo', compact('categoria', 'titulo', 'accion', 'globalId', 'entidad'));
    }

    public function editar(Request $request, $id)
    {
        try {
            $categoria = DB::selectOne('SELECT * FROM categorias WHERE idcategoria = ?', [$id]);
            if (! $categoria) {
                $categoria = (object) ['idcategoria' => 0, 'nombre' => '', 'descripcion' => '', 'activo' => '1'];
            }

            $titulo = 'Editar Categoría';
            $accion = 'editar';
            $globalId = 'categoria';
            $entidad = 'categoria';

            return view('sistema.categoria-nuevo', compact('categoria', 'titulo', 'accion', 'globalId', 'entidad'));
        } catch (\Exception $e) {
            return redirect('/admin/categoria')->with('error', 'Error al cargar la categoría');
        }
    }

    public function cargarGrilla(Request $request)
    {
        try {
            // Crear tabla si no existe
            DB::statement("
                CREATE TABLE IF NOT EXISTS categorias (
                    idcategoria INT AUTO_INCREMENT PRIMARY KEY,
                    nombre VARCHAR(100) NOT NULL,
                    descripcion TEXT,
                    activo CHAR(1) DEFAULT '1'
                ) ENGINE=InnoDB
            ");

            // Verificar si hay datos
            $count = DB::selectOne('SELECT COUNT(*) as total FROM categorias');
            if ($count->total == 0) {
                DB::insert("INSERT INTO categorias (nombre, descripcion, activo) VALUES 
                    ('Hamburguesas', 'Hamburguesas clásicas y especiales', '1'),
                    ('Bebidas', 'Refrescos y jugos', '1'),
                    ('Papas Fritas', 'Papas y acompañamientos', '1'),
                    ('Postres', 'Helados y dulces', '1')
                ");
            }

            // Obtener categorías
            $categorias = DB::select('SELECT idcategoria, nombre, descripcion, activo FROM categorias WHERE activo = 1 ORDER BY nombre ASC');

            $data = [];
            foreach ($categorias as $categoria) {
                $data[] = [
                    'idcategoria' => $categoria->idcategoria,
                    'nombre' => $categoria->nombre,
                    'descripcion' => $categoria->descripcion ?: 'Sin descripción',
                    'activo' => $categoria->activo,
                ];
            }

            return response()->json([
                'data' => $data,
                'recordsTotal' => count($data),
                'recordsFiltered' => count($data),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error: '.$e->getMessage(),
                'data' => [],
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
            ], 500);
        }
    }

    public function guardar(Request $request)
    {
        try {
            $id = $request->input('id', 0);
            $nombre = $request->input('txtNombre');
            $descripcion = $request->input('txtDescripcion', '');
            $activo = $request->input('lstActivo', '1');

            if ($id == 0) {
                // Crear nueva categoría
                DB::insert('INSERT INTO categorias (nombre, descripcion, activo) VALUES (?, ?, ?)',
                    [$nombre, $descripcion, $activo]);
                $mensaje = 'Categoría creada exitosamente';
            } else {
                // Actualizar categoría
                DB::update('UPDATE categorias SET nombre = ?, descripcion = ?, activo = ? WHERE idcategoria = ?',
                    [$nombre, $descripcion, $activo, $id]);
                $mensaje = 'Categoría actualizada exitosamente';
            }

            return response()->json([
                'err' => '0',
                'MSG' => $mensaje,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'err' => '1',
                'MSG' => 'Error al guardar: '.$e->getMessage(),
            ]);
        }
    }

    public function eliminar(Request $request)
    {
        try {
            $id = $request->input('id');

            DB::update("UPDATE categorias SET activo = '0' WHERE idcategoria = ?", [$id]);

            return response()->json([
                'err' => '0',
                'MSG' => 'Categoría desactivada exitosamente',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'err' => '1',
                'MSG' => 'Error al desactivar: '.$e->getMessage(),
            ]);
        }
    }
}
