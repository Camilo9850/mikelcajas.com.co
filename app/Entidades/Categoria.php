<?php

namespace App\Entidades;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Categoria extends Model
{
    protected $table = 'categorias';

    public $timestamps = false;

    protected $fillable = [
        'idcategoria', 'nombre', 'descripcion',
    ];

    protected $hidden = [

    ];

    public function cargarDesdeRequest($request)
    {
        $this->idcategoria = $request->input('id') != '0' ? $request->input('id') : $this->idcategoria;
        $this->nombre = $request->input('txtNombre');
        $this->descripcion = $request->input('txtDescripcion');
        $this->activo = $request->input('lstActivo', '1');
    }

    public function obtenerFiltrado($aParametros)
    {
        $request = $aParametros;
        $columns = [
            0 => 'A.nombre',
            1 => 'A.descripcion',
            2 => 'A.activo',
        ];
        $sql = 'SELECT 
                A.idcategoria,
                A.nombre,
                A.descripcion,
                A.activo
                FROM categorias A
                WHERE A.activo = 1';

        // Realiza el filtrado
        if (isset($request['search']['value']) && ! empty($request['search']['value'])) {
            $sql .= " AND ( A.nombre LIKE '%".$request['search']['value']."%' ";
            $sql .= " OR A.descripcion LIKE '%".$request['search']['value']."%' )";
        }

        // Filtros específicos
        if (isset($request['nombre']) && ! empty($request['nombre'])) {
            $sql .= " AND A.nombre LIKE '%".$request['nombre']."%'";
        }

        // Verificar si hay parámetros de ordenamiento
        if (isset($request['order']) &&
            isset($request['order'][0]) &&
            isset($request['order'][0]['column']) &&
            isset($request['order'][0]['dir']) &&
            isset($columns[$request['order'][0]['column']])) {
            $sql .= ' ORDER BY '.$columns[$request['order'][0]['column']].' '.$request['order'][0]['dir'];
        } else {
            $sql .= ' ORDER BY A.nombre ASC';
        }

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerTodos()
    {
        $sql = 'SELECT 
                A.idcategoria,
                A.nombre,
                A.descripcion
                FROM categorias A
                WHERE A.activo = 1';

        $sql .= ' ORDER BY A.nombre';
        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerPorId($idcategoria)
    {
        $sql = "SELECT
                    idcategoria,
                    nombre,
                    descripcion
                    FROM categorias
                    WHERE idcategoria = '$idcategoria'";
        $lstRetorno = DB::select($sql);

        if (count($lstRetorno) > 0) {
            $this->idcategoria = $lstRetorno[0]->idcategoria;
            $this->nombre = $lstRetorno[0]->nombre;
            $this->descripcion = $lstRetorno[0]->descripcion;

            return $lstRetorno[0];
        }

        return null;
    }

    public function obtenerPorNombre($nombre)
    {
        $sql = "SELECT
                    A.idcategoria,
                    A.nombre,
                    A.descripcion
                    FROM categorias A 
                    WHERE nombre = '$nombre'";
        $lstRetorno = DB::select($sql);

        if (count($lstRetorno) > 0) {
            $this->idcategoria = $lstRetorno[0]->idcategoria;
            $this->nombre = $lstRetorno[0]->nombre;
            $this->descripcion = $lstRetorno[0]->descripcion;

            return $lstRetorno[0];
        }

        return null;
    }

    public function verificarExistenciaNombre($nombre)
    {
        $sql = "SELECT 
            count(A.idcategoria) as cantidad
            FROM categorias A 
            WHERE A.nombre = '$nombre'";

        $lstRetorno = DB::select($sql);

        return $lstRetorno[0]->cantidad > 0;
    }

    public function obtenerConProductos()
    {
        $sql = "SELECT 
                A.idcategoria,
                A.nombre,
                A.descripcion,
                COUNT(B.idproducto) as total_productos,
                COUNT(CASE WHEN B.activo = '1' THEN 1 END) as productos_activos
                FROM categorias A
                LEFT JOIN productos B ON A.idcategoria = B.idcategoria
                GROUP BY A.idcategoria
                ORDER BY A.nombre";

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerProductosCategoria($idcategoria)
    {
        $sql = "SELECT 
                B.idproducto,
                B.nombre,
                B.descripcion,
                B.precio,
                B.imagen,
                B.activo
                FROM categorias A
                INNER JOIN productos B ON A.idcategoria = B.idcategoria
                WHERE A.idcategoria = '$idcategoria'
                ORDER BY B.nombre";

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function insertar()
    {
        $sql = 'INSERT INTO categorias (
                nombre,
                descripcion
                ) VALUES (?, ?);';
        $result = DB::insert($sql, [
            $this->nombre,
            $this->descripcion,
        ]);

        return $this->idcategoria = DB::getPdo()->lastInsertId();
    }

    public function guardar()
    {
        $sql = "UPDATE categorias SET
            nombre='$this->nombre',
            descripcion='$this->descripcion'
            WHERE idcategoria= ?";
        $affected = DB::update($sql, [$this->idcategoria]);
    }

    public function eliminar()
    {
        // Verificar si tiene productos asociados
        $sql = 'SELECT COUNT(*) as cantidad FROM productos WHERE idcategoria = ?';
        $result = DB::select($sql, [$this->idcategoria]);

        if ($result[0]->cantidad > 0) {
            return false; // No se puede eliminar, tiene productos
        }

        $sql = 'DELETE FROM categorias WHERE idcategoria = ?';
        $affected = DB::delete($sql, [$this->idcategoria]);

        return $affected > 0;
    }

    public function obtenerEstadisticas()
    {
        $sql = 'SELECT 
                COUNT(*) as total_categorias,
                AVG(productos_por_categoria.total) as promedio_productos_por_categoria
                FROM categorias A
                LEFT JOIN (
                    SELECT idcategoria, COUNT(*) as total 
                    FROM productos 
                    GROUP BY idcategoria
                ) productos_por_categoria ON A.idcategoria = productos_por_categoria.idcategoria';

        $lstRetorno = DB::select($sql);

        return $lstRetorno[0];
    }

    public function obtenerMasPopulares($limite = 5)
    {
        $sql = "SELECT 
                A.idcategoria,
                A.nombre,
                A.descripcion,
                COUNT(B.idproducto) as total_productos
                FROM categorias A
                LEFT JOIN productos B ON A.idcategoria = B.idcategoria
                WHERE B.activo = '1'
                GROUP BY A.idcategoria
                HAVING total_productos > 0
                ORDER BY total_productos DESC
                LIMIT $limite";

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function buscarPorTexto($texto)
    {
        $sql = "SELECT 
                A.idcategoria,
                A.nombre,
                A.descripcion
                FROM categorias A
                WHERE A.nombre LIKE '%$texto%' 
                OR A.descripcion LIKE '%$texto%'
                ORDER BY A.nombre";

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerVentasPorCategoria($fechaInicio = null, $fechaFin = null)
    {
        $sql = 'SELECT 
                A.idcategoria,
                A.nombre,
                A.descripcion,
                COUNT(D.idpedido) as total_pedidos,
                SUM(C.cantidad) as total_productos_vendidos,
                SUM(C.subtotal) as monto_total
                FROM categorias A
                LEFT JOIN productos B ON A.idcategoria = B.idcategoria
                LEFT JOIN pedido_productos C ON B.idproducto = C.idproducto
                LEFT JOIN pedidos D ON C.idpedido = D.idpedido';

        if ($fechaInicio && $fechaFin) {
            $sql .= " WHERE DATE(D.fecha) BETWEEN '$fechaInicio' AND '$fechaFin'";
        }

        $sql .= ' GROUP BY A.idcategoria
                ORDER BY monto_total DESC';

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }
}
