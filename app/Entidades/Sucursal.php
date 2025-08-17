<?php

namespace App\Entidades;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Sucursal extends Model
{
    public function eliminar()
    {
        $sql = 'DELETE FROM sucursales WHERE idsucursal = ?';

        return DB::delete($sql, [$this->idsucursal]);
    }

    protected $table = 'sucursales';

    public $timestamps = false;

    protected $fillable = [
        'idsucursal', 'nombre', 'direccion', 'telefono', 'email', 'ciudad', 'estado',
    ];

    protected $hidden = [

    ];

    public function cargarDesdeRequest($request)
    {
        $this->idsucursal = $request->input('id') != '0' ? $request->input('id') : $this->idsucursal;
        $this->nombre = $request->input('txtNombre');
        $this->direccion = $request->input('txtDireccion');
        $this->telefono = $request->input('txtTelefono');
        $this->email = $request->input('txtEmail');
        $this->ciudad = $request->input('txtCiudad');
        $this->estado = $request->input('lstEstado');
    }

    public function obtenerFiltrado($aParametros)
    {
        $request = $aParametros;
        $columns = [
            0 => 'A.nombre',
            1 => 'A.direccion',
            2 => 'A.telefono',
            3 => 'A.email',
            4 => 'A.ciudad',
            5 => 'A.estado',
        ];
        $sql = 'SELECT 
                A.idsucursal,
                A.nombre,
                A.direccion,
                A.telefono,
                A.email,
                A.ciudad,
                A.estado
                FROM sucursales A
                WHERE 1=1';

        // Realiza el filtrado
        if (! empty($request['search']['value'])) {
            $sql .= " AND ( A.nombre LIKE '%".$request['search']['value']."%' ";
            $sql .= " OR A.direccion LIKE '%".$request['search']['value']."%' ";
            $sql .= " OR A.telefono LIKE '%".$request['search']['value']."%' ";
            $sql .= " OR A.email LIKE '%".$request['search']['value']."%' ";
            $sql .= " OR A.ciudad LIKE '%".$request['search']['value']."%' )";
        }

        // Filtros específicos
        if (! empty($request['nombre'])) {
            $sql .= " AND A.nombre LIKE '%".$request['nombre']."%'";
        }
        if (! empty($request['ciudad'])) {
            $sql .= " AND A.ciudad LIKE '%".$request['ciudad']."%'";
        }
        if (! empty($request['estado'])) {
            $sql .= " AND A.estado = '".$request['estado']."'";
        }

        // Verificar si hay parámetros de ordenamiento
        if (isset($request['order'][0]['column']) && isset($request['order'][0]['dir'])) {
            $sql .= ' ORDER BY '.$columns[$request['order'][0]['column']].' '.$request['order'][0]['dir'];
        } else {
            $sql .= ' ORDER BY A.nombre ASC';
        }

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerTodos()
    {
        $sql = "SELECT 
                A.idsucursal,
                A.nombre,
                A.direccion,
                A.telefono,
                A.email,
                A.ciudad,
                A.estado
                FROM sucursales A
                WHERE A.estado = 'activa' ";

        $sql .= ' ORDER BY A.nombre';
        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerPorId($idsucursal)
    {
        $sql = "SELECT
                    idsucursal,
                    nombre,
                    direccion,
                    telefono,
                    email,
                    ciudad,
                    estado
                    FROM sucursales
                    WHERE idsucursal = '$idsucursal'";
        $lstRetorno = DB::select($sql);

        if (count($lstRetorno) > 0) {
            $this->idsucursal = $lstRetorno[0]->idsucursal;
            $this->nombre = $lstRetorno[0]->nombre;
            $this->direccion = $lstRetorno[0]->direccion;
            $this->telefono = $lstRetorno[0]->telefono;
            $this->email = $lstRetorno[0]->email;
            $this->ciudad = $lstRetorno[0]->ciudad;
            $this->estado = $lstRetorno[0]->estado;

            return $lstRetorno[0];
        }

        return null;
    }

    public function obtenerPorNombre($nombre)
    {
        $sql = "SELECT
                    A.idsucursal,
                    A.nombre,
                    A.direccion,
                    A.telefono,
                    A.email,
                    A.activo
                    FROM sucursales A 
                    WHERE nombre = '$nombre'";
        $lstRetorno = DB::select($sql);

        if (count($lstRetorno) > 0) {
            $this->idsucursal = $lstRetorno[0]->idsucursal;
            $this->nombre = $lstRetorno[0]->nombre;
            $this->direccion = $lstRetorno[0]->direccion;
            $this->telefono = $lstRetorno[0]->telefono;
            $this->email = $lstRetorno[0]->email;
            $this->activo = $lstRetorno[0]->activo;

            return $lstRetorno[0];
        }

        return null;
    }

    public function obtenerPorEmail($email)
    {
        $sql = "SELECT
                    A.idsucursal,
                    A.nombre,
                    A.direccion,
                    A.telefono,
                    A.email,
                    A.activo
                    FROM sucursales A 
                    WHERE email = '$email'";
        $lstRetorno = DB::select($sql);

        if (count($lstRetorno) > 0) {
            $this->idsucursal = $lstRetorno[0]->idsucursal;
            $this->nombre = $lstRetorno[0]->nombre;
            $this->direccion = $lstRetorno[0]->direccion;
            $this->telefono = $lstRetorno[0]->telefono;
            $this->email = $lstRetorno[0]->email;
            $this->activo = $lstRetorno[0]->activo;

            return $lstRetorno[0];
        }

        return null;
    }

    public function verificarExistenciaNombre($nombre)
    {
        $sql = "SELECT 
            count(A.idsucursal) as cantidad
            FROM sucursales A 
            WHERE A.nombre = '$nombre'";

        $lstRetorno = DB::select($sql);

        return $lstRetorno[0]->cantidad > 0;
    }

    public function verificarExistenciaEmail($email)
    {
        $sql = "SELECT 
            count(A.idsucursal) as cantidad
            FROM sucursales A 
            WHERE A.email = '$email'";

        $lstRetorno = DB::select($sql);

        return $lstRetorno[0]->cantidad > 0;
    }

    public function insertar()
    {
        $sql = 'INSERT INTO sucursales (
                nombre,
                direccion,
                telefono,
                email,
                ciudad,
                estado
                ) VALUES (?, ?, ?, ?, ?, ?);';
        $result = DB::insert($sql, [
            $this->nombre,
            $this->direccion,
            $this->telefono,
            $this->email,
            $this->ciudad,
            $this->estado ?? 'activa',
        ]);

        return $this->idsucursal = DB::getPdo()->lastInsertId();
    }

    public function guardar()
    {
        $sql = "UPDATE sucursales SET
            nombre='$this->nombre',
            direccion='$this->direccion',
            telefono='$this->telefono',
            email='$this->email',
            ciudad='$this->ciudad',
            estado='$this->estado'
            WHERE idsucursal= ?";
        $affected = DB::update($sql, [$this->idsucursal]);
    }

    public function cambiarEstado($nuevoEstado)
    {
        $this->estado = $nuevoEstado;
        $sql = "UPDATE sucursales SET
            estado='$this->estado'
            WHERE idsucursal= ?";
        $affected = DB::update($sql, [$this->idsucursal]);

        return $affected;
    }

    public function obtenerPedidosPorSucursal($idsucursal)
    {
        $sql = "SELECT 
                COUNT(*) as total_pedidos,
                SUM(CASE WHEN estado = 'pendiente' THEN 1 ELSE 0 END) as pedidos_pendientes,
                SUM(CASE WHEN estado = 'entregado' THEN 1 ELSE 0 END) as pedidos_entregados,
                SUM(total) as monto_total
                FROM pedidos
                WHERE idsucursal = '$idsucursal'";

        $lstRetorno = DB::select($sql);

        return $lstRetorno[0];
    }

    public function obtenerVentasPorPeriodo($idsucursal, $fechaInicio, $fechaFin)
    {
        $sql = "SELECT 
                COUNT(*) as total_pedidos,
                SUM(total) as monto_total,
                AVG(total) as promedio_pedido,
                DATE(fecha) as fecha_venta
                FROM pedidos
                WHERE idsucursal = '$idsucursal' 
                AND DATE(fecha) BETWEEN '$fechaInicio' AND '$fechaFin'
                GROUP BY DATE(fecha)
                ORDER BY fecha_venta";

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerEstadisticasGenerales()
    {
        $sql = "SELECT 
                COUNT(*) as total_sucursales,
                COUNT(CASE WHEN activo = '1' THEN 1 END) as sucursales_activas,
                COUNT(CASE WHEN activo = '0' THEN 1 END) as sucursales_inactivas
                FROM sucursales";

        $lstRetorno = DB::select($sql);

        return $lstRetorno[0];
    }

    public function obtenerRankingVentas($fechaInicio = null, $fechaFin = null)
    {
        $sql = 'SELECT 
                A.idsucursal,
                A.nombre,
                A.direccion,
                COUNT(B.idpedido) as total_pedidos,
                COALESCE(SUM(B.total), 0) as monto_total
                FROM sucursales A
                LEFT JOIN pedidos B ON A.idsucursal = B.idsucursal';

        if ($fechaInicio && $fechaFin) {
            $sql .= " AND DATE(B.fecha) BETWEEN '$fechaInicio' AND '$fechaFin'";
        }

        $sql .= " WHERE A.activo = '1'
                GROUP BY A.idsucursal
                ORDER BY monto_total DESC";

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function buscarPorUbicacion($direccion)
    {
        $sql = "SELECT 
                A.idsucursal,
                A.nombre,
                A.direccion,
                A.telefono,
                A.email,
                A.activo
                FROM sucursales A
                WHERE A.direccion LIKE '%$direccion%' AND A.activo = '1'
                ORDER BY A.nombre";

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }
}
