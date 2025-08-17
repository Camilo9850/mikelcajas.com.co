<?php

namespace App\Http\Controllers;

use App\Entidades\Cliente;
use App\Entidades\Sucursal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Session;

require app_path().'/constantes.php';

class ControladorWebMicuenta extends Controller
{
    public function index(Request $request)
    {
        $idCliente = Session::get('idCliente');
        if ($idCliente != '') {
            // Obtener el cliente logueado
            $cliente = Cliente::where('idcliente', $idCliente)->first();
            if (! $cliente) {
                return redirect('/login');
            }

            // Obtener los pedidos del cliente con sucursal y datos necesarios
            $pedidos = DB::table('pedidos as p')
                ->join('clientes as c', 'p.idcliente', '=', 'c.idcliente')
                ->join('sucursales as s', 'p.idsucursal', '=', 's.idsucursal')
                ->select(
                    'p.idpedido',
                    'p.numero_pedido',
                    'c.nombre as cliente',
                    'p.fecha_pedido',
                    'p.total',
                    'p.estado',
                    's.nombre as sucursal'
                )
                ->where('p.idcliente', $idCliente)
                ->get();

            // Asignar los pedidos al cliente
            $cliente->pedidos = $pedidos;

            return view('web.micuenta', compact('cliente'));
        } else {
            return redirect('/login');
        }
    }

    public function nuevo()
    {
        $titulo = 'Nuevo Usuario';

        return view('web.micuenta', compact('titulo'));
    }

    public function guardar(Request $request)
    {

        // Obtener el cliente logueado (ajusta según tu sistema de autenticación)
        $clienteId = session('cliente_id');
        $cliente = Cliente::find($clienteId);

        // Ejemplo de integración con Wompi usando Guzzle
        $wompiRespuesta = null;
        try {
            $client = new \GuzzleHttp\Client;
            $data = [
                'amount_in_cents' => 10000, // Monto en centavos
                'currency' => 'COP',
                'customer_email' => $cliente->email,
                'payment_method_type' => 'CARD',
                'reference' => 'PEDIDO-'.uniqid(),
                'redirect_url' => url('/micuenta'),
            ];
            $publicKey = 'pub_test_xxxxxxxxxxxxxxxxxxxxx';
            $endpoint = config('services.wompi.endpoint');
            $response = $client->post($endpoint, [
                'headers' => [
                    'Authorization' => 'Bearer '.$publicKey,
                    'Accept' => 'application/json',
                ],
                'json' => $data,
            ]);
            $wompiRespuesta = json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            $wompiRespuesta = ['error' => $e->getMessage()];
        }

        // Ejemplo de integración con Mercado Pago
        $mpRespuesta = null;
        try {
            require_once base_path('vendor/autoload.php');
            $access_token = 'TEST-xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx'; // Reemplaza por tu token
            $mp = new \MercadoPago\SDK;
            $mp->setAccessToken($access_token);
            $preference = new \MercadoPago\Preference;
            $item = new \MercadoPago\Item;
            $item->title = 'Pedido de cliente';
            $item->quantity = 1;
            $item->unit_price = 10000 / 100; // Monto en pesos
            $preference->items = [$item];
            $preference->back_urls = [
                'success' => url('/micuenta'),
                'failure' => url('/micuenta'),
                'pending' => url('/micuenta'),
            ];
            $preference->auto_return = 'approved';
            $preference->save();
            $mpRespuesta = [
                'init_point' => $preference->init_point,
            ];
        } catch (\Exception $e) {
            $mpRespuesta = ['error' => $e->getMessage()];
        }

        // Obtener los pedidos del cliente con sucursal y datos necesarios
        $pedidos = DB::table('pedidos as p')
            ->join('clientes as c', 'p.idcliente', '=', 'c.idcliente')
            ->join('sucursales as s', 'p.idsucursal', '=', 's.idsucursal')
            ->select(
                'p.idpedido',
                'p.numero_pedido',
                'c.nombre as cliente',
                's.nombre as sucursal',
                'p.estado',
                'p.fecha_pedido',
                'p.total'
            )
            ->where('p.idcliente', $clienteId)
            ->get();

        // Asignar los pedidos al cliente
        $cliente->pedidos = $pedidos;

        // Puedes pasar la respuesta de Wompi y Mercado Pago a la vista si lo necesitas
        return view('web.micuenta', compact('cliente', 'wompiRespuesta', 'mpRespuesta'));

    }
}
