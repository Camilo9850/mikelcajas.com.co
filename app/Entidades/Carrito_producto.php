<?php

namespace App\Entidades;

use DB;
use Illuminate\Database\Eloquent\Model;

class Carrito_producto extends Model
{
    protected $table = 'carrito_productos';

    public $timestamps = false;

    protected $fillable = [
        'idcarrito', 'idcliente', 'idproducto', 'cantidad', 'precio_unitario', 'subtotal', 'fecha_agregado',
    ];

    protected $hidden = [

    ];

    public function cargarDesdeRequest($request)
    {
        $this->idcliente = $request->input('idcliente');
        $this->idproducto = $request->input('idproducto');
        $this->cantidad = $request->input('txtCantidad');
        $this->precio_unitario = $request->input('txtPrecioUnitario');
        $this->subtotal = $request->input('txtSubtotal');
    }

    public function obtenerFiltrado()
    {
        $request = $_REQUEST;
        $columns = [
            0 => 'B.nombre',
            1 => 'C.nombre',
            2 => 'A.cantidad',
            3 => 'A.precio_unitario',
            4 => 'A.subtotal',
            5 => 'A.fecha_agregado',
        ];
        $sql = 'SELECT 
                A.idcarrito,
                A.idcliente,
                B.nombre as nombre_cliente,
                B.apellido as apellido_cliente,
                A.idproducto,
                C.nombre as nombre_producto,
                A.cantidad,
                A.precio_unitario,
                A.subtotal,
                A.fecha_agregado
                FROM carrito_productos A
                LEFT JOIN clientes B ON A.idcliente = B.idcliente
                LEFT JOIN productos C ON A.idproducto = C.idproducto
                WHERE 1=1';

        // Realiza el filtrado
        if (! empty($request['search']['value'])) {
            $sql .= " AND ( B.nombre LIKE '%".$request['search']['value']."%' ";
            $sql .= " OR B.apellido LIKE '%".$request['search']['value']."%' ";
            $sql .= " OR C.nombre LIKE '%".$request['search']['value']."%' ";
            $sql .= " OR A.cantidad LIKE '%".$request['search']['value']."%' )";
        }
        $sql .= ' ORDER BY '.$columns[$request['order'][0]['column']].'   '.$request['order'][0]['dir'];

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerPorCliente($idcliente)
    {
        $sql = "SELECT 
                A.idcarrito,
                A.idcliente,
                A.idproducto,
                C.nombre as nombre_producto,
                C.descripcion,
                C.imagen,
                A.cantidad,
                A.precio_unitario,
                A.subtotal,
                A.fecha_agregado
                FROM carrito_productos A
                LEFT JOIN productos C ON A.idproducto = C.idproducto
                WHERE A.idcliente = '$idcliente'
                ORDER BY A.fecha_agregado DESC";

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerPorClienteYProducto($idcliente, $idproducto)
    {
        $sql = "SELECT
                    idcarrito,
                    idcliente,
                    idproducto,
                    cantidad,
                    precio_unitario,
                    subtotal,
                    fecha_agregado
                    FROM carrito_productos
                    WHERE idcliente = '$idcliente' AND idproducto = '$idproducto'";
        $lstRetorno = DB::select($sql);

        if (count($lstRetorno) > 0) {
            $this->idcarrito = $lstRetorno[0]->idcarrito;
            $this->idcliente = $lstRetorno[0]->idcliente;
            $this->idproducto = $lstRetorno[0]->idproducto;
            $this->cantidad = $lstRetorno[0]->cantidad;
            $this->precio_unitario = $lstRetorno[0]->precio_unitario;
            $this->subtotal = $lstRetorno[0]->subtotal;
            $this->fecha_agregado = $lstRetorno[0]->fecha_agregado;

            return $lstRetorno[0];
        }

        return null;
    }

    public function calcularSubtotal()
    {
        $this->subtotal = $this->cantidad * $this->precio_unitario;

        return $this->subtotal;
    }

    public function agregarProducto($idcliente, $idproducto, $cantidad)
    {
        // Verificar si el producto ya está en el carrito
        $existente = $this->obtenerPorClienteYProducto($idcliente, $idproducto);

        if ($existente) {
            // Si existe, actualizar cantidad
            $this->cantidad = $existente->cantidad + $cantidad;
            $this->calcularSubtotal();

            return $this->actualizarCantidad();
        } else {
            // Si no existe, agregar nuevo
            $this->idcliente = $idcliente;
            $this->idproducto = $idproducto;
            $this->cantidad = $cantidad;

            // Obtener precio actual del producto
            $sqlPrecio = "SELECT precio FROM productos WHERE idproducto = '$idproducto'";
            $precio = DB::select($sqlPrecio);
            $this->precio_unitario = $precio[0]->precio;

            $this->calcularSubtotal();

            return $this->insertar();
        }
    }

    public function insertar()
    {
        $now = new \DateTime;

        $sql = 'INSERT INTO carrito_productos (
                idcliente,
                idproducto,
                cantidad,
                precio_unitario,
                subtotal,
                fecha_agregado
                ) VALUES (?, ?, ?, ?, ?, ?);';
        $result = DB::insert($sql, [
            $this->idcliente,
            $this->idproducto,
            $this->cantidad,
            $this->precio_unitario,
            $this->subtotal,
            $now->format('Y-m-d H:i:s'),
        ]);

        return $this->idcarrito = DB::getPdo()->lastInsertId();
    }

    public function actualizarCantidad()
    {
        $this->calcularSubtotal();

        $sql = "UPDATE carrito_productos SET
            cantidad='$this->cantidad',
            subtotal='$this->subtotal'
            WHERE idcarrito= ?";
        $affected = DB::update($sql, [$this->idcarrito]);

        return $affected;
    }

    public function eliminarProducto($idcliente, $idproducto)
    {
        $sql = 'DELETE FROM carrito_productos 
                WHERE idcliente = ? AND idproducto = ?';
        $affected = DB::delete($sql, [$idcliente, $idproducto]);

        return $affected;
    }

    public function vaciarCarrito($idcliente)
    {
        $sql = 'DELETE FROM carrito_productos WHERE idcliente = ?';
        $affected = DB::delete($sql, [$idcliente]);

        return $affected;
    }

    public function obtenerTotalCarrito($idcliente)
    {
        $sql = "SELECT 
                COUNT(*) as total_productos,
                SUM(cantidad) as total_items,
                SUM(subtotal) as total_monto
                FROM carrito_productos
                WHERE idcliente = '$idcliente'";

        $lstRetorno = DB::select($sql);

        return $lstRetorno[0];
    }

    public function convertirAPedido($idcliente, $idsucursal = null)
    {
        // Obtener productos del carrito
        $productosCarrito = $this->obtenerPorCliente($idcliente);

        if (count($productosCarrito) == 0) {
            return false; // Carrito vacío
        }

        // Crear el pedido
        $pedido = new \App\Entidades\Sistema\Pedido;
        $pedido->idcliente = $idcliente;
        $pedido->idsucursal = $idsucursal;
        $pedido->estado = 'pendiente';
        $pedido->observaciones = 'Pedido creado desde carrito';
        $idPedido = $pedido->insertar();

        // Transferir productos del carrito al pedido
        foreach ($productosCarrito as $item) {
            $detallePedido = new \App\Entidades\Sistema\Pedido_producto;
            $detallePedido->idpedido = $idPedido;
            $detallePedido->idproducto = $item->idproducto;
            $detallePedido->cantidad = $item->cantidad;
            $detallePedido->precio_unitario = $item->precio_unitario;
            $detallePedido->insertar();
        }

        // Actualizar total del pedido
        $pedido->obtenerPorId($idPedido);
        $pedido->actualizarTotal();

        // Vaciar el carrito
        $this->vaciarCarrito($idcliente);

        return $idPedido;
    }

    public function obtenerCarritosAbandonados($dias = 7)
    {
        $sql = "SELECT 
                A.idcliente,
                B.nombre,
                B.apellido,
                B.email,
                COUNT(A.idproducto) as productos_en_carrito,
                SUM(A.subtotal) as total_carrito,
                MAX(A.fecha_agregado) as ultima_actividad
                FROM carrito_productos A
                LEFT JOIN clientes B ON A.idcliente = B.idcliente
                WHERE A.fecha_agregado <= DATE_SUB(NOW(), INTERVAL $dias DAY)
                GROUP BY A.idcliente
                ORDER BY ultima_actividad DESC";

        $lstRetorno = DB::select($sql);

        return $lstRetorno;
    }

    public function obtenerEstadisticasCarritos()
    {
        $sql = 'SELECT 
                COUNT(DISTINCT idcliente) as total_carritos_activos,
                COUNT(*) as total_productos_en_carritos,
                AVG(cantidad) as promedio_cantidad_por_producto,
                SUM(subtotal) as valor_total_carritos
                FROM carrito_productos';

        $lstRetorno = DB::select($sql);

        return $lstRetorno[0];
    }
}
