<?php

namespace App\Entidades;

use Illuminate\Support\Facades\DB;

class Carrito
{
    public $idcarrito;
    public $fk_idcliente;
    public $fk_idproducto;
    public $fk_idsucursal;
    public $cantidad;

    public function __construct($idcarrito = null, $fk_idcliente = null, $fk_idproducto = null, $fk_idsucursal = null, $cantidad = null)
    {
        $this->idcarrito = $idcarrito;
        $this->fk_idcliente = $fk_idcliente;
        $this->fk_idproducto = $fk_idproducto;
        $this->fk_idsucursal = $fk_idsucursal;
        $this->cantidad = $cantidad;
    }


    public function obtenerPorClienteProducto($idCliente, $idProducto)
    {
        $sql = 'SELECT * FROM carritos WHERE fk_idcliente = ? AND fk_idproducto = ? LIMIT 1';
        $result = DB::select($sql, [$idCliente, $idProducto]);
        return count($result) ? $result[0] : null;
    }

    public function obtenerPorId($idcarrito)
    {
        $sql = 'SELECT idcarrito, fk_idcliente, fk_idproducto, fk_idsucursal, cantidad FROM carritos WHERE idcarrito = ?';
        $result = DB::select($sql, [$idcarrito]);

        if (count($result) > 0) {
            $fila = $result[0];
            $carrito = new Carrito();
            $carrito->idcarrito = $fila->idcarrito;
            $carrito->fk_idcliente = $fila->fk_idcliente;
            $carrito->fk_idproducto = $fila->fk_idproducto;
            $carrito->fk_idsucursal = $fila->fk_idsucursal;
            $carrito->cantidad = $fila->cantidad;
            return $carrito;
        }
        return null;
    }

        public function insertar()
        {
            // Insertar en el carrito incluyendo sucursal
            $sql = 'INSERT INTO carritos (fk_idcliente, fk_idproducto, fk_idsucursal, cantidad) VALUES (?, ?, ?, ?)';
            DB::insert($sql, [
                $this->fk_idcliente,
                $this->fk_idproducto,
                $this->fk_idsucursal,
                $this->cantidad,
            ]);

            return $this->idcarrito = DB::getPdo()->lastInsertId();
        }

        public function guardar()
        {
            $sql = 'UPDATE carritos SET fk_idcliente = ?, fk_idproducto = ?, fk_idsucursal = ?, cantidad = ? WHERE idcarrito = ?';
            $affected = DB::update($sql, [
                $this->fk_idcliente,
                $this->fk_idproducto,
                $this->fk_idsucursal,
                $this->cantidad,
                $this->idcarrito,
            ]);

            return $affected;
        }

        public function eliminar($idcarrito)
        {
            $sql = 'DELETE FROM carritos WHERE idcarrito = ?';

            return DB::delete($sql, [$idcarrito]);
        }

        // Alias del método guardar para compatibilidad
        public function actualizar()
        {
            return $this->guardar();
        }

        public function obtenerPorCliente($idCliente)
        {
            $sql = 'SELECT c.*, p.nombre, p.descripcion, p.imagen, p.precio, (p.precio * c.cantidad) as subtotal
                    FROM carritos c
                    INNER JOIN productos p ON p.idproducto = c.fk_idproducto
                    WHERE c.fk_idcliente = ?';
            $result = DB::select($sql, [$idCliente]);

            // Asegurarse de devolver un array, aunque esté vacío
            return is_array($result) ? $result : [];
        }

    public function actualizarCantidad($idcarrito, $cantidad)
    {
        $sql = 'UPDATE carritos SET cantidad = ? WHERE idcarrito = ?';
        return DB::update($sql, [$cantidad, $idcarrito]);
    }

        // Eliminar todos los productos del carrito de un cliente
        public function eliminarPorCliente($idCliente)
        {
            $sql = 'DELETE FROM carritos WHERE fk_idcliente = ?';

            return DB::delete($sql, [$idCliente]);
        }
    }
