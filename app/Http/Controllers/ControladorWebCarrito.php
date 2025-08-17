<?php


namespace App\Http\Controllers;

use App\Entidades\Carrito;
use App\Entidades\Cliente;
use App\Entidades\Pedido;
use App\Entidades\Sucursal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

require app_path() . '/start/constants.php';

class ControladorWebCarrito extends Controller

{
 public function index()
{
    $idCliente = Session::get('idCliente');

    // Inicializar variables para que la vista nunca quede sin ellas
    $referenciaPago = null;
    $firmaIntegridad = null;
    $totalFinal = 0;
    $cliente = null;

    if (!$idCliente) {
        $msg['ESTADO'] = MSG_ERROR;
        $msg['MSG'] = 'Debe iniciar sesión para ver el carrito.';
        $alertClass = 'alert-danger';
        $aCarritos = [];
        $aSucursales = [];

        return view('web.carrito', compact(
            'msg', 'alertClass', 'aCarritos', 'aSucursales', 'cliente',
            'referenciaPago', 'firmaIntegridad', 'totalFinal'
        ));
    }

    // Cliente logueado -> cargar carrito y sucursales
    $carrito = new Carrito;
    $aCarritos = $carrito->obtenerPorCliente($idCliente);

    $sucursal = new Sucursal;
    $aSucursales = $sucursal->obtenerTodos();

    // Calcular total del carrito
    $totalFinal = 0;
    foreach ($aCarritos as $item) {
        $totalFinal += $item->subtotal ?? 0;
    }

    // Puedes dejar referencia/firma nulas: se generan al iniciar pago
    $referenciaPago = null;
    $firmaIntegridad = null;

    return view('web.carrito', compact(
        'aCarritos', 'aSucursales', 'cliente',
        'referenciaPago', 'firmaIntegridad', 'totalFinal'
    ));
}

  public function iniciarPago(Request $request)
{
    $idCliente = Session::get('idCliente');

    // Obtener productos del carrito del cliente
    $carrito = new Carrito;
    $aCarritos = $carrito->obtenerPorCliente($idCliente);

    // Calcular subtotal
    $subtotal = array_sum(array_map(function ($item) {
        return $item->subtotal ?? 0;
    }, $aCarritos));

    $totalFinal = $subtotal;
    $montoCentavos = $totalFinal * 100;
    $moneda = 'COP';

    // Crear pedido en estado pendiente
    $pedido = new Pedido;
    $pedido->idcliente = $idCliente;
    $pedido->total = $totalFinal;
    $pedido->idsucursal = 1; 
    $pedido->estado = 'pendiente'; // 👈 ya no fk_estadopedido
    $pedido->observaciones = '';
    $pedido->referencia_pago = 'PED-' . $idCliente . '-' . time(); // 👈 referencia
    $pedido->insertar();

    // Generar firma de integridad para Wompi
    $secretoIntegridad = env('WOMPI_INTEGRITY_SECRET');
    $cadenaFirma = $pedido->referencia_pago . $montoCentavos . $moneda . $secretoIntegridad;
    $firmaIntegridad = hash('sha256', $cadenaFirma);

    return view('web.checkout', compact('pedido', 'montoCentavos', 'moneda', 'firmaIntegridad'));
}
public function sumarCantidad(Request $request)
{
    $idCarrito = $request->txtIdCarrito;

    $carrito = new Carrito();
    $data = $carrito->obtenerPorId($idCarrito);

    if ($data) {
        $carrito->idcarrito = $data->idcarrito;
        $carrito->fk_idcliente = $data->fk_idcliente;
        $carrito->fk_idproducto = $data->fk_idproducto;
        $carrito->fk_idsucursal = $data->fk_idsucursal;
        $carrito->cantidad = $data->cantidad + 1;

        $carrito->guardar();
    }

    return back();
}
public function restarCantidad(Request $request)
{
    $idCarrito = $request->txtIdCarrito;

    $carrito = new Carrito();
    $carrito = $carrito->obtenerPorId($idCarrito); // 👈 deberías tener este método en tu entidad

    if ($carrito && $carrito->cantidad > 1) {
        $carrito->cantidad -= 1;
        $carrito->guardar(); // 👈 un método que actualice en BD
    }
    return back();
}
public function eliminar(Request $request)
{
    $idCarrito = $request->input('idcarrito'); // o el name del input en tu formulario

    $carrito = new Carrito();
    $carrito->eliminar($idCarrito);

    return back()->with('msg', 'Producto eliminado del carrito');
}
    public function guardar(Request $request, $idProducto)
    {
        $idCliente = Session::get('idCliente');
        if (!$idCliente) {
            return redirect('/login')->with('msg', 'Debes iniciar sesión para agregar productos al carrito');
        }

        $cantidad = $request->input('txtCantidad', 1);

        // Puedes obtener la sucursal por defecto o del producto
        $sucursal = 1;

        // Verificar si ya existe el producto en el carrito
        $carrito = new Carrito();
        $existe = $carrito->obtenerPorClienteProducto($idCliente, $idProducto);
        if ($existe) {
            // Si existe, sumar la cantidad
            $carrito->idcarrito = $existe->idcarrito;
            $carrito->fk_idcliente = $idCliente;
            $carrito->fk_idproducto = $idProducto;
            $carrito->fk_idsucursal = $existe->fk_idsucursal;
            $carrito->cantidad = $existe->cantidad + $cantidad;
            $carrito->guardar();
        } else {
            // Si no existe, insertar nuevo
            $carrito->fk_idcliente = $idCliente;
            $carrito->fk_idproducto = $idProducto;
            $carrito->fk_idsucursal = $sucursal;
            $carrito->cantidad = $cantidad;
            $carrito->insertar();
        }
        return redirect('/carrito')->with('msg', 'Producto agregado al carrito');
    }
        public function respuestaWompi(Request $request)
    {
        // Procesar la respuesta de Wompi
        $data = $request->all();
        $total = isset($data['amount_in_cents']) ? $data['amount_in_cents'] / 100 : 0;

        // Buscar el pedido por referencia
        $referencia = $data['reference'] ?? $request->input('id') ?? null;
        $pedido = null;
        if ($referencia) {
            $pedido = \App\Entidades\Pedido::where('referencia_pago', $referencia)->first();
            if (!$pedido) {
                // Intentar buscar por idpedido si la referencia no coincide
                $pedido = \App\Entidades\Pedido::where('idpedido', $referencia)->first();
            }
            if ($pedido) {
                // Marcar como pagado si el pago fue exitoso
                if (($data['status'] ?? '') === 'APPROVED') {
                    $pedido->estado = 'Pagado';
                    $pedido->fk_estadopedido = 2;
                    $pedido->save();
                }
                // Asociar cliente si viene el email
                if (!empty($data['customer_email'])) {
                    $cliente = \App\Entidades\Cliente::where('correo', $data['customer_email'])->first();
                    if ($cliente && $pedido->idcliente != $cliente->idcliente) {
                        $pedido->idcliente = $cliente->idcliente;
                        $pedido->save();
                    }
                }
            }
        }
        return view('web.pagos', compact('data', 'total', 'pedido'));
    }
        public function descargarPDF(Request $request)
    {
        // Ejemplo básico: puedes personalizar con dompdf o cualquier librería
        $idCliente = Session::get('idCliente');
        $carrito = new \App\Entidades\Carrito;
        $aCarritos = $carrito->obtenerPorCliente($idCliente);
        $html = view('web.carrito_pdf', compact('aCarritos'))->render();
        // Aquí deberías usar dompdf o similar para generar el PDF
        // return PDF::loadHTML($html)->download('carrito.pdf');
        return response($html, 200)->header('Content-Type', 'text/html');
    }
        public function actualizar(Request $request, $id)
    {
        $pedido = Pedido::find($id);
        if (!$pedido) {
            return redirect()->route('pedido.listar')->with('error', 'Pedido no encontrado');
        }
        // Actualizar el estado por ID
        $pedido->fk_estadopedido = $request->input('fk_estadopedido');
        // Actualizar el campo 'estado' (texto legible) según el ID seleccionado
        $estadoTexto = '';
        switch ($request->input('fk_estadopedido')) {
            case 1:
                $estadoTexto = 'Pendiente';
                break;
            case 2:
                $estadoTexto = 'Pagado';
                break;
            case 3:
                $estadoTexto = 'Enviado';
                break;
            case 4:
                $estadoTexto = 'Entregado';
                break;
            case 5:
                $estadoTexto = 'Devuelto';
                break;
            default:
                $estadoTexto = 'Desconocido';
        }
        $pedido->estado = $estadoTexto;
        // Guardar cambios
        $pedido->save();
        return redirect()->route('pedido.listar')->with('success', 'Pedido actualizado correctamente');
    }
  
}
