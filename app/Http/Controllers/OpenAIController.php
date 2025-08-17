<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OpenAIController extends Controller
{
   public function chat(Request $request)
{
    $mensaje = $request->input('mensaje');
    $productos = (new \App\Entidades\Producto)->obtenerTodos();
    $saludo = "<b>Hola, soy tu asistente virtual 🤖</b><br>¿En qué te puedo ayudar? escribe menu<br><br>";
    $menu = "<b>Consultar productos</b> (1)<br>"
        . "<b>Preguntar por precios</b> (2)<br>"
        . "<b>Estado de pedido</b> (3)<br>"
        . "<b>Hablar con un asesor</b> (4)<br>"
        . "<b>¿Cómo comprar?</b> (5)<br><br>"
        . "<i>Responde con el número o palabra clave de la opción que deseas.</i>";

    // 1. Saludo y menú
    $mensajesSaludo = ['hola', 'buenas', 'buenos días', 'buenas tardes', 'buenas noches', 'saludos', 'asistente', 'ayuda', ''];
    if (in_array(strtolower(trim($mensaje)), $mensajesSaludo)) {
        return response()->json(['reply' => $saludo]);
    }

    // 2. ¿Cómo comprar?
    if (trim($mensaje) === '5') {
        $pasos = '<b>¿Cómo comprar en nuestra tienda?</b><br>';
        $pasos .= '1. Selecciona la opción <b>Consultar productos</b> para ver las categorías disponibles.<br>';
        $pasos .= '2. Escribe el nombre de la categoría que te interesa (por ejemplo: <b>caja de pollo</b>).<br>';
        $pasos .= '3. El sistema te mostrará los productos y sus imágenes de esa categoría.<br>';
        $pasos .= '4. Indica el nombre del producto que deseas comprar o consulta su precio.<br>';
        $pasos .= '5. Si tienes dudas o quieres ayuda, selecciona la opción <b>Hablar con un asesor</b> para recibir atención personalizada.<br>';
        $pasos .= '6. Para finalizar tu compra, sigue las instrucciones del asesor o del sistema.<br>';
        return response()->json(['reply' => $pasos]);
    }

    // 3. Consultar productos (categorías)
    $categorias = [];
    foreach ($productos as $prod) {
        if (property_exists($prod, 'nombre_categoria') && !in_array(strtolower($prod->nombre_categoria), $categorias)) {
            $categorias[] = strtolower($prod->nombre_categoria);
        }
    }
    if (trim($mensaje) === '1') {
        $listaCategorias = '<b>Categorías disponibles:</b><br>';
        foreach ($categorias as $cat) {
            $listaCategorias .= '- <b>' . ucfirst($cat) . '</b><br>';
        }
        $listaCategorias .= '<br>Escribe una categoría para ver los productos.';
        return response()->json(['reply' => $listaCategorias]);
    }

    // 4. Preguntar por precios
    if (trim($mensaje) === '2') {
        $precios = '<b>Precios de los productos:</b><br>';
        foreach ($productos as $prod) {
            $precios .= '- <b>' . $prod->nombre . '</b>: $' . $prod->precio . '<br>';
        }
        return response()->json(['reply' => $precios]);
    }

    // 5. Estado de pedido (solicitud y consulta)
    if (trim($mensaje) === '3') {
        $reply = 'Por favor, ingresa el número de tu pedido para consultar el estado.<br>Ejemplo: <b>estado 1234</b>';
        return response()->json(['reply' => $reply]);
    }
    if (preg_match('/^estado[\\s:]*([0-9]+)/i', trim($mensaje), $matches)) {
        $numeroPedido = $matches[1];
        $pedidoEntidad = new \App\Entidades\Pedido();
        $pedido = null;
        $pedidos = $pedidoEntidad->obtenerTodos();
        foreach ($pedidos as $p) {
            if ($p->numero_pedido == $numeroPedido) {
                $pedido = $pedidoEntidad->obtenerPorId($p->idpedido);
                break;
            }
        }
        if ($pedido) {
            $estado = isset($pedido->estado) ? $pedido->estado : 'Desconocido';
            $idEstado = isset($pedido->fk_estadopedido) ? $pedido->fk_estadopedido : 'N/A';
            $detalles = '';
            if (isset($pedido->fecha_pedido)) {
                $detalles .= '<br><b>Fecha:</b> ' . $pedido->fecha_pedido;
            }
            if (isset($pedido->total)) {
                $detalles .= '<br><b>Total:</b> $' . $pedido->total;
            }
            $reply = 'El estado de tu pedido <b>' . $numeroPedido . '</b> es: <b>' . $estado . '</b> (ID estado: <b>' . $idEstado . '</b>)' . $detalles;
        } else {
            $reply = 'No se encontró ningún pedido con el número <b>' . $numeroPedido . '</b>.';
        }
        $reply .= '<br>' . $menu;
        return response()->json(['reply' => $reply]);
    }

    // 6. Hablar con un asesor
    if (trim($mensaje) === '4' || preg_match('/asesor|humano|hablar con/i', $mensaje)) {
        $wa = 'https://wa.me/573204865575';
        $texto = 'Hola, quiero información sobre un producto.';
        $waUrl = $wa . '?text=' . urlencode($texto);
        $respuesta = "Te conecto con un asesor humano...<br>"
            . "<a href='$waUrl' target='_blank' style='display:inline-block;margin-top:6px;padding:6px 14px;background:#25D366;color:#fff;border-radius:8px;text-decoration:none;font-weight:600;font-size:0.98rem;'>Contactar por WhatsApp</a>";
        $respuesta .= "<br>[Fin]";
        return response()->json(['reply' => $respuesta]);
    }

    // 7. Consulta por categoría detectada
    $mensajeLower = strtolower(trim($mensaje));
    $categoriaDetectada = null;
    foreach ($categorias as $cat) {
        if (strpos($mensajeLower, $cat) !== false) {
            $categoriaDetectada = $cat;
            break;
        }
    }
    if ($categoriaDetectada) {
        $productosCat = array_filter($productos, function ($prod) use ($categoriaDetectada) {
            return property_exists($prod, 'nombre_categoria') && strtolower($prod->nombre_categoria) === $categoriaDetectada;
        });
        if (count($productosCat) > 0) {
            $reply = '<b>Productos en la categoría: ' . ucfirst($categoriaDetectada) . '</b><br>';
            foreach ($productosCat as $prod) {
                $reply .= '- <b>' . $prod->nombre . '</b>: $' . $prod->precio;
                if (!empty($prod->imagen)) {
                    $urlImagen = url('files/' . $prod->imagen);
                    $reply .= "<br><img src='" . $urlImagen . "' alt='" . $prod->nombre . "' style='max-width:120px;border-radius:8px;margin:4px 0;'>";
                }
                $reply .= '<br>';
            }
            return response()->json(['reply' => $reply]);
        } else {
            $reply = 'No hay productos en la categoría <b>' . ucfirst($categoriaDetectada) . '</b>.';
            return response()->json(['reply' => $reply]);
        }
    }

    // 8. Consulta por producto detectado
    $productoEncontrado = null;
    foreach ($productos as $prod) {
        if (stripos($mensaje, $prod->nombre) !== false) {
            $productoEncontrado = $prod;
            break;
        }
    }
    $respuestaExtra = '';
    if ($productoEncontrado) {
        $urlImagen = '';
        if (!empty($productoEncontrado->imagen)) {
            $urlImagen = url('files/' . $productoEncontrado->imagen);
        }
        $respuestaExtra = "\n\n🛒 Producto solicitado: " . $productoEncontrado->nombre .
            "\nDescripción: " . $productoEncontrado->descripcion .
            "\nPrecio: $" . $productoEncontrado->precio;
        if (isset($productoEncontrado->idproducto)) {
            $respuestaExtra .= "\nVer más: /producto/" . $productoEncontrado->idproducto;
        }
        if ($urlImagen) {
            $respuestaExtra .= "\n<img src='" . $urlImagen . "' alt='" . $productoEncontrado->nombre . "' style='max-width:180px;border-radius:10px;margin-top:8px;'>";
        }
    }

    // 9. Llamada a OpenAI si no se detecta ninguna opción
    $productosTexto = 'Lista de productos disponibles:';
    foreach ($productos as $prod) {
        $productosTexto .= "<br>- <b>" . $prod->nombre . "</b>: " . $prod->descripcion . " ($" . $prod->precio . ")";
        if (!empty($prod->imagen)) {
            $urlImagen = url('files/' . $prod->imagen);
            $productosTexto .= "<br><img src='" . $urlImagen . "' alt='" . $prod->nombre . "' style='max-width:120px;border-radius:8px;margin:4px 0;'>";
        }
    }
    $promptSistema = "Eres un asistente virtual de ventas para una tienda de empaques empresariales. ... $productosTexto";
    try {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
        ])->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-4o',
            'messages' => [
                ['role' => 'system', 'content' => $promptSistema],
                ['role' => 'user', 'content' => $mensaje],
            ],
        ]);
        $data = $response->json();
        $reply = isset($data['choices'][0]['message']['content']) ? $data['choices'][0]['message']['content'] : '';
        if ($productoEncontrado && $reply !== '') {
            $reply .= $respuestaExtra;
        }
        $reply .= "<br>" . $menu;
        return response()->json(['reply' => $reply]);
    } catch (\Exception $e) {
        return response()->json([
            'reply' => '¡Ups! Hubo un error al conectar con el asistente. Intenta de nuevo en unos segundos.'
        ], 200);
    }
}
}
