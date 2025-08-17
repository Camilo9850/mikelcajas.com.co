<?php

namespace App\Entidades;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class PedidoProducto extends Model
{
    protected $table = 'pedido_productos';

    public $timestamps = false;

    protected $fillable = [
        'idpedido',
        'idproducto',
        'cantidad',
        'precio_unitario',
        'subtotal',
    ];

    public function cargarDesdeArray($data)
    {
        $this->idpedido = $data['idpedido'] ?? $this->idpedido;
        $this->idproducto = $data['idproducto'] ?? $this->idproducto;
        $this->cantidad = $data['cantidad'] ?? 1;
        $this->precio_unitario = $data['precio_unitario'] ?? 0;
        $this->subtotal = $data['subtotal'] ?? ($this->cantidad * $this->precio_unitario);
    }

    public function insertar()
    {
        // Verifica si ya existe el producto en el pedido
        $existe = DB::table($this->table)
            ->where('idpedido', $this->idpedido)
            ->where('idproducto', $this->idproducto)
            ->first();
        if ($existe) {
            // Si existe, suma la cantidad y actualiza el subtotal
            $nuevaCantidad = $existe->cantidad + $this->cantidad;
            $nuevoSubtotal = $nuevaCantidad * $this->precio_unitario;
            DB::table($this->table)
                ->where('idpedido', $this->idpedido)
                ->where('idproducto', $this->idproducto)
                ->update([
                    'cantidad' => $nuevaCantidad,
                    'subtotal' => $nuevoSubtotal,
                ]);
        } else {
            // Si no existe, inserta el registro normalmente
            DB::table($this->table)->insert([
                'idpedido' => $this->idpedido,
                'idproducto' => $this->idproducto,
                'cantidad' => $this->cantidad,
                'precio_unitario' => $this->precio_unitario,
                'subtotal' => $this->subtotal,
            ]);
        }
    }

    public function obtenerPorPedido($idpedido)
    {
        $sql = 'SELECT * FROM pedido_productos WHERE idpedido = ?';

        return DB::select($sql, [$idpedido]);
    }

    public function eliminarPorPedido($idpedido)
    {
        $sql = 'DELETE FROM pedido_productos WHERE idpedido = ?';

        return DB::delete($sql, [$idpedido]);
    }
}
