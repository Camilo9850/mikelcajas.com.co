<?php

namespace App\Http\Controllers;

use App\Entidades\Carrito;
use App\Entidades\Categoria;
use App\Entidades\Producto;
use App\Entidades\Sucursal;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;


require app_path() . '/start/constants.php';

class ControladorWebTienda extends Controller
{
    public function index(Request $request)
    {
        $producto = new Producto;
        $idCategoria = $request->input('id_categoria');
        if ($idCategoria && $idCategoria != 'todos') {
            $aProductos = $producto->obtenerPorCategoria($idCategoria);
        } else {
            $aProductos = $producto->obtenerTodos();
        }
        $categoria = new Categoria;
        $aCategorias = $categoria->obtenerTodos();

        $sucursal = new Sucursal;
        $aSucursales = $sucursal->obtenerTodos();

    $productos = $aProductos;
    return view('web.Tienda', compact('aProductos', 'aCategorias', 'aSucursales', 'productos'));
    }

    public function insertar(Request $request)
    {
        $idCliente = Session::get('idCliente');
        $idsProducto = $request->input('txtProducto');
        $cantidades = $request->input('txtCantidad');

        $categoria = new Categoria;
        $aCategorias = $categoria->obtenerTodos();
        $sucursal = new Sucursal;
        $aSucursales = $sucursal->obtenerTodos();

        if (isset($idCliente) && $idCliente > 0) {
            $agregados = 0;
            if (is_array($idsProducto) && is_array($cantidades)) {
                foreach ($idsProducto as $i => $idProducto) {
                    $cantidad = isset($cantidades[$i]) ? $cantidades[$i] : 1;
                    if (isset($idProducto) && $idProducto > 0 && isset($cantidad) && $cantidad > 0) {
                        $carrito = new Carrito;
                        $carrito->fk_idcliente = $idCliente;
                        $carrito->fk_idproducto = $idProducto;
                        $carrito->cantidad = $cantidad;
                        $carrito->insertar();
                        $agregados++;
                    }
                }
            } else {
                // Si solo se envía un producto
                if (isset($idsProducto) && $idsProducto > 0 && isset($cantidades) && $cantidades > 0) {
                    $carrito = new Carrito;
                    $carrito->fk_idcliente = $idCliente;
                    $carrito->fk_idproducto = $idsProducto;
                    $carrito->cantidad = $cantidades;
                    $carrito->insertar();
                    $agregados++;
                }
            }
            if ($agregados > 0) {
                Session::flash('msg', ['ESTADO' => MSG_SUCCESS, 'MSG' => "Se han agregado $agregados producto(s) al carrito"]);
            } else {
                Session::flash('msg', ['ESTADO' => MSG_ERROR, 'MSG' => 'No agregó ningún producto al carrito']);
            }

            return redirect()->route('Tienda');
        } else {
            Session::flash('msg', ['ESTADO' => MSG_ERROR, 'MSG' => 'Debe iniciar sesión para realizar un pedido.']);

            return redirect()->route('Tienda');
        }
    }

    // Mostrar producto por id y cantidad en la barra de navegación
    public function productoPorId($idProducto)
    {
        $producto = new Producto;
        $prod = $producto->obtenerPorId($idProducto);
        $carrito = new Carrito;
        $idCliente = Session::get('idCliente');
        $cantidad = 0;
        if ($idCliente) {
            $sql = 'SELECT cantidad FROM carritos WHERE fk_idcliente = ? AND fk_idproducto = ?';
            $result = DB::select($sql, [$idCliente, $idProducto]);
            if (count($result) > 0) {
                $cantidad = $result[0]->cantidad;
            }
        }

        // Puedes pasar $cantidad y $prod a la vista para mostrar en la barra
        return view('web.producto', compact('prod', 'cantidad'));
    }
    public function filtrarPorCategoria(Request $request)
    {
        $nombreCategoria = $request->input('categoria');
        $idCategoria = $request->input('id_categoria');

        $producto = new Producto;
        if ($nombreCategoria && $nombreCategoria != 'todos' && $idCategoria) {
            $aProductos = $producto->obtenerPorCategoria($idCategoria);
        } else {
            $aProductos = $producto->obtenerTodos();
        }

        $categoria = new Categoria;
        $aCategorias = $categoria->obtenerTodos();

        $sucursal = new Sucursal;
        $aSucursales = $sucursal->obtenerTodos();

    $titulo = 'Tienda';
    $productos = $aProductos;
    return view('web.Tienda', compact('aProductos', 'aCategorias', 'aSucursales', 'titulo', 'productos'));
    }
}
