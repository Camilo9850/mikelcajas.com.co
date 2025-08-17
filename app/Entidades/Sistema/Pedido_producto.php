<?php

namespace App\Entidades\Sistema;

use DB;
use Illuminate\Database\Eloquent\Model;

class Pedido_producto extends Model
{
    protected $table = 'pedido_productos';

    public $timestamps = false;

    protected $fillable = [
        'idpedido', 'idproducto', 'cantidad', 'precio_unitario', 'subtotal',
    ];

    protected $hidden = [

    ];

    public function cargarDesdeRequest($request)
    {
        $this->idpedido = $request->input('idpedido');
        $this->idproducto = $request->input('idproducto');
        $this->cantidad = $request->input('txtCantidad');
        $this->precio_unitario = $request->input('txtPrecioUnitario');
        $this->subtotal = $request->input('txtSubtotal');
    }

    public function obtenerFiltrado()
    {
        $request = $_REQUEST;
        $columns = [
            0 => 'A.idpedido',
            1 => 'B.nombre',
            2 => 'A.cantidad',
            3 => 'A.precio_unitario',
            4 => 'A.subtotal',
        ];
        $sql = 'SELECT 
                A.idpedido,
                A.idproducto,
                B.nombre as nombre_producto,
                A.cantidad,
                A.precio_unitario,
                A.subtotal
                FROM pedido_productos A
                LEFT JOIN productos B ON A.idproducto = B.idproducto
                WHERE 1=1';

        // Realiza el filtrado
        if (! empty($request['search']['value'])) {
            $sql .= " AND ( B.nombre LIKE '%".$request['search']['value']."%' ";
            $sql .= " OR A.cantidad LIKE '%".$request['search']['value']."%' ";
            $sql .= " OR A.precio_unitario LIKE '%".$request['search']['value']."%' )";
        }
        $sql .= ' ORDER BY '.$columns[$request['order'][0]['column']].'   '.$request['order'][0]['dir'];

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerTodos()
    {
        $sql = 'SELECT 
                A.idpedido,
                A.idproducto,
                B.nombre as nombre_producto,
                A.cantidad,
                A.precio_unitario,
                A.subtotal
                FROM pedido_productos A
                LEFT JOIN productos B ON A.idproducto = B.idproducto';

        $sql .= ' ORDER BY A.idpedido, B.nombre';
        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerPorPedido($idpedido)
    {
        $sql = "SELECT 
                A.idpedido,
                A.idproducto,
                B.nombre as nombre_producto,
                A.cantidad,
                A.precio_unitario,
                A.subtotal
                FROM pedido_productos A
                LEFT JOIN productos B ON A.idproducto = B.idproducto
                WHERE A.idpedido = '$idpedido'";

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerPorProducto($idproducto)
    {
        $sql = "SELECT 
                A.idpedido,
                A.idproducto,
                B.nombre as nombre_producto,
                A.cantidad,
                A.precio_unitario,
                A.subtotal
                FROM pedido_productos A
                LEFT JOIN productos B ON A.idproducto = B.idproducto
                WHERE A.idproducto = '$idproducto'";

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function calcularSubtotal()
    {
        $this->subtotal = $this->cantidad * $this->precio_unitario;

        return $this->subtotal;
    }

    public function insertar()
    {
        // Calcular subtotal antes de insertar
        $this->calcularSubtotal();

        $sql = 'INSERT INTO pedido_productos (
                idpedido,
                idproducto,
                cantidad,
                precio_unitario,
                subtotal
                ) VALUES (?, ?, ?, ?, ?);';
        $result = DB::insert($sql, [
            $this->idpedido,
            $this->idproducto,
            $this->cantidad,
            $this->precio_unitario,
            $this->subtotal,
        ]);

        return $result;
    }

    public function guardar()
    {
        // Calcular subtotal antes de guardar
        $this->calcularSubtotal();

        $sql = "UPDATE pedido_productos SET
            cantidad='$this->cantidad',
            precio_unitario='$this->precio_unitario',
            subtotal='$this->subtotal'
            WHERE idpedido= ? AND idproducto= ?";
        $affected = DB::update($sql, [$this->idpedido, $this->idproducto]);
    }

    public function eliminar($idpedido, $idproducto)
    {
        $sql = 'DELETE FROM pedido_productos 
                WHERE idpedido = ? AND idproducto = ?';
        $affected = DB::delete($sql, [$idpedido, $idproducto]);

        return $affected;
    }

    public function obtenerTotalPorPedido($idpedido)
    {
        $sql = "SELECT 
                SUM(subtotal) as total
                FROM pedido_productos
                WHERE idpedido = '$idpedido'";

        $lstRetorno = DB::select($sql);

        return $lstRetorno[0]->total ?? 0;
    }
}
