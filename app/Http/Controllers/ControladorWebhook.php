<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ControladorWebhook extends Controller
{
     public function index(Request $request)
    {
        // Obtén el contenido del webhook
        $payload = $request->all();

        // Opcional: Guarda el evento para auditoría
        Log::info('Wompi Webhook recibido:', $payload);

        // Ejemplo: Procesa el evento de pago exitoso
        if (isset($payload['data']['transaction']['status'])) {
            $status = $payload['data']['transaction']['status'];
            $reference = $payload['data']['transaction']['reference'];
            $transactionId = $payload['data']['transaction']['id'];

            // Busca el pedido por referencia
            $pedido = \App\Entidades\Pedido::where('referencia', $reference)->first();

            if ($pedido) {
                // Actualiza el estado del pedido según el status recibido
                $pedido->estado_pago = $status;
                $pedido->id_transaccion = $transactionId;
                $pedido->save();
                // Notificar al cliente por correo si el pago fue exitoso
                if ($status === 'APPROVED') {
                    $cliente = $pedido->cliente;
                    if ($cliente && !empty($cliente->correo)) {
                        $cliente->notify(new \App\Notifications\PedidoConfirmado($pedido));
                    }
                }
            }
        }

        // Responde a Wompi
        return response()->json(['success' => true]);
    }

    
}