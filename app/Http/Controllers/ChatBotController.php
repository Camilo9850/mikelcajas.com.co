<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ChatBotController extends Controller
{
    public function respond(Request $request): JsonResponse
    {
        try {
            $message = strtolower($request->input('message', ''));
            $response = 'Hola, ¿en qué puedo ayudarte?';

            if (preg_match('/sucursal(es)?|tienda(s)?|donde/i', $message)) {
                $sucursales = (new \App\Entidades\Sucursal())->obtenerTodos();
                if (count($sucursales) > 0) {
                    $response = "<b>Sucursales disponibles:</b><br>";
                    foreach ($sucursales as $s) {
                        $response .= '<b>' . e($s->nombre) . '</b><br>';
                        $response .= 'Dirección: ' . e($s->direccion) . '<br>';
                        $response .= 'Teléfono: ' . e($s->telefono) . '<br>';
                        $response .= 'Email: ' . e($s->email) . '<br>';
                        $response .= 'Ciudad: ' . e($s->ciudad) . '<br><br>';
                    }
                } else {
                    $response = 'No hay sucursales registradas.';
                }
            } elseif (preg_match('/categor[ií]a(s)?/i', $message)) {
                $categorias = (new \App\Entidades\Categoria())->obtenerTodos();
                if (count($categorias) > 0) {
                    $response = "<b>Categorías disponibles:</b><br>";
                    foreach ($categorias as $c) {
                        $response .= '<b>' . e($c->nombre) . '</b>: ' . e($c->descripcion) . '<br>';
                    }
                } else {
                    $response = 'No hay categorías registradas.';
                }
            } elseif (preg_match('/producto(s)?|precio(s)?|lista de productos/i', $message)) {
                $productos = (new \App\Entidades\Producto())->obtenerTodos();
                if (count($productos) > 0) {
                    $response = "<b>Productos disponibles:</b><br>";
                    foreach ($productos as $producto) {
                        $imgUrl = $producto->imagen ? asset('files/' . $producto->imagen) : '';
                        $response .= '<b>' . e($producto->nombre) . '</b><br>';
                        $response .= e($producto->descripcion) . '<br>';
                        $response .= 'Precio: $' . number_format($producto->precio, 2) . '<br>';
                        if ($imgUrl) {
                            $waText = "Nombre: " . $producto->nombre . "%0A";
                            $waText .= "Descripción: " . $producto->descripcion . "%0A";
                            $waText .= "Precio: $" . number_format($producto->precio, 2) . "%0A";
                            $waText .= "Imagen: " . $imgUrl;
                            $response .= '[img src="' . $imgUrl . '"]<br>';
                            $response .= '<a href="https://wa.me/573204865575?text=' . urlencode($waText) . '" target="_blank" style="display:inline-block;margin-top:6px;padding:6px 14px;background:#25D366;color:#fff;border-radius:8px;text-decoration:none;font-weight:600;font-size:0.98rem;">Enviar a WhatsApp</a><br><br>';
                        }
                    }
                } else {
                    $response = 'No hay productos registrados.';
                }
            } elseif (strpos($message, 'precio') !== false) {
                $response = 'Para conocer los precios, visita nuestra tienda o indícame el producto que te interesa.';
            } elseif (preg_match('/informaci[oó]n de (.+)/i', $message, $matches)) {
                $nombre = trim($matches[1]);
                $productos = \App\Entidades\Producto::where('activo', 1)
                    ->where(function($q) use ($nombre) {
                        $q->where('nombre', 'like', '%' . $nombre . '%')
                          ->orWhereHas('categoria', function($qc) use ($nombre) {
                              $qc->where('nombre', 'like', '%' . $nombre . '%');
                          });
                    })->get();
                if (count($productos) > 0) {
                    $response = '';
                    foreach ($productos as $producto) {
                        $imgUrl = $producto->imagen ? asset('files/' . $producto->imagen) : '';
                        $response .= '<b>' . e($producto->nombre) . '</b><br>';
                        $response .= e($producto->descripcion) . '<br>';
                        $response .= 'Precio: $' . number_format($producto->precio, 2) . '<br>';
                        if ($imgUrl) {
                            $waText = "Nombre: " . $producto->nombre . "%0A";
                            $waText .= "Descripción: " . $producto->descripcion . "%0A";
                            $waText .= "Precio: $" . number_format($producto->precio, 2) . "%0A";
                            $waText .= $imgUrl;
                            $response .= '[img src="' . $imgUrl . '"]<br>';
                            $response .= '<a href="https://wa.me/573204865575?text=' . urlencode($waText) . '" target="_blank" style="display:inline-block;margin-top:6px;padding:6px 14px;background:#25D366;color:#fff;border-radius:8px;text-decoration:none;font-weight:600;font-size:0.98rem;">Enviar a WhatsApp</a><br><br>';
                        }
                    }
                } else {
                    $response = 'No encontré información para ese producto o categoría.';
                }
            } elseif (strpos($message, 'producto') !== false) {
                $producto = \App\Entidades\Producto::where('activo', 1)->first();
                if ($producto && $producto->imagen) {
                    $imgUrl = asset('files/' . $producto->imagen);
                    $waText = "Nombre: " . $producto->nombre . "%0A";
                    $waText .= "Descripción: " . $producto->descripcion . "%0A";
                    $waText .= "Precio: $" . number_format($producto->precio, 2) . "%0A";
                    $waText .= $imgUrl;
                    $response = 'Aquí tienes uno de nuestros productos destacados: [img src="' . $imgUrl . '"]<br>';
                    $response .= '<a href="https://wa.me/573204865575?text=' . urlencode($waText) . '" target="_blank" style="display:inline-block;margin-top:6px;padding:6px 14px;background:#25D366;color:#fff;border-radius:8px;text-decoration:none;font-weight:600;font-size:0.98rem;">Enviar a WhatsApp</a>';
                } else {
                    $response = 'No se encontró imagen de producto disponible.';
                }
            } elseif (strpos($message, 'compra') !== false) {
                $response = 'Puedes realizar tu compra directamente en nuestra tienda online. ¿Te ayudo con el proceso?';
            } elseif (strpos($message, 'pagar') !== false || strpos($message, 'pago') !== false) {
                $response = '¡Perfecto! Para pagar, primero revisa tu <a href="/carrito" target="_blank" style="color:#e53e3e;font-weight:bold;">carrito de compras</a> y luego haz clic en el botón de pago de Wompi:<br><a href="/pagar-wompi" target="_blank" style="display:inline-block;background:#25D366;color:#fff;padding:10px 18px;border-radius:8px;font-weight:bold;text-decoration:none;margin-top:8px;">Pagar con Wompi</a>.';
            } elseif (strpos($message, 'hola') !== false || strpos($message, 'buenas') !== false) {
                $response = 'Hola, ¿en qué te podemos ayudar?';
            }

            if ($response === 'Hola, ¿en qué puedo ayudarte?' || $response === 'Hola, ¿en qué te podemos ayudar?') {
                $openaiResponse = app(\App\Http\Controllers\OpenAIController::class)->chat(new \Illuminate\Http\Request(['mensaje' => $message]));
                if (isset($openaiResponse['reply']) && trim($openaiResponse['reply']) !== '') {
                    $response = $openaiResponse['reply'];
                } else {
                    $response = 'No entendí eso. Por favor, selecciona una opción válida o prueba con una de estas preguntas:<br>';
                    $response .= '<ul>';
                    $response .= '<li>¿Qué productos ofrecen?</li>';
                    $response .= '<li>¿Dónde están las sucursales?</li>';
                    $response .= '<li>¿Cómo puedo pagar?</li>';
                    $response .= '<li>Quiero información de [nombre del producto]</li>';
                    $response .= '</ul>';
                }
            }
            return response()->json(['reply' => $response]);
        } catch (\Exception $e) {
            return response()->json([
                'reply' => '¡Ups! Hubo un error al conectar con el bot. Intenta de nuevo en unos segundos.'
            ], 200);
        }
    }
}
