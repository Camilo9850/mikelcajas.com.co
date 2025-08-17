<?php

namespace App\Entidades\Sistema;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\db;
use Illuminate\Support\Facades\Session;
use DateTime;


class Pedido extends Model
{
    protected $table = 'pedidos';
    public $timestamps = false; // porque tu tabla tiene created_at y updated_at

protected $fillable = [
    'numero_pedido',
    'referencia_pago',
    'idcliente',
    'fecha_pedido',
    'fk_estadopedido',
    'idsucursal',
    'fecha',
    'total',
    'pago',
    'estado',
    'observaciones',
    'wompi_status',
    'wompi_transaction_id',
    'recoger_tienda',
];


    protected $hidden = [];

 public function cargarDesdeRequest($request)
{
    $this->idpedido = $request->input('id') != '0' ? $request->input('id') : $this->idpedido;

    $this->numero_pedido = $request->input('txtNumeroPedido');
    $this->referencia_pago = $request->input('txtReferenciaPago');
    $this->idcliente = $request->input('lstCliente');
    $this->fecha_pedido = $request->input('txtFechaPedido');
    $this->fk_estado_pedido = $request->input('lstEstadoPedido');
    $this->idsucursal = $request->input('lstSucursal');
    $this->fecha = $request->input('txtFecha');
    $this->total = $request->input('txtTotal');
    $this->pago = $request->input('lstPago');
    $this->estado = $request->input('lstEstado');
    $this->observaciones = $request->input('txtObservaciones');
    $this->wompi_status = $request->input('txtWompiStatus');
    $this->wompi_transaction_id = $request->input('txtWompiTransactionId');
    $this->recoger_tienda = $request->input('chkRecogerTienda');

    // created_at y updated_at los maneja Laravel automáticamente
}

    // 🔹 Método para generar referencia única
    public function generarReferenciaPago()
    {
        do {
            $referencia = 'PED-' . $this->idcliente . '-' . time() . '-' . mt_rand(1000, 9999);
            $existe = DB::table('pedidos')->where('referencia_pago', $referencia)->exists();
        } while ($existe);

        $this->referencia_pago = $referencia;
    }

public function obtenerFiltrado()
{
    $request = $_REQUEST;
    $columns = [
        0 => 'A.idpedido',
        1 => 'B.nombre',
        2 => 'C.nombre',
        3 => 'A.fecha_pedido',
        4 => 'A.total',
        5 => 'A.estado',
    ];

    $sql = "SELECT 
                A.idpedido,
                A.numero_pedido,
                A.referencia_pago,
                A.idcliente,
                B.nombre AS nombre_cliente,
                B.apellido AS apellido_cliente,
                A.idsucursal,
                C.nombre AS nombre_sucursal,
                A.fecha_pedido AS fecha, -- 🔹 Alias corregido
                A.total,
                A.pago,
                A.estado,
                A.observaciones,
                A.wompi_status,
                A.wompi_transaction_id,
                A.recoger_tienda
            FROM pedidos A
            INNER JOIN clientes B ON A.idcliente = B.idcliente
            LEFT JOIN sucursales C ON A.idsucursal = C.idsucursal
            WHERE 1=1";

    if (!empty($request['search']['value'])) {
        $search = $request['search']['value'];
        $sql .= " AND (
            B.nombre LIKE '%$search%' 
            OR B.apellido LIKE '%$search%' 
            OR C.nombre LIKE '%$search%' 
            OR A.estado LIKE '%$search%' 
            OR A.idpedido LIKE '%$search%' 
            OR A.referencia_pago LIKE '%$search%' 
            OR A.numero_pedido LIKE '%$search%'
        )";
    }

    $sql .= ' ORDER BY '.$columns[$request['order'][0]['column']].' '.$request['order'][0]['dir'];

    return DB::select($sql);
}

public function obtenerTodos()
{
    $sql = "SELECT 
                A.idpedido,
                A.numero_pedido,
                A.referencia_pago,
                A.idcliente,
                B.nombre AS nombre_cliente,
                B.apellido AS apellido_cliente,
                A.idsucursal,
                C.nombre AS nombre_sucursal,
                A.fecha_pedido AS fecha, -- 🔹 Alias corregido
                A.total,
                A.pago,
                A.estado,
                A.observaciones,
                A.wompi_status,
                A.wompi_transaction_id,
                A.recoger_tienda
            FROM pedidos A
            LEFT JOIN clientes B ON A.idcliente = B.idcliente
            LEFT JOIN sucursales C ON A.idsucursal = C.idsucursal
            ORDER BY A.fecha_pedido DESC";

    return DB::select($sql);
}



    public function obtenerPorId($idpedido)
    {
        $sql = "SELECT
                    A.idpedido,
                    A.idcliente,
                    B.nombre as nombre_cliente,
                    B.apellido as apellido_cliente,
                    A.idsucursal,
                    C.nombre as nombre_sucursal,
                    A.fecha,
                    A.total,
                    A.estado,
                    A.observaciones,
                    A.referencia_pago
                FROM pedidos A
                LEFT JOIN clientes B ON A.idcliente = B.idcliente
                LEFT JOIN sucursales C ON A.idsucursal = C.idsucursal
                WHERE A.idpedido = '$idpedido'";

        $lstRetorno = DB::select($sql);

        if (count($lstRetorno) > 0) {
            $this->idpedido = $lstRetorno[0]->idpedido;
            $this->idcliente = $lstRetorno[0]->idcliente;
            $this->idsucursal = $lstRetorno[0]->idsucursal;
            $this->fecha = $lstRetorno[0]->fecha;
            $this->total = $lstRetorno[0]->total;
            $this->estado = $lstRetorno[0]->estado;
            $this->observaciones = $lstRetorno[0]->observaciones;
            $this->referencia_pago = $lstRetorno[0]->referencia_pago;

            return $lstRetorno[0];
        }
        return null;
    }

public function obtenerPorCliente($idcliente)
{
    $sql = "SELECT 
                A.idpedido,
                A.idcliente,
                B.nombre AS nombre_cliente,
                B.apellido AS apellido_cliente,
                A.idsucursal,
                C.nombre AS nombre_sucursal,
                A.fecha_pedido AS fecha, -- 🔹 Alias corregido
                A.total,
                A.estado,
                A.observaciones,
                A.referencia_pago
            FROM pedidos A
            LEFT JOIN clientes B ON A.idcliente = B.idcliente
            LEFT JOIN sucursales C ON A.idsucursal = C.idsucursal
            WHERE A.idcliente = '$idcliente'
            ORDER BY A.fecha_pedido DESC";

    return DB::select($sql);
}

public function obtenerPorEstado($estado)
{
    $sql = "SELECT 
                A.idpedido,
                A.idcliente,
                B.nombre AS nombre_cliente,
                B.apellido AS apellido_cliente,
                A.idsucursal,
                C.nombre AS nombre_sucursal,
                A.fecha_pedido AS fecha, -- 🔹 Alias corregido
                A.total,
                A.estado,
                A.observaciones,
                A.referencia_pago
            FROM pedidos A
            LEFT JOIN clientes B ON A.idcliente = B.idcliente
            LEFT JOIN sucursales C ON A.idsucursal = C.idsucursal
            WHERE A.estado = '$estado'
            ORDER BY A.fecha_pedido DESC";

    return DB::select($sql);
}

 public function obtenerPorFecha($fechaInicio, $fechaFin)
{
    $sql = "SELECT 
                A.idpedido,
                A.idcliente,
                B.nombre AS nombre_cliente,
                B.apellido AS apellido_cliente,
                A.idsucursal,
                C.nombre AS nombre_sucursal,
                A.fecha_pedido AS fecha, -- 🔹 Alias corregido
                A.total,
                A.estado,
                A.observaciones,
                A.referencia_pago
            FROM pedidos A
            LEFT JOIN clientes B ON A.idcliente = B.idcliente
            LEFT JOIN sucursales C ON A.idsucursal = C.idsucursal
            WHERE DATE(A.fecha_pedido) BETWEEN '$fechaInicio' AND '$fechaFin'
            ORDER BY A.fecha_pedido DESC";

    return DB::select($sql);
}

    public function calcularTotal($idpedido)
    {
        $sql = "SELECT 
                COALESCE(SUM(subtotal), 0) as total
                FROM pedido_productos
                WHERE idpedido = '$idpedido'";

        $lstRetorno = DB::select($sql);
        $this->total = $lstRetorno[0]->total;

        return $this->total;
    }

    public function insertar()
    {
        $now = new \DateTime;

        $sql = 'INSERT INTO pedidos (
                idcliente,
                idsucursal,
                fecha,
                total,
                estado,
                observaciones,
                referencia_pago
                ) VALUES (?, ?, ?, ?, ?, ?, ?);';

        DB::insert($sql, [
            $this->idcliente,
            $this->idsucursal,
            $this->fecha ?? $now->format('Y-m-d H:i:s'),
            $this->total ?? 0,
            $this->estado ?? 'pendiente',
            $this->observaciones,
            $this->referencia_pago,
        ]);

        return $this->idpedido = DB::getPdo()->lastInsertId();
    }

    public function guardar()
    {
        $sql = "UPDATE pedidos SET
            idcliente='$this->idcliente',
            idsucursal='$this->idsucursal',
            fecha='$this->fecha',
            total='$this->total',
            estado='$this->estado',
            observaciones='$this->observaciones',
            referencia_pago='$this->referencia_pago'
            WHERE idpedido= ?";

        DB::update($sql, [$this->idpedido]);
    }

    public function cambiarEstado($nuevoEstado)
    {
        $this->estado = $nuevoEstado;
        $sql = "UPDATE pedidos SET
            estado='$this->estado'
            WHERE idpedido= ?";

        return DB::update($sql, [$this->idpedido]);
    }

    public function actualizarTotal()
    {
        $this->calcularTotal($this->idpedido);
        $sql = "UPDATE pedidos SET
            total='$this->total'
            WHERE idpedido= ?";

        return DB::update($sql, [$this->idpedido]);
    }

    public function obtenerEstadisticas()
    {
        $sql = 'SELECT 
                COUNT(*) as total_pedidos,
                SUM(total) as monto_total,
                AVG(total) as promedio_pedido,
                estado,
                COUNT(*) as cantidad_por_estado
                FROM pedidos
                GROUP BY estado';

        return DB::select($sql);
    }
}
