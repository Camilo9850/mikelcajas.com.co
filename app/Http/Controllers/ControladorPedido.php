<?php

namespace App\Http\Controllers;

use App\Entidades\Cliente;
use App\Entidades\Estado_pedido;
use App\Entidades\Pedido;
use App\Entidades\Producto;
use App\Entidades\Sucursal;
use Barryvdh\DomPDF\Facades\Pdf;
use Exception;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

require_once app_path().'/start/constants.php';

class ControladorPedido extends Controller
{
    public function cambiarEstado(Request $request)
    {
        $msg = ['err' => '1', 'MSG' => 'No se pudo actualizar el estado'];
        try {
            $id = $request->input('id');
            $estado = $request->input('estado');
            $pedido = new \App\Entidades\Pedido;
            $pedidoOriginal = $pedido->obtenerPorId($id);
            if ($pedidoOriginal && $pedidoOriginal->idpedido) {
                // Copiar todos los datos originales
                foreach (get_object_vars($pedidoOriginal) as $prop => $val) {
                    $pedido->$prop = $val;
                }
                // Mapear estado textual a fk_estadopedido
                switch ($estado) {
                    case 'pendiente': $pedido->fk_estadopedido = 1; break;
                    case 'procesando': $pedido->fk_estadopedido = 2; break;
                    case 'enviado': $pedido->fk_estadopedido = 3; break;
                    case 'entregado': $pedido->fk_estadopedido = 4; break;
                    case 'cancelado': $pedido->fk_estadopedido = 5; break;
                    default: $pedido->fk_estadopedido = 1; break;
                }
                $pedido->guardar();
                // Acción extra si el estado es 'entregado'
                if ($estado == 'entregado') {
                    // Ejemplo: enviar notificación, actualizar stock, etc.
                    // Notificación: Log::info('Pedido entregado: ' . $pedido->idpedido);
                }
                $msg = ['err' => '0', 'MSG' => 'Estado actualizado correctamente'];
            } else {
                $msg['MSG'] = 'Pedido no encontrado';
            }
        } catch (Exception $e) {
            $msg['MSG'] = 'Error: ' . $e->getMessage();
        }
        return response()->json($msg);
    }
    public function index()
    {
    $titulo = 'Listado de Pedidos';

    // Ejemplo: obtener el pedido actual (puedes adaptar para cada pedido en el listado)
    // Aquí solo para mostrar cómo se genera la firma
    $pedidoEjemplo = new Pedido;
    $pedidoEjemplo->obtenerPorId(1); // Cambia por el id real
    $referencia = $pedidoEjemplo->idpedido;
    $monto = $pedidoEjemplo->total * 100;
    $moneda = 'COP';
    $secreto_integridad = 'TU_SECRETO_INTEGRIDAD'; // Reemplaza por tu valor real
    $firma = hash('sha256', $referencia . $monto . $moneda . $secreto_integridad);

    return view('sistema.pedido-listar', compact('titulo', 'firma', 'referencia', 'monto'));
    }

public function nuevo()
{
    $titulo = "Nuevo pedido";
    $clientes = Cliente::all();
    $productos = Producto::all();

    // así nunca será null
    $pedido = new Pedido();

    return view('sistema.pedido-nuevo', compact('titulo', 'clientes', 'productos', 'pedido'));
}

   public function editar($id)
    {
    $pedido = Pedido::with('cliente')->findOrFail($id);
    $clientes = Cliente::all();
    $estados = Estado_pedido::all();
    $sucursales = Sucursal::all();
    return view('sistema.pedido-editar', compact('pedido', 'clientes', 'estados', 'sucursales'));
    }

    // 👉 Este es para eliminar (ya que lo llamaste en la ruta)
function listar(Request $request)
{
    $query = \App\Entidades\Pedido::with(['cliente', 'estadoPedido']);

    if ($request->filled('filtroNumero')) {
        $query->where('numero_pedido', 'like', "%" . $request->input('filtroNumero') . "%");
    }
    if ($request->filled('filtroCliente')) {
        $query->whereHas('cliente', function($q) use ($request) {
            $q->where('nombre', 'like', "%" . $request->input('filtroCliente') . "%");
        });
    }
    if ($request->filled('filtroFecha')) {
        $query->whereDate('fecha_pedido', $request->input('filtroFecha'));
    }
    if ($request->filled('filtroEstado')) {
        $query->whereHas('estadoPedido', function($q) use ($request) {
            $q->where('nombre', $request->input('filtroEstado'));
        });
    }

    $pedidos = $query->orderBy('fecha_pedido', 'desc')->paginate(10);
    return view('sistema.pedido-listar', compact('pedidos'));
}


    public function guardar(Request $request)
    {
        $msg['ESTADO'] = MSG_ERROR;
        $msg['MSG'] = 'No pudo ser procesado';

        try {
            Log::info('Datos recibidos en guardar pedido:', $request->all());

            $entidad = new Pedido;
            $entidad->cargarDesdeRequest($request);

            // Forzar idsucursal a entero si existe en el request
            if ($request->has('idsucursal')) {
                $entidad->idsucursal = (int) $request->input('idsucursal');
            }
            // Validaciones
            if ($entidad->numero_pedido == '' || $entidad->idcliente == '' || $entidad->total == '') {
                $msg['ESTADO'] = MSG_ERROR;
                $msg['MSG'] = 'Complete todos los campos obligatorios (Número, Cliente, Total)';
            } else {
                if ($request->input('id') > 0) {
                    // Es actualización
                    $entidad->idpedido = $request->input('id');
                    $entidad->guardar();
                    $msg['ESTADO'] = MSG_SUCCESS;
                    $msg['MSG'] = 'Pedido actualizado exitosamente';
                } else {
                    // Es nuevo
                    $entidad->insertar();
                    $msg['ESTADO'] = MSG_SUCCESS;
                    $msg['MSG'] = 'Pedido creado exitosamente';
                }
            }
        } catch (Exception $e) {
            $msg['ESTADO'] = MSG_ERROR;
            $msg['MSG'] = 'Error al guardar el pedido: '.$e->getMessage();
        }

        return response()->json($msg);
    }

public function cargarGrilla(Request $request)
{
    try {
        $entidad = new Pedido;
        $lstPedidos = $entidad->obtenerFiltrado(); // Ajusta según tu JOIN con clientes/sucursales

        $data = [];
        $secreto_integridad = 'TU_SECRETO_INTEGRIDAD';

        foreach ($lstPedidos as $pedido) {
            $nombreCliente = $pedido->cliente_nombre ?? 'Sin cliente';

            $referencia = $pedido->idpedido;
            $monto = $pedido->total * 100;
            $firma = hash('sha256', $referencia . $monto . 'COP' . $secreto_integridad);

            $data[] = [
                'idpedido' => $pedido->idpedido,
                'numero_pedido' => $pedido->numero_pedido,
                'cliente_nombre' => $nombreCliente,
                'fecha_pedido' => $pedido->fecha_pedido ?? '',
                'fecha' => !empty($pedido->fecha) ? $pedido->fecha : 'Sin fecha',
                'total' => $pedido->total,
                'estado' => $pedido->estado,
                'observaciones' => $pedido->observaciones,
                'wompi_referencia' => $referencia,
                'wompi_monto' => $monto,
                'wompi_firma' => $firma,
            ];
        }

        return response()->json([
            'data' => $data,
            'recordsTotal' => count($data),
            'recordsFiltered' => count($data),
        ]);

    } catch (\Exception $e) {
        // ⚠️ Esto evita el "Loading..." infinito
        return response()->json([
            'data' => [],
            'recordsTotal' => 0,
            'recordsFiltered' => 0,
            'error' => $e->getMessage()
        ]);
    }
}


public function eliminar(Request $request)
{
    if (!$request->isMethod('post')) {
        abort(405, 'Método no permitido');
    }
    $id = $request->input('id');
    $pedido = new Pedido();
    try {
    // Elimina productos relacionados antes de borrar el pedido
    DB::table('pedido_productos')->where('idpedido', $id)->delete();
        $resultado = $pedido->eliminarDefinitivo($id);
        if ($resultado) {
            return response()->json(['success' => true, 'message' => 'Pedido eliminado con éxito.']);
        } else {
            return response()->json(['success' => false, 'message' => 'No se pudo eliminar el pedido.']);
        }
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Error al eliminar: ' . $e->getMessage()]);
    }
}



    public function datosParaChat($id)
    {
        $pedido = new Pedido;
        $pedido->obtenerPorId($id);
        $sucursal = new Sucursal;
        $aSucursales = $sucursal->obtenerTodos();
        $cliente = new Cliente;
        $clientes = $cliente->obtenerTodos();
        $aPedidoProductos = $pedido->obtenerPorPedido($id);
        $estadoPedido = new Estado_pedido;
        $aEstadosPedido = $estadoPedido->obtenerTodos();

        return response()->json([
            'pedido' => $pedido,
            'productos' => $aPedidoProductos,
            'estados' => $aEstadosPedido,
            'sucursales' => $aSucursales,
            'clientes' => $clientes,
        ]);
    }
    public function iniciarPago($id)
{
    try {
        $pedido = new Pedido;
        $pedido->obtenerPorId($id);

        if (!$pedido->idpedido) {
            return redirect()->back()->with('error', 'Pedido no encontrado.');
        }

        $referencia = $pedido->idpedido;
        $monto = $pedido->total * 100; // Wompi recibe centavos
        $moneda = 'COP';
        $secreto_integridad = 'TU_SECRETO_INTEGRIDAD'; // Cambia por tu valor real

        $firma = hash('sha256', $referencia . $monto . $moneda . $secreto_integridad);

        // Redirigir a una vista con el botón de Wompi o enviar datos al front
        return view('sistema.pedido-pago', compact('pedido', 'referencia', 'monto', 'firma', 'moneda'));
    } catch (Exception $e) {
        return redirect()->back()->with('error', 'Error al iniciar el pago: ' . $e->getMessage());
    }
}
public function verCarrito($idCliente)
{
    $titulo = 'Mi Carrito';
    
    $carrito = new \App\Entidades\Carrito();
    $productos = $carrito->obtenerPorCliente($idCliente);

    return view('sistema.carrito', compact('titulo', 'productos'));
}
    /**
     * Actualiza un pedido existente
     */
    public function actualizar(Request $request, $id)
    {
        try {
            $pedido = Pedido::findOrFail($id);
            $pedido->cargarDesdeRequest($request);
            $pedido->idpedido = $id;
            $pedido->guardar();
                return redirect()->route('pedidos.listar')->with('success', 'Pedido actualizado correctamente.');
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al actualizar el pedido: '.$e->getMessage()]);
        }
    }
public function respuestaWompi(Request $request)
{
    // ... lógica para procesar la respuesta de Wompi ...
    $data = $request->all();
    $status = $data['status'] ?? '';
    $referencia = $data['reference'] ?? null;

    $pedido = \App\Entidades\Pedido::where('referencia_pago', $referencia)->first();
    $cliente = $pedido ? $pedido->cliente : null;

    if ($cliente && !empty($cliente->correo)) {
        if ($status === 'APPROVED') {
            // Comprobante de compra aprobada
            Mail::raw(
                "¡Gracias por tu compra!\n\nComprobante de pedido:\nNúmero de pedido: {$pedido->idpedido}\nTotal: {$pedido->total}\nEstado: APROBADO\nFecha: {$pedido->created_at}\n\nPronto recibirás tu pedido.",
                function($message) use ($cliente) {
                    $message->to($cliente->correo)->subject('Comprobante de compra aprobada');
                }
            );
        } else {
            // Comprobante de compra rechazada
            Mail::raw(
                "Tu compra no pudo ser procesada.\n\nComprobante de pedido:\nNúmero de pedido: {$pedido->idpedido}\nTotal: {$pedido->total}\nEstado: RECHAZADO\nFecha: {$pedido->created_at}\n\nPor favor intenta nuevamente o contacta soporte.",
                function($message) use ($cliente) {
                    $message->to($cliente->correo)->subject('Comprobante de compra rechazada');
                }
            );
        }
    }

    // ... resto de la lógica ...
    return view('web.pagos', compact('data', 'pedido'));
}


}
