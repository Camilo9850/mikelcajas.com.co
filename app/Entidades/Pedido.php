<?php

namespace App\Entidades;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Pedido extends Model
   
{
    // Relación: cada pedido pertenece a un cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'idcliente', 'idcliente');
    }
    // Devuelve los pedidos de un cliente con JOIN a sucursales
    public function obtenerPedidosPorClienteConJoin($idCliente)
    {
        $sql = 'SELECT p.idpedido, s.nombre as sucursal, p.numero_pedido, p.estado, p.fecha_pedido, p.total FROM pedidos p INNER JOIN sucursales s ON p.idsucursal = s.idsucursal WHERE p.idcliente = ? ORDER BY p.fecha_pedido DESC';

        return DB::select($sql, [$idCliente]);
    }

    // Devuelve los productos relacionados a un pedido
    public function obtenerPorPedido($idPedido)
    {
        $sql = 'SELECT pp.*, p.nombre as nombre, p.imagen as imagen FROM pedido_productos pp INNER JOIN productos p ON pp.idproducto = p.idproducto WHERE pp.idpedido = ?';

        return DB::select($sql, [$idPedido]);
    }

    public function obtenerPorCliente($idCliente)
    {
        $sql = 'SELECT p.idpedido, s.nombre as sucursal, p.numero_pedido, p.estado, p.fecha_pedido, p.total FROM pedidos p INNER JOIN sucursales s ON p.idsucursal = s.idsucursal WHERE p.idcliente = ? ORDER BY p.fecha_pedido DESC';

        return DB::select($sql, [$idCliente]);
    }

    protected $table = 'pedidos';

    protected $primaryKey = 'idpedido';

    public $timestamps = true;

    protected $fillable = [
        'numero_pedido', 'idcliente', 'fecha_pedido', 'total', 'fk_estadopedido', 'observaciones', 'referencia_pago', 'recoger_tienda',
    ];

    /**
     * Genera y guarda una referencia única de pago para Wompi
     */
    public function generarReferenciaPago()
    {
        $this->referencia_pago = 'PEDIDO-'.$this->idpedido.'-'.date('YmdHis');
        $this->save();
    }

    protected $hidden = [

    ];

    // Elimina todos los pedidos de un cliente
    public function eliminarPorCliente($idCliente)
    {
        $sql = 'DELETE FROM pedidos WHERE idcliente = ?';
        DB::delete($sql, [$idCliente]);
    }

    public function cargarDesdeRequest($request)
    {
        $this->idpedido = $request->input('id') != '0' ? $request->input('id') : $this->idpedido;
        $this->numero_pedido = $request->input('numero_pedido');
        $this->idcliente = $request->input('idcliente');
        $this->total = $request->input('total');
        // Mapear el estado textual a su ID correspondiente
        $estado = $request->input('estado');
    $this->estado = $estado; // Asignar el texto del estado
        switch (strtolower(trim($estado))) {
            case 'pendiente':
            case 'pendiente de pago':
                $this->fk_estadopedido = 1; break;
            case 'procesando':
            case 'en proceso':
            case 'en proceso de envío':
                $this->fk_estadopedido = 2; break;
            case 'enviado':
                $this->fk_estadopedido = 3; break;
            case 'entregado':
                $this->fk_estadopedido = 4; break;
            case 'cancelado':
                $this->fk_estadopedido = 5; break;
            case 'devuelto':
                $this->fk_estadopedido = 6; break;
            default:
                $this->fk_estadopedido = 1; break;
        }
        $this->observaciones = $request->input('observaciones', '');
        $this->pago = $request->input('pago', '');
        $this->idsucursal = $request->input('idsucursal', 1); // Valor por defecto
        $this->fecha_pedido = $request->input('fecha_pedido', date('Y-m-d H:i:s'));
        $this->recoger_tienda = $request->input('recoger_tienda', 0);
    }

    public function obtenerFiltrado($aParametros = [])
    {
        $request = count($aParametros) > 0 ? $aParametros : $_REQUEST;
        $columns = [
            0 => 'A.numero_pedido',
            1 => 'B.nombre',
            2 => 'A.fecha_pedido',
            3 => 'A.total',
            4 => 'C.nombre', // Estado como nombre
        ];
        $sql = "SELECT 
                A.idpedido,
                A.numero_pedido,
                A.fecha_pedido,
                A.total,
                C.nombre as estado,
                A.observaciones,
                CONCAT(B.nombre, ' ', B.apellido) as cliente_nombre,
                B.correo as cliente_email
                FROM pedidos A
                LEFT JOIN clientes B ON A.idcliente = B.idcliente
                LEFT JOIN estado_pedidos C ON A.fk_estadopedido = C.idestado_pedido
                WHERE 1=1";

        // Realiza el filtrado
        if (isset($request['search']) && isset($request['search']['value']) && ! empty($request['search']['value'])) {
            $sql .= " AND ( A.numero_pedido LIKE '%".$request['search']['value']."%' ";
            $sql .= " OR B.nombre LIKE '%".$request['search']['value']."%' ";
            $sql .= " OR B.apellido LIKE '%".$request['search']['value']."%' ";
            $sql .= " OR C.nombre LIKE '%".$request['search']['value']."%' )";
        }

        // Agregar ordenamiento solo si existe en la request
        if (isset($request['order']) && isset($request['order'][0]['column']) && isset($request['order'][0]['dir'])) {
            $sql .= ' ORDER BY '.$columns[$request['order'][0]['column']].' '.$request['order'][0]['dir'];
        } else {
            $sql .= ' ORDER BY A.fecha_pedido DESC'; // Orden por defecto
        }

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerTodos()
    {
        $sql = "SELECT 
                A.idpedido,
                A.numero_pedido,
                A.fecha_pedido,
                A.total,
                C.nombre as estado,
                A.observaciones,
                CONCAT(B.nombre, ' ', B.apellido) as cliente_nombre
                FROM pedidos A
                LEFT JOIN clientes B ON A.idcliente = B.idcliente
                LEFT JOIN estado_pedidos C ON A.fk_estadopedido = C.idestado_pedido
                ORDER BY A.fecha_pedido DESC";

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerPorId($idpedido)
    {
        $sql = "SELECT 
                A.idpedido,
                A.numero_pedido,
                A.idcliente,
                A.fecha_pedido,
                A.total,
                A.fk_estadopedido,
                C.nombre as estado,
                A.observaciones,
                A.idsucursal,
                S.nombre as sucursal,
                A.pago
                FROM pedidos A
                LEFT JOIN estado_pedidos C ON A.fk_estadopedido = C.idestado_pedido
                LEFT JOIN sucursales S ON A.idsucursal = S.idsucursal
                WHERE A.idpedido = $idpedido";

        $lstRetorno = DB::select($sql);

        if (count($lstRetorno) > 0) {
            $this->idpedido = $lstRetorno[0]->idpedido;
            $this->numero_pedido = $lstRetorno[0]->numero_pedido;
            $this->idcliente = $lstRetorno[0]->idcliente;
            $this->fecha_pedido = $lstRetorno[0]->fecha_pedido;
            $this->total = $lstRetorno[0]->total;
            $this->fk_estadopedido = $lstRetorno[0]->fk_estadopedido;
            $this->estado = $lstRetorno[0]->estado;
            $this->observaciones = $lstRetorno[0]->observaciones;
            $this->idsucursal = $lstRetorno[0]->idsucursal;
            $this->sucursal = $lstRetorno[0]->sucursal;
            $this->pago = $lstRetorno[0]->pago;

            return $this;
        }

        return null;
    }

    public function guardar()
    {
        // Automatizar cambio de estado: si pago está marcado como recibido, pasar a 'Procesando'
        if (strtolower(trim($this->pago)) == 'recibido' && $this->fk_estadopedido == 1) {
            // Buscar el ID de estado 'Procesando'
            $estadoProcesando = DB::table('estado_pedidos')->where('nombre', 'Procesando')->first();
            if ($estadoProcesando) {
                $this->fk_estadopedido = $estadoProcesando->idestado_pedido;
                $this->estado = $estadoProcesando->nombre;
            }
        }
        // Obtener el nombre del estado desde la tabla estado_pedidos
        $estadoNombre = DB::table('estado_pedidos')
            ->where('idestado_pedido', $this->fk_estadopedido)
            ->value('nombre');

        $sql = 'UPDATE pedidos SET
            numero_pedido = ?,
            idcliente = ?,
            idsucursal = ?,
            fecha_pedido = ?,
            total = ?,
            fk_estadopedido = ?,
            estado = ?,
            observaciones = ?,
            pago = ?,
            recoger_tienda = ?
            WHERE idpedido = ?';
        $affected = DB::update($sql, [
            $this->numero_pedido,
            $this->idcliente,
            $this->idsucursal,
            $this->fecha_pedido,
            $this->total,
            $this->fk_estadopedido,
            $estadoNombre,
            $this->observaciones,
            $this->pago,
            $this->recoger_tienda,
            $this->idpedido,
        ]);

        return $affected;
    }

    public function eliminar()
    {
        $sql = "UPDATE pedidos SET estado='cancelado' WHERE idpedido=?";
        $affected = DB::update($sql, [$this->idpedido]);
    }

    public function insertar()
    {
        // Generar número de pedido genérico si no se recibe uno
        if (empty($this->numero_pedido)) {
            $this->numero_pedido = 'PED-'.date('Ymd').'-'.rand(1000, 9999);
        }
        // Si fecha_pedido está vacía o nula, asigna la fecha y hora actual
        if (empty($this->fecha_pedido)) {
            $this->fecha_pedido = date('Y-m-d H:i:s');
        }
        if (! isset($this->recoger_tienda)) {
            $this->recoger_tienda = 0;
        }
        $sql = 'INSERT INTO pedidos (numero_pedido, idcliente, idsucursal, fecha_pedido, total, fk_estadopedido, observaciones, pago, recoger_tienda) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)';
        $result = DB::insert($sql, [
            $this->numero_pedido,
            $this->idcliente,
            $this->idsucursal,
            $this->fecha_pedido,
            $this->total,
            $this->fk_estadopedido,
            $this->observaciones,
            $this->pago,
            $this->recoger_tienda,
        ]);
        $this->idpedido = DB::getPdo()->lastInsertId();

        return $this->idpedido;
    }

public function eliminarDefinitivo($id)
{
    // Eliminar productos relacionados al pedido
    DB::table('pedido_productos')->where('idpedido', $id)->delete();

    // Eliminar el pedido
    $sql = 'DELETE FROM pedidos WHERE idpedido=?';
    $affected = DB::delete($sql, [$id]);

    return $affected;
}
    /**
     * Elimina todos los pedidos y sus productos relacionados
     */
    public function eliminarTodosPedidos()
    {
        $ids = DB::table('pedidos')->pluck('idpedido');
        foreach ($ids as $id) {
            // Elimina productos relacionados
            DB::table('pedido_productos')->where('idpedido', $id)->delete();
            // Elimina el pedido
            DB::table('pedidos')->where('idpedido', $id)->delete();
        }
        return true;
    } // Relación: cada pedido tiene un estado
    public function estadoPedido()
    {
        return $this->belongsTo(\App\Entidades\Estado_pedido::class, 'fk_estadopedido', 'idestado_pedido');
    }

    
}
