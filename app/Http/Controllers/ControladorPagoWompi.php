<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ControladorPagoWompi extends Controller
{
    /**
     * Webhook para recibir eventos de Wompi
     */
    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $headers = $request->headers;
        $eventSecret = config('services.wompi.events_secret');
        $signatureHeader = $headers->get('X-Event-Signature');

        // Validar la firma del evento
        $calculatedSignature = hash_hmac('sha256', $payload, $eventSecret);
        if ($signatureHeader !== $calculatedSignature) {
            Log::warning('Webhook Wompi: firma inválida', [
                'received' => $signatureHeader,
                'calculated' => $calculatedSignature,
                'payload' => $payload
            ]);
            return response('Firma inválida', 401);
        }

        $data = json_decode($payload, true);
        $referencia = $data['data']['transaction']['reference'] ?? null;
        $estado = $data['data']['transaction']['status'] ?? null;

        if ($referencia && $estado) {
            $pedido = \App\Entidades\Pedido::where('referencia_pago', $referencia)->first();
            if ($pedido) {
                $pedido->estado = $estado;
                $pedido->save();
            }
        }

        Log::info('Webhook Wompi recibido y validado', $data);
        return response('OK', 200);
    }
}
