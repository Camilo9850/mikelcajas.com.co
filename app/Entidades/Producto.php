<?php

namespace App\Entidades;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Producto extends Model
{
    // ...existing code...
    // Indicar la clave primaria personalizada
    protected $primaryKey = 'idproducto';

    // Obtener todas las categorías disponibles
    public function obtenerCategorias()
    {
        $sql = 'SELECT idcategoria, nombre FROM categorias WHERE activo = 1 ORDER BY nombre';
        $result = DB::select($sql);

        return $result;
    }

    protected $table = 'productos';

    public $timestamps = false;

    protected $fillable = [
        'idproducto', 'nombre', 'descripcion', 'precio', 'imagen', 'cantidad', 'idcategoria', 'activo',
    ];

    protected $hidden = [

    ];

    public function cargarDesdeRequest($request)
    {
        $this->idproducto = $request->input('id') != '0' ? $request->input('id') : $this->idproducto;
        $this->nombre = $request->input('txtNombre');
        $this->descripcion = $request->input('txtDescripcion');
        $this->precio = $request->input('txtPrecio');
        $this->cantidad = $request->input('txtCantidad');
        // No asignamos imagen aquí, se maneja en el controlador
        $this->idcategoria = $request->input('lstCategoria');
        $this->activo = $request->input('lstActivo');
    }

    public function obtenerFiltrado($aParametros = [])
    {
        $request = count($aParametros) > 0 ? $aParametros : $_REQUEST;
        $columns = [
            0 => 'A.nombre',
            1 => 'B.nombre',
            2 => 'A.precio',
            3 => 'A.descripcion',
            4 => 'A.activo',
        ];
        $sql = 'SELECT 
                A.idproducto,
                A.nombre,
                A.descripcion,
                A.precio,
                A.imagen,
                A.cantidad,
                A.idcategoria,
                B.nombre as nombre_categoria,
                A.activo
                FROM productos A
                LEFT JOIN categorias B ON A.idcategoria = B.idcategoria
                WHERE 1=1';

        // Filtrar por categoría
        if (isset($request['id_categoria']) && $request['id_categoria'] != 'todos') {
            $sql .= " AND A.idcategoria = '" . $request['id_categoria'] . "'";
        }

        // Realiza el filtrado por búsqueda
        if (isset($request['search']) && isset($request['search']['value']) && ! empty($request['search']['value'])) {
            $sql .= " AND ( A.nombre LIKE '%".$request['search']['value']."%' ";
            $sql .= " OR A.descripcion LIKE '%".$request['search']['value']."%' ";
            $sql .= " OR B.nombre LIKE '%".$request['search']['value']."%' ";
            $sql .= " OR A.precio LIKE '%".$request['search']['value']."%' )";
        }

        // Agregar ordenamiento solo si existe en la request
        if (isset($request['order']) && isset($request['order'][0]['column']) && isset($request['order'][0]['dir'])) {
            $sql .= ' ORDER BY '.$columns[$request['order'][0]['column']].' '.$request['order'][0]['dir'];
        } else {
            $sql .= ' ORDER BY A.nombre ASC'; // Orden por defecto
        }        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerTodos()
    {
        $sql = "SELECT 
                A.idproducto,
                A.nombre,
                A.descripcion,
                A.precio,
                A.imagen,
                A.idcategoria,
                B.nombre as nombre_categoria,
                A.activo
                FROM productos A
                LEFT JOIN categorias B ON A.idcategoria = B.idcategoria
                WHERE A.activo = '1' ";

        $sql .= ' ORDER BY A.nombre';
        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerPorId($idproducto)
    {
        $sql = "SELECT
                    A.idproducto,
                    A.nombre,
                    A.descripcion,
                    A.precio,
                    A.imagen,
                    A.cantidad,
                    A.idcategoria,
                    B.nombre as nombre_categoria,
                    A.activo
                    FROM productos A
                    LEFT JOIN categorias B ON A.idcategoria = B.idcategoria
                    WHERE A.idproducto = '$idproducto'";
        $lstRetorno = DB::select($sql);

        if (count($lstRetorno) > 0) {
            $this->idproducto = $lstRetorno[0]->idproducto;
            $this->nombre = $lstRetorno[0]->nombre;
            $this->descripcion = $lstRetorno[0]->descripcion;
            $this->precio = $lstRetorno[0]->precio;
            $this->imagen = $lstRetorno[0]->imagen;
            $this->cantidad = $lstRetorno[0]->cantidad;
            $this->idcategoria = $lstRetorno[0]->idcategoria;
            $this->activo = $lstRetorno[0]->activo;

            return $lstRetorno[0];
        }

        return null;
    }

    public function obtenerPorCategoria($idcategoria)
    {
        $sql = "SELECT 
                A.idproducto,
                A.nombre,
                A.descripcion,
                A.precio,
                A.imagen,
                A.idcategoria,
                B.nombre as nombre_categoria,
                A.activo
                FROM productos A
                LEFT JOIN categorias B ON A.idcategoria = B.idcategoria
                WHERE A.idcategoria = '$idcategoria' AND A.activo = '1'
                ORDER BY A.nombre";

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerPorRangoPrecio($precioMin, $precioMax)
    {
        $sql = "SELECT 
                A.idproducto,
                A.nombre,
                A.descripcion,
                A.precio,
                A.imagen,
                A.idcategoria,
                B.nombre as nombre_categoria,
                A.activo
                FROM productos A
                LEFT JOIN categorias B ON A.idcategoria = B.idcategoria
                WHERE A.precio BETWEEN '$precioMin' AND '$precioMax' AND A.activo = '1'
                ORDER BY A.precio";

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function buscarPorNombre($nombre)
    {
        $sql = "SELECT 
                A.idproducto,
                A.nombre,
                A.descripcion,
                A.precio,
                A.imagen,
                A.idcategoria,
                B.nombre as nombre_categoria,
                A.activo
                FROM productos A
                LEFT JOIN categorias B ON A.idcategoria = B.idcategoria
                WHERE A.nombre LIKE '%$nombre%' AND A.activo = '1'
                ORDER BY A.nombre";

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function verificarExistenciaNombre($nombre)
    {
        $sql = "SELECT 
            count(A.idproducto) as cantidad
            FROM productos A 
            WHERE A.nombre = '$nombre'";

        $lstRetorno = DB::select($sql);

        return $lstRetorno[0]->cantidad > 0;
    }

    public function insertar()
    {
        $sql = 'INSERT INTO productos (
                nombre,
                descripcion,
                precio,
                imagen,
                cantidad,
                idcategoria,
                activo
                ) VALUES (?, ?, ?, ?, ?, ?, ?);';
        $result = DB::insert($sql, [
            $this->nombre,
            $this->descripcion,
            $this->precio,
            $this->imagen,
            $this->cantidad,
            $this->idcategoria,
            $this->activo ?? '1',
        ]);

        return $this->idproducto = DB::getPdo()->lastInsertId();
    }

    public function guardar()
    {
        $sql = 'UPDATE productos SET
            nombre=?,
            descripcion=?,
            precio=?,
            imagen=?,
            cantidad=?,
            idcategoria=?,
            activo=?
            WHERE idproducto=?';
        $affected = DB::update($sql, [
            $this->nombre,
            $this->descripcion,
            $this->precio,
            $this->imagen,
            $this->cantidad,
            $this->idcategoria,
            $this->activo,
            $this->idproducto,
        ]);
    }

    public function cambiarEstado($nuevoEstado)
    {
        $this->activo = $nuevoEstado;
        $sql = "UPDATE productos SET
            activo='$this->activo'
            WHERE idproducto= ?";
        $affected = DB::update($sql, [$this->idproducto]);

        return $affected;
    }

    public function obtenerMasVendidos($limite = 10)
    {
        $sql = "SELECT 
                A.idproducto,
                A.nombre,
                A.descripcion,
                A.precio,
                A.imagen,
                A.idcategoria,
                C.nombre as nombre_categoria,
                A.activo,
                SUM(B.cantidad) as total_vendido
                FROM productos A
                LEFT JOIN pedido_productos B ON A.idproducto = B.idproducto
                LEFT JOIN categorias C ON A.idcategoria = C.idcategoria
                WHERE A.activo = '1'
                GROUP BY A.idproducto
                ORDER BY total_vendido DESC
                LIMIT $limite";

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerPorPrecio($orden = 'ASC')
    {
        $sql = "SELECT 
                A.idproducto,
                A.nombre,
                A.descripcion,
                A.precio,
                A.imagen,
                A.idcategoria,
                B.nombre as nombre_categoria,
                A.activo
                FROM productos A
                LEFT JOIN categorias B ON A.idcategoria = B.idcategoria
                WHERE A.activo = '1'
                ORDER BY A.precio $orden";

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerEstadisticas()
    {
        $sql = "SELECT 
                COUNT(*) as total_productos,
                COUNT(CASE WHEN activo = '1' THEN 1 END) as productos_activos,
                COUNT(CASE WHEN activo = '0' THEN 1 END) as productos_inactivos,
                AVG(precio) as precio_promedio,
                MIN(precio) as precio_minimo,
                MAX(precio) as precio_maximo
                FROM productos";

        $lstRetorno = DB::select($sql);

        return $lstRetorno[0];
    }

    public function obtenerSinImagen()
    {
        $sql = "SELECT 
                A.idproducto,
                A.nombre,
                A.descripcion,
                A.precio,
                A.imagen,
                A.idcategoria,
                B.nombre as nombre_categoria,
                A.activo
                FROM productos A
                LEFT JOIN categorias B ON A.idcategoria = B.idcategoria
                WHERE (A.imagen IS NULL OR A.imagen = '') AND A.activo = '1'
                ORDER BY A.nombre";

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    // Eliminar cantidad (poner en 0) o eliminar producto
    public function eliminarCantidad($id)
    {
        $sql = 'UPDATE productos SET cantidad = 0 WHERE idproducto = ?';
        $affected = DB::update($sql, [$id]);

        return $affected;
    }

    public function eliminar($id)
    {
        $sql = 'DELETE FROM productos WHERE idproducto = ?';
        $affected = DB::delete($sql, [$id]);

        return $affected;
    }

    public function opiniones()
    {
        return $this->hasMany(Opinion::class, 'idproducto', 'idproducto');
    }
      public function categoria()
    {
        return $this->belongsTo('App\\Entidades\\Categoria', 'idcategoria', 'idcategoria');
    }
}
